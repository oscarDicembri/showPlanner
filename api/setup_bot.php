<?php
// api/setup_bot.php
require_once("../config/telegram_config.php");
header('Content-Type: application/json');

$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https://" : "http://";
// Nota: Su Altervista usa sempre l'indirizzo HTTPS se disponibile
$webhook_url = "https://" . $_SERVER['HTTP_HOST'] . "/api/bot_webhook.php";

$api_url = "https://api.telegram.org/bot" . TELEGRAM_TOKEN . "/setWebhook?url=" . $webhook_url;

// Usiamo cURL invece di file_get_contents
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Importante per evitare problemi di certificati
$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    echo json_encode(["success" => false, "error" => "Errore cURL: " . $err]);
    exit;
}

$result = json_decode($response, true);

if ($result && $result['ok']) {
    echo json_encode([
        "success" => true, 
        "message" => "Il bot ora punta a: " . $webhook_url
    ]);
} else {
    $msg = $result['description'] ?? "Risposta vuota da Telegram.";
    echo json_encode(["success" => false, "error" => $msg]);
}