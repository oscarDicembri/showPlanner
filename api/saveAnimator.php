<?php
require_once("../config/db.php");

$id = $_POST['id'] ?: null;
$nome = $_POST['nome'];
$telegram_user = str_replace('@', '', $_POST['telegram_user']); // Pulizia @

try {
    if ($id) {
        // Update
        $stmt = $pdo->prepare("UPDATE sp_animators SET nome = ?, telegram_user = ? WHERE id = ?");
        $stmt->execute([$nome, $telegram_user, $id]);
    } else {
        // Insert con generazione Token
        $token = bin2hex(random_bytes(16)); // Genera una stringa casuale di 32 caratteri
        $stmt = $pdo->prepare("INSERT INTO sp_animators (nome, telegram_user, token) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $telegram_user, $token]);
    }

    header("Location: ../gestione_animatori.php?success=1");
} catch (Exception $e) {
    die("Errore nel salvataggio: " . $e->getMessage());
}