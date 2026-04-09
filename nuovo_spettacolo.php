<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aggiungi Spettacolo - showPlanner</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h2>🎭 Nuovo Spettacolo</h2>
    
    <form id="formNuovoSpettacolo">
        <label>Nome dello Sketch:</label>
        <input type="text" id="nomeSketch" required placeholder="Es. If, Samurai, Ping Pong">

        <div id="ruoliContainer">
            </div>

        <button type="button" class="btn-secondary" onclick="aggiungiRuolo()">+ Aggiungi Ruolo</button>
        <hr style="border-color: #333; margin: 30px 0;">
        <button type="submit" class="btn-primary">💾 Salva Spettacolo nel DB</button>
    </form>

    <script src="assets/js/setup_spettacolo.js"></script>
</body>
</html>