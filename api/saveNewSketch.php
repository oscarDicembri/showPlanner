<?php
require_once("../config/db.php");
header('Content-Type: application/json');

// Leggiamo i dati dal FormData
$nome = trim($_POST['nome'] ?? '');
$descrizione = trim($_POST['descrizione'] ?? '');

// Array dei ruoli (arrivano come liste parallele)
$ruoli_nomi = $_POST['ruolo_nome'] ?? [];
$ruoli_animatori = $_POST['ruolo_animatore'] ?? [];
$ruoli_oggetti = $_POST['ruolo_oggetti'] ?? [];

if (empty($nome)) {
    echo json_encode(["success" => false, "error" => "Il nome dello sketch è obbligatorio."]);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Salviamo lo Sketch
    $stmt = $pdo->prepare("INSERT INTO sp_sketches (nome, descrizione) VALUES (?, ?)");
    $stmt->execute([$nome, $descrizione]);
    $sketch_id = $pdo->lastInsertId();

    // 2. Salviamo i Ruoli con animatore predefinito e oggetti
    $stmtRuolo = $pdo->prepare("INSERT INTO sp_roles (sketch_id, nome_ruolo, default_animator, oggetti) VALUES (?, ?, ?, ?)");
    
    foreach ($ruoli_nomi as $index => $nome_ruolo) {
        $nome_ruolo = trim($nome_ruolo);
        if ($nome_ruolo !== '') {
            $animatore = trim($ruoli_animatori[$index] ?? '');
            $oggetti = trim($ruoli_oggetti[$index] ?? '');
            $stmtRuolo->execute([$sketch_id, $nome_ruolo, $animatore, $oggetti]);
        }
    }

    $pdo->commit();
    echo json_encode(["success" => true]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["success" => false, "error" => "Errore DB: " . $e->getMessage()]);
}