<?php
require_once("config/db.php");
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regia Live - showPlanner</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: bold;
        }
        .status-ready { background: #4caf50; color: white; }
        .status-waiting { background: #ff9800; color: white; }
        .animator-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #333;
        }
        .progress-mini { color: var(--text-secondary); font-size: 0.9em; }
    </style>
</head>
<body>

    <header>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2>🎙️ Regia Live</h2>
            <div id="connectionStatus" style="font-size: 0.7em; color: var(--secondary);">In aggiornamento...</div>
        </div>
        <p style="font-size: 0.9em; color: var(--text-secondary);">Monitoraggio checklist del <?php echo date('d/m/Y'); ?></p>
    </header>

    <main id="liveContainer">
        <p>Caricamento dati in corso...</p>
    </main>

    <script src="assets/js/regia.js"></script>
</body>
</html>