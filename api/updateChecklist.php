<?php
header('Content-Type: application/json');
require_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id']) || !isset($data['status'])) {
    http_response_code(400);
    echo json_encode(["error" => "Dati mancanti"]);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE sp_checklist_status SET status = ? WHERE id = ?");
    $stmt->execute([$data['status'], $data['id']]);

    echo json_encode(["success" => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Errore salvataggio stato"]);
}
?>