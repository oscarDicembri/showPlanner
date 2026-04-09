<?php
require_once("config/db.php");

// Recuperiamo tutti gli sketch per il selettore principale
$sketches = $pdo->query("SELECT * FROM sp_sketches ORDER BY nome ASC")->fetchAll();

// Recuperiamo tutti gli animatori per i menu a tendina dei ruoli
$animatori = $pdo->query("SELECT * FROM sp_animators ORDER BY nome ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer - showPlanner</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h2>📅 Programma Serata</h2>
        <input type="date" id="dataEvento" value="<?php echo date('Y-m-d'); ?>">
    </header>

    <main>
        <section class="card">
            <h4>Aggiungi Sketch alla scaletta</h4>
            <select id="selectSketch">
                <option value="">-- Seleziona uno Sketch --</option>
                <?php foreach ($sketches as $s): ?>
                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['nome']); ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-secondary" onclick="aggiungiSketchInScaletta()">+ Inserisci in Scaletta</button>
        </section>

        <div id="scalettaContainer"></div>

        <button class="btn btn-primary" onclick="salvaTutto()" style="margin-top: 30px; position: sticky; bottom: 10px; box-shadow: 0 -5px 15px rgba(0,0,0,0.5);">
            🚀 Salva e Invia Scaletta
        </button>
    </main>

    <script>
        const listaAnimatori = <?php echo json_encode($animatori); ?>;
    </script>
    <script src="assets/js/admin.js"></script>
</body>
</html>