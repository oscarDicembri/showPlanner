<?php
require_once("../config/db.php");

$sketch_id = $_GET['sketch_id'];

$stmt = $pdo->prepare("SELECT * FROM roles WHERE sketch_id = ?");
$stmt->execute([$sketch_id]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));