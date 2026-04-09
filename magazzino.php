<?php
require_once("config/db.php");
// Somma tutti gli oggetti necessari per la serata di oggi
$sql = "SELECT p.nome, COUNT(cs.id) as quantita
        FROM sp_checklist_status cs
        JOIN sp_assignments a ON cs.assignment_id = a.id
        JOIN sp_props p ON cs.prop_id = p.id
        JOIN sp_events e ON a.event_id = e.id
        WHERE e.data = CURDATE()
        GROUP BY p.nome";
$oggetti = $pdo->query($sql)->fetchAll();
?>