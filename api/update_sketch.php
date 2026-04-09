<?php
// api/update_sketch.php
require_once("../config/db.php");
header('Content-Type: application/json');

$id = $_POST['id'] ?? null;
$nome = trim($_POST['nome'] ?? '');
$descrizione = trim($_POST['descrizione'] ?? '');

$ruoli_nomi = $_POST['ruolo_nome'] ?? [];
$ruoli_animatori = $_POST['ruolo_animatore'] ?? [];
$ruoli_oggetti = $_POST['ruolo_oggetti'] ?? [];

if (!$id || empty($nome)) {
    echo json_encode(["success" => false, "error" => "Dati mancanti"]);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Aggiorna lo Sketch
    $stmt = $pdo->prepare("UPDATE sp_sketches SET nome = ?, descrizione = ? WHERE id = ?");
    $stmt->execute([$nome, $descrizione, $id]);

    // 2. Sincronizza i Ruoli (Il modo più pulito: elimina e reinserisci)
    $del = $pdo->prepare("DELETE FROM sp_roles WHERE sketch_id = ?");
    $del->execute([$id]);

    $stmtRuolo = $pdo->prepare("INSERT INTO sp_roles (sketch_id, nome_ruolo, default_animator, oggetti) VALUES (?, ?, ?, ?)");
    foreach ($ruoli_nomi as $index => $nome_ruolo) {
        $nome_ruolo = trim($nome_ruolo);
        if ($nome_ruolo !== '') {
            $animatore = trim($ruoli_animatori[$index] ?? '');
            $oggetti = trim($ruoli_oggetti[$index] ?? '');
            $stmtRuolo->execute([$id, $nome_ruolo, $animatore, $oggetti]);
        }
    }

    $pdo->commit();
    echo json_encode(["success" => true]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}