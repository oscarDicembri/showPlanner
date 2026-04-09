<?php
header('Content-Type: application/json');
require_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['assignments']) || empty($data['assignments'])) {
    http_response_code(400);
    echo json_encode(["error" => "Dati mancanti o scaletta vuota"]);
    exit;
}

try {
    // Inizia la Transazione (Tutto o Niente)
    $pdo->beginTransaction();

    $stmtAssign = $pdo->prepare("
        INSERT INTO sp_assignments (event_id, sketch_id, role_id, animator_id, note)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmtGetProps = $pdo->prepare("SELECT prop_id FROM sp_role_props WHERE role_id = ?");
    
    $stmtInsertChecklist = $pdo->prepare("
        INSERT INTO sp_checklist_status (assignment_id, prop_id, status)
        VALUES (?, ?, 0)
    ");

    foreach ($data['assignments'] as $a) {
        // 1. Salvo l'assegnazione dello sketch
        $stmtAssign->execute([
            $a['event_id'], $a['sketch_id'], $a['role_id'], $a['animator_id'], $a['note']
        ]);
        
        // Recupero l'ID appena creato per questa assegnazione
        $assignment_id = $pdo->lastInsertId();

        // 2. Cerco se ci sono oggetti previsti per questo ruolo
        $stmtGetProps->execute([$a['role_id']]);
        $props = $stmtGetProps->fetchAll();

        // 3. Se ci sono oggetti, creo le righe della checklist impostate a 0 (Da preparare)
        foreach ($props as $prop) {
            $stmtInsertChecklist->execute([$assignment_id, $prop['prop_id']]);
        }
    }

    // Conferma e salva tutto definitivamente
    $pdo->commit();
    echo json_encode(["success" => true, "message" => "Scaletta e checklist create con successo!"]);

} catch (Exception $e) {
    // Se qualcosa va storto, annulla tutto
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(["error" => "Errore critico: " . $e->getMessage()]);
}
?>