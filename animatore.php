<?php
require_once("config/db.php");

$id = $_GET['id'];

$stmt = $pdo->prepare("
SELECT s.nome, r.nome_ruolo, a.note, cs.id as checklist_id, cs.status, p.nome as prop
FROM assignments a
JOIN sketches s ON a.sketch_id = s.id
JOIN roles r ON a.role_id = r.id
JOIN checklist_status cs ON cs.assignment_id = a.id
JOIN props p ON cs.prop_id = p.id
JOIN events e ON a.event_id = e.id
WHERE a.animator_id = ? AND e.data = CURDATE()
");

$stmt->execute([$id]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>