<?php
require_once("../config/db.php");
header('Content-Type: application/json');

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode(["success" => false, "error" => "ID mancante"]);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Eliminiamo prima i ruoli associati (per evitare vincoli DB)
    $stmt1 = $pdo->prepare("DELETE FROM sp_roles WHERE sketch_id = ?");
    $stmt1->execute([$id]);

    // 2. Eliminiamo lo sketch
    $stmt2 = $pdo->prepare("DELETE FROM sp_sketches WHERE id = ?");
    $stmt2->execute([$id]);

    $pdo->commit();
    echo json_encode(["success" => true]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}