<?php
require_once("../config/db.php");
require_once("../config/telegram_config.php");

$content = file_get_contents("php://input");
$update = json_decode($content, true);

if (!$update) exit;

$chatId = $update['message']['chat']['id'];
$text = strtolower(trim($update['message']['text']));
$username = $update['message']['from']['username'] ?? null;

// Logica: l'animatore scrive il suo nome (es. "MariaElena")
// Il bot cerca nel DB se esiste un animatore con quel nome E senza telegram_id
$stmt = $pdo->prepare("SELECT id FROM sp_animators WHERE LOWER(nome) = ? AND telegram_id IS NULL");
$stmt->execute([$text]);
$animatore = $stmt->fetch();

if ($animatore) {
    $updateStmt = $pdo->prepare("UPDATE sp_animators SET telegram_id = ?, telegram_user = ? WHERE id = ?");
    $updateStmt->execute([$chatId, $username, $animatore['id']]);
    
    $risposta = "✅ Ciao! Ti ho riconosciuto. Da ora riceverai qui i tuoi impegni serali.";
} else {
    $risposta = "❌ Non ti ho trovato nel database o sei già registrato. Scrivi esattamente il tuo nome d'arte (es: MariaElena)";
}

// Funzione per rispondere (simile a quella di invio che abbiamo già)
file_get_contents("https://api.telegram.org/bot".TELEGRAM_TOKEN."/sendMessage?chat_id=$chatId&text=".urlencode($risposta));