<?php
header('Content-Type: application/json');
require_once("../config/db.php");

try {
    $sql = "SELECT 
                s.nome AS sketch, 
                an.nome AS animatore, 
                COUNT(cs.id) AS total_props,
                SUM(cs.status) AS ready_props
            FROM sp_assignments a
            JOIN sp_sketches s ON a.sketch_id = s.id
            JOIN sp_animators an ON a.animator_id = an.id
            JOIN sp_events e ON a.event_id = e.id
            LEFT JOIN sp_checklist_status cs ON cs.assignment_id = a.id
            WHERE e.data = CURDATE()
            GROUP BY a.id, s.nome, an.nome
            ORDER BY a.id ASC";

    $stmt = $pdo->query($sql);
    $status = $stmt->fetchAll();

    echo json_encode($status);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}