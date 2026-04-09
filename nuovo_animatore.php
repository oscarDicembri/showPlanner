<?php
require_once("config/db.php");

$id = $_GET['id'] ?? null;
$animatore = ['nome' => '', 'telegram_user' => ''];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM sp_animators WHERE id = ?");
    $stmt->execute([$id]);
    $animatore = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Modifica' : 'Nuovo'; ?> Animatore</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h2><?php echo $id ? '📝 Modifica' : '👤 Nuovo'; ?> Animatore</h2>

    <form action="api/saveAnimator.php" method="POST" class="card">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <label>Nome d'arte / Reale:</label>
        <input type="text" name="nome" value="<?php echo htmlspecialchars($animatore['nome']); ?>" required placeholder="Es. MariaElena">

        <label>Username Telegram (senza @):</label>
        <input type="text" name="telegram_user" value="<?php echo htmlspecialchars($animatore['telegram_user']); ?>" placeholder="Es. maria_dev_99">

        <button type="submit" class="btn btn-primary">Salva Animatore</button>
        <a href="gestione_animatori.php" class="btn btn-danger" style="display:block; text-decoration:none;">Annulla</a>
    </form>

</body>
</html>