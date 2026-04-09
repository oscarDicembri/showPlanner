<?php
header('Content-Type: application/json');
require_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['nome_sketch']) || empty($data['nome_sketch'])) {
    echo json_encode(["error" => "Nome sketch mancante"]);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Inseriamo lo Sketch
    $stmtSketch = $pdo->prepare("INSERT INTO sp_sketches (nome) VALUES (?)");
    $stmtSketch->execute([$data['nome_sketch']]);
    $sketch_id = $pdo->lastInsertId();

    // Prepariamo le query per i ruoli e gli oggetti
    $stmtRole = $pdo->prepare("INSERT INTO sp_roles (sketch_id, nome_ruolo) VALUES (?, ?)"); // Nota: aggiungerai default_animator_id qui in futuro
    
    // Per gli oggetti: cerchiamo se esiste già, altrimenti lo creiamo
    $stmtCheckProp = $pdo->prepare("SELECT id FROM sp_props WHERE nome = ?");
    $stmtInsertProp = $pdo->prepare("INSERT INTO sp_props (nome) VALUES (?)");
    $stmtLinkProp = $pdo->prepare("INSERT INTO sp_role_props (role_id, prop_id) VALUES (?, ?)");

    // 2. Cicliamo i ruoli
    foreach ($data['ruoli'] as $ruolo) {
        $stmtRole->execute([$sketch_id, $ruolo['nome']]);
        $role_id = $pdo->lastInsertId();

        // 3. Cicliamo gli oggetti di questo ruolo
        foreach ($ruolo['oggetti'] as $nomeOggetto) {
            // Controlla se l'oggetto esiste già (per evitare duplicati nel DB, es. "spada")
            $stmtCheckProp->execute([$nomeOggetto]);
            $prop = $stmtCheckProp->fetch();
            
            if ($prop) {
                $prop_id = $prop['id'];
            } else {
                $stmtInsertProp->execute([$nomeOggetto]);
                $prop_id = $pdo->lastInsertId();
            }

            // Collega l'oggetto al ruolo
            $stmtLinkProp->execute([$role_id, $prop_id]);
        }
    }

    $pdo->commit();
    echo json_encode(["success" => true]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["error" => "Errore DB: " . $e->getMessage()]);
}
?>