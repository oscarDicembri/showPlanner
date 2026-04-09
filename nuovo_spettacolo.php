<?php

ini_set('display_errors', 1);
require_once("config/db.php");

$edit_id = $_GET['edit_id'] ?? null;
$sketch = ['nome' => '', 'descrizione' => ''];
$ruoli = [];

$stmtAnimatori = $pdo->query("SELECT id, nome FROM sp_animators ORDER BY nome ASC");
$tutti_animatori = $stmtAnimatori->fetchAll();

if ($edit_id) {
    // Recupero dati dello sketch
    $stmt = $pdo->prepare("SELECT * FROM sp_sketches WHERE id = ?");
    $stmt->execute([$edit_id]);
    $sketch = $stmt->fetch();

    if ($sketch) {
        // Recupero i ruoli associati
        $stmtRuoli = $pdo->prepare("SELECT * FROM sp_roles WHERE sketch_id = ?");
        $stmtRuoli->execute([$edit_id]);
        $ruoli = $stmtRuoli->fetchAll();
    } else {
        // Se l'ID non esiste, resettiamo l'edit_id
        $edit_id = null;
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $edit_id ? "Modifica" : "Nuovo"; ?> Spettacolo - showPlanner</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="container">
        <header style="margin-top: 20px;">
            <h1><?php echo $edit_id ? "✏️ Modifica Sketch" : "🎭 Nuovo Sketch"; ?></h1>
            <a href="dashboard.php" class="btn-back">⬅️ Torna alla Dashboard</a>
        </header>

        <form id="formSketch" class="card">
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            
            <div class="form-group">
                <label>Titolo dello Sketch</label>
                <input type="text" name="nome" value="<?php echo htmlspecialchars($sketch['nome']); ?>" required placeholder="Es: Il re leone">
            </div>

            <div class="form-group">
                <label>Note Regia / Descrizione</label>
                <textarea name="descrizione" rows="3" placeholder="Note per audio e luci..."><?php echo htmlspecialchars($sketch['descrizione']); ?></textarea>
            </div>

            <hr>
            <h3>👥 Ruoli</h3>
            <div id="ruoli-container"> 
                <?php if ($edit_id && count($ruoli) > 0): ?>
                    <?php foreach ($ruoli as $r): ?>
                        <div class="ruolo-item card" style="padding: 15px; margin-bottom: 10px; border-left: 4px solid #007bff;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                <strong>🎭 Dettagli Ruolo</strong>
                                <button type="button" onclick="this.closest('.ruolo-item').remove()" class="btn-remove btn-danger">✖</button>
                            </div>

                            <input type="text" name="ruolo_nome[]" value="<?php echo htmlspecialchars($r['nome_ruolo'] ?? ''); ?>" placeholder="Nome Ruolo" required style="width: 100%; margin-bottom: 8px;">

                            <div class="form-group" style="margin-bottom: 8px;">
                                <select name="ruolo_animatore[]" style="width: 100%; padding: 8px;">
                                    <option value="">-- Seleziona Animatore --</option>
                                    <?php foreach ($tutti_animatori as $a): ?>
                                        <option value="<?php echo htmlspecialchars($a['nome']); ?>" 
                                            <?php echo ($r['default_animator'] == $a['nome']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($a['nome']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <input type="text" name="ruolo_oggetti[]" value="<?php echo htmlspecialchars($r['oggetti'] ?? ''); ?>" placeholder="Oggetti (separati da virgola)" style="width: 100%;">
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <button type="button" onclick="aggiungiRuolo()" class="btn-secondary" style="margin-top: 10px;">+ Aggiungi Ruolo</button>
            
            <div style="margin-top: 30px;">
                <button type="submit" class="btn-primary" style="width: 100%;">
                    <?php echo $edit_id ? "💾 Salva Modifiche" : "🚀 Crea Sketch"; ?>
                </button>
            </div>
        </form>

        <section class="card mt-20">
            <h3>📚 Libreria Sketch</h3>
            <div style="overflow-x: auto;">
                <table class="full-width-table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th style="text-align: right;">Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $all = $pdo->query("SELECT * FROM sp_sketches ORDER BY nome ASC")->fetchAll();
                        if (count($all) > 0):
                            foreach ($all as $s): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($s['nome']); ?></strong></td>
                                    <td style="text-align: right;">
                                        <a href="nuovo_spettacolo.php?edit_id=<?php echo $s['id']; ?>" class="btn-small">✏️</a>
                                        <button onclick="deleteSketch(<?php echo $s['id']; ?>)" class="btn-small btn-danger">🗑️</button>
                                    </td>
                                </tr>
                            <?php endforeach; 
                        else: ?>
                            <tr><td colspan="2">Nessun video in libreria.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    
    <script>
        // Questo trasforma l'array PHP in un oggetto che JavaScript può leggere
        const listaAnimatori = <?php echo json_encode($tutti_animatori); ?>;
    </script>
    
    <script src="assets/js/admin.js"></script>
    <script src="assets/js/setup_spettacolo.js"></script>
</body>
</html>