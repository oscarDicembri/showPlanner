<?php
header('Content-Type: application/json');
require_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['assignments']) || empty($data['assignments'])) {
    echo json_encode(["error" => "Dati mancanti"]);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Verifichiamo se l'evento per questa data esiste, altrimenti lo creiamo
    $dataEvento = $data['assignments'][0]['event_date'];
    $stmtEv = $pdo->prepare("SELECT id FROM sp_events WHERE data = ?");
    $stmtEv->execute([$dataEvento]);
    $event = $stmtEv->fetch();

    if (!$event) {
        $stmtInsEv = $pdo->prepare("INSERT INTO sp_events (data) VALUES (?)");
        $stmtInsEv->execute([$dataEvento]);
        $event_id = $pdo->lastInsertId();
    } else {
        $event_id = $event['id'];
        // Opzionale: puliamo le vecchie assegnazioni per sovrascrivere la scaletta
        $pdo->prepare("DELETE FROM sp_assignments WHERE event_id = ?")->execute([$event_id]);
    }

    // 2. Prepariamo gli inserimenti
    $stmtAssign = $pdo->prepare("INSERT INTO sp_assignments (event_id, sketch_id, role_id, animator_id, note) VALUES (?, ?, ?, ?, ?)");
    $stmtGetProps = $pdo->prepare("SELECT prop_id FROM sp_role_props WHERE role_id = ?");
    $stmtChecklist = $pdo->prepare("INSERT INTO sp_checklist_status (assignment_id, prop_id, status) VALUES (?, ?, 0)");

    foreach ($data['assignments'] as $a) {
        $stmtAssign->execute([$event_id, $a['sketch_id'], $a['role_id'], $a['animator_id'], $a['note']]);
        $assign_id = $pdo->lastInsertId();

        // 3. Popoliamo la checklist
        $stmtGetProps->execute([$a['role_id']]);
        $props = $stmtGetProps->fetchAll();
        foreach ($props as $p) {
            $stmtChecklist->execute([$assign_id, $p['prop_id']]);
        }
    }

    $pdo->commit();
    echo json_encode(["success" => true]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(["error" => $e->getMessage()]);
}