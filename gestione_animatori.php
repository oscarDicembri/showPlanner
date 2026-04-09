<?php
require_once("config/db.php");

// Recupero tutti gli animatori
$animatori = $pdo->query("SELECT * FROM sp_animators ORDER BY nome ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Animatori - showPlanner</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2>👥 Anagrafica Animatori</h2>
            <a href="nuovo_animatore.php" class="btn btn-secondary" style="width:auto;">+ Nuovo</a>
        </div>
    </header>

    <main>
        <?php foreach ($animatori as $a): ?>
            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:start;">
                    <div>
                        <h3 style="margin:0;"><?php echo htmlspecialchars($a['nome']); ?></h3>
                        <p style="font-size:0.8em; color:var(--secondary);">
                            Telegram: <?php echo $a['telegram_user'] ? '@'.$a['telegram_user'] : '<i>Non impostato</i>'; ?>
                        </p>
                    </div>
                    <a href="nuovo_animatore.php?id=<?php echo $a['id']; ?>" style="color:var(--primary); text-decoration:none;">Modifica</a>
                </div>
                
                <div style="margin-top:10px; padding-top:10px; border-top:1px solid #333;">
                    <small style="color:var(--text-secondary);">Link Personale:</small>
                    <input type="text" readonly value="https://oscardicembri.altervista.org/showPlanner/animatore.php?t=<?php echo $a['token']; ?>" 
                           style="font-size:0.7em; padding:5px; background:#111;">
                </div>
            </div>
        <?php endforeach; ?>
    </main>

    <div style="margin-top:20px;">
        <a href="index.php" style="color:var(--text-secondary);">← Torna alla Scaletta</a>
    </div>

</body>
</html>