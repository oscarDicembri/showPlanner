<?php
// api/get_sketch_details.php
require_once("../config/db.php");
header('Content-Type: application/json');

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode(["success" => false, "error" => "ID mancante"]);
    exit;
}

try {
    // Recuperiamo i ruoli, l'animatore predefinito e gli oggetti
    $stmt = $pdo->prepare("SELECT nome_ruolo, default_animator, oggetti FROM sp_roles WHERE sketch_id = ?");
    $stmt->execute([$id]);
    $ruoli = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true, 
        "ruoli" => $ruoli
    ]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}