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
    
    <?php if ($countSketch > 0): ?>
        <div class="card full-width" style="border-left: 5px solid var(--secondary); background: #1a2a1a;">
            <h3 style="color: var(--secondary); margin-bottom: 10px;">🚀 Azioni Scaletta</h3>
            
            <label for="titoloShow">Titolo per la stampa:</label>
            <select id="titoloShow" style="margin-bottom: 15px;">
                <option value="VARIETÀ">VARIETÀ</option>
                <option value="CABARET">CABARET</option>
                <option value="EUROVISION">EUROVISION</option>
                <option value="MR TERRASINI">MR TERRASINI</option>
                <option value="CINEMA STORY">CINEMA STORY</option>
            </select>

            <div style="display: flex; gap: 10px;">
                <button onclick="inviaTelegram()" class="btn btn-secondary" style="margin:0; flex:1;">
                    📢 Invia Link
                </button>
                
                <button onclick="stampaConTitolo()" class="btn" style="margin:0; flex:1; background:#fff; color:#000;">
                    🖨️ Stampa
                </button>
            </div>
        </div>
    <?php endif; ?>

    </main>

<script>
async function inviaTelegram() {
    if(!confirm("Inviare i link personalizzati a tutto il cast?")) return;
    
    try {
        const response = await fetch('api/sendTelegram.php');
        const data = await response.json();
        alert("Messaggi inviati con successo: " + data.messaggi_inviati);
    } catch (e) {
        alert("Errore nell'invio Telegram");
    }
}

function stampaConTitolo() {
    const titolo = document.getElementById('titoloShow').value;
    // Apre la pagina di stampa passando il titolo scelto come parametro URL
    window.open('stampa_scaletta.php?titolo=' + encodeURIComponent(titolo), '_blank');
}
</script>
        
        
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

        <a href="#" class="card menu-card full-width" onclick="event.preventDefault(); configuraBot();">
            <span>🤖</span>
            <strong>Configura Bot Telegram</strong>
        </a>

    </main>

    <footer style="margin-top:40px; text-align:center; opacity:0.5; font-size:0.8em;">
        showPlanner v1.0 | Ideato e sviluppato da Oscar Dicembri
    </footer>

    <script src="assets/js/admin.js"></script>

</body>
</html>