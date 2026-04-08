<?php
require_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $pdo->prepare("
    UPDATE checklist_status 
    SET status = ? 
    WHERE id = ?
");

$stmt->execute([$data['status'], $data['id']]);

echo json_encode(["success" => true]);