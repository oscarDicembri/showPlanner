<?php
require_once("config/db.php");

// Piccola query per il riepilogo rapido
$oggi = date('Y-m-d');
$countSketch = $pdo->query("SELECT COUNT(DISTINCT sketch_id) FROM sp_assignments a JOIN sp_events e ON a.event_id = e.id WHERE e.data = '$oggi'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - showPlanner</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .grid-menu {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        .menu-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px 10px;
            text-align: center;
            text-decoration: none;
            color: white;
            transition: transform 0.2s;
        }
        .menu-card:active { transform: scale(0.95); }
        .menu-card i { font-size: 2.5em; margin-bottom: 10px; }
        .full-width { grid-column: span 2; }
    </style>
</head>
<body>

    <header>
        <h1>Bentornato, Andrea! 👋</h1>
        <p style="color:var(--text-secondary);">Oggi è il <?php echo date('d M Y'); ?></p>
    </header>

    <div class="card" style="border-left-color: <?php echo $countSketch > 0 ? 'var(--secondary)' : 'var(--error)'; ?>">
        <p>Stato programmazione: 
            <strong><?php echo $countSketch > 0 ? "Scaletta pronta ($countSketch sketch)" : "Ancora da programmare"; ?></strong>
        </p>
    </div>

    <main class="grid-menu">
        
        <a href="index.php" class="card menu-card full-width" style="border-left:none; background: linear-gradient(135deg, #6200ee, #bb86fc); color:black;">
            <span>📅</span>
            <strong>Programma Scaletta</strong>
            <small>Crea la serata e invia link</small>
        </a>

        <a href="regia.php" class="card menu-card" style="border-left-color: var(--secondary);">
            <span>🎙️</span>
            <strong>Regia Live</strong>
        </a>

        <a href="gestione_animatori.php" class="card menu-card">
            <span>👥</span>
            <strong>Animatori</strong>
        </a>

        <a href="nuovo_spettacolo.php" class="card menu-card">
            <span>🎭</span>
            <strong>Database Sketch</strong>
        </a>

        <a href="settings_bot.php" class="card menu-card full-width">
            <span>🤖</span>
            <strong>Configura Bot Telegram</strong>
        </a>

    </main>

    <footer style="margin-top:40px; text-align:center; opacity:0.5; font-size:0.8em;">
        showPlanner v1.0 | Sviluppato per il tuo Portfolio
    </footer>

</body>
</html>