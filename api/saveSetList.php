<?php
require_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

$event_id = $data['event_id'];

foreach ($data['assignments'] as $a) {
    $stmt = $pdo->prepare("
        INSERT INTO assignments (event_id, sketch_id, role_id, animator_id, note)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $event_id,
        $a['sketch_id'],
        $a['role_id'],
        $a['animator_id'],
        $a['note']
    ]);
}

echo json_encode(["status" => "ok"]);