<?php
header('Content-Type: application/json'); // Dichiara che la risposta è un JSON
require_once("../config/db.php");

$sketch_id = $_GET['sketch_id'] ?? null;

if (!$sketch_id) {
    http_response_code(400);
    echo json_encode(["error" => "ID sketch mancante"]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM sp_roles WHERE sketch_id = ?");
    $stmt->execute([$sketch_id]);
    
    echo json_encode($stmt->fetchAll());
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Errore del server durante il recupero dei ruoli"]);
}
?>