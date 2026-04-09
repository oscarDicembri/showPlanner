<?php
require_once("config/db.php");
$data = $_GET['d'] ?? date('Y-m-d');


// Recuperiamo la serata con gli animatori raggruppati per sketch
$sql = "SELECT s.nome AS sketch_nome, GROUP_CONCAT(an.nome SEPARATOR ', ') AS cast_nomi
        FROM sp_assignments a
        JOIN sp_sketches s ON a.sketch_id = s.id
        JOIN sp_animators an ON a.animator_id = an.id
        JOIN sp_events e ON a.event_id = e.id
        WHERE e.data = ?
        GROUP BY a.sketch_id, s.nome
        ORDER BY a.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$data]);
$scaletta = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Scaletta_<?php echo $data; ?></title>
    <style>
        body { font-family: "Courier New", Courier, monospace; color: black; background: white; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid black; margin-bottom: 30px; }
        .titolo-show { font-size: 2.5em; text-transform: uppercase; font-weight: bold; margin: 0; }
        .data-show { font-size: 1.2em; margin-bottom: 10px; }
        .sketch-row { margin-bottom: 20px; font-size: 1.1em; }
        .sketch-nome { font-weight: bold; text-transform: uppercase; }
        .cast { font-style: italic; }
        
        /* Nasconde i tasti quando stampi */
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding: 10px; background: #000; color: #fff; cursor:pointer;">🖨️ Stampa Scaletta / Salva PDF</button>
        <hr>
    </div>

    <div class="header">
        <p class="data-show">PROGRAMMA DEL <?php echo date('d/m/Y', strtotime($data)); ?></p>
        <h1 class="titolo-show"><?php echo htmlspecialchars($titolo); ?></h1> 
    </div>

    <?php foreach ($scaletta as $index => $s): ?>
        <div class="sketch-row">
            <span class="sketch-nome"><?php echo ($index + 1) . ". " . htmlspecialchars($s['sketch_nome']); ?></span>
            <span class="cast"> (<?php echo htmlspecialchars($s['cast_nomi']); ?>)</span>
        </div>
    <?php endforeach; ?>

</body>
</html>