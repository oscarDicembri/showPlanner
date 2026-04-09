<?php

ini_set('display_errors', 1);

// index.php
require_once("config/db.php");

// 1. Recuperiamo tutti gli sketch per il selettore
$sketches = $pdo->query("SELECT * FROM sp_sketches ORDER BY nome ASC")->fetchAll();

// 2. Recuperiamo tutti gli animatori per le assegnazioni
$animatori = $pdo->query("SELECT * FROM sp_animators ORDER BY nome ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crea Scaletta - showPlanner</title>
    
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* Stili specifici per questa pagina per migliorare la UX mobile */
        #scalettaContainer {
            margin-top: 20px;
        }
        .ruolo-row {
            background: rgba(255, 255, 255, 0.05);
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        header {
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 10px;
        }
        .sticky-footer {
            position: sticky;
            bottom: 0;
            background: var(--bg-color);
            padding: 15px 0;
            border-top: 1px solid var(--border-color);
        }
    </style>
</head>
<body>

    <header>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2>🎭 Programma Serata</h2>
            <a href="dashboard.php" style="color:var(--text-secondary); text-decoration:none; font-size:0.9em;">Indietro</a>
        </div>
        <label for="dataEvento">Data Evento:</label>
        <input type="date" id="dataEvento" value="<?php echo date('Y-m-d'); ?>">
    </header>

    <main>
        <section class="card">
            <h4>Aggiungi uno Sketch</h4>
            <p style="font-size: 0.8em; color: var(--text-secondary); margin-bottom: 10px;">
                Scegli lo sketch e clicca su inserisci per assegnare i ruoli.
            </p>
            <select id="selectSketch">
                <option value="">-- Seleziona uno Sketch --</option>
                <?php foreach ($sketches as $s): ?>
                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['nome']); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="button" class="btn btn-secondary" onclick="aggiungiSketchInScaletta()">
                ➕ Inserisci in Scaletta
            </button>
        </section>

        <div id="scalettaContainer">
            </div>

        <div class="sticky-footer">
            <button type="button" class="btn btn-primary" onclick="salvaScaletta()">
                💾 Salva e Vai alla Dashboard
            </button>
        </div>
    </main>

    <script>
        // Passiamo la lista degli animatori a JS prima di caricare admin.js
        const listaAnimatori = <?php echo json_encode($animatori); ?>;
        console.log("Dati animatori caricati in index.php");
    </script>

    <script src="assets/js/admin.js"></script>

</body>
</html>