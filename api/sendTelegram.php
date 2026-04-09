<?php
require_once("../config/db.php");
require_once("../config/telegram_config.php");

function inviaMessaggio($chatId, $testo) {
    $url = "https://api.telegram.org/bot" . TELEGRAM_TOKEN . "/sendMessage";
    $data = [
        'chat_id' => $chatId,
        'text' => $testo,
        'parse_mode' => 'Markdown' // Permette il grassetto e i link
    ];

    $options = [
        'http' => [
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($data),
        ],
    ];
    $context  = stream_context_create($options);
    return file_get_contents($url, false, $context);
}

// 1. Recuperiamo gli animatori che hanno sketch oggi
$sql = "SELECT DISTINCT an.nome, an.telegram_id, an.token 
        FROM sp_assignments a
        JOIN sp_animators an ON a.animator_id = an.id
        JOIN sp_events e ON a.event_id = e.id
        WHERE e.data = CURDATE() AND an.telegram_id IS NOT NULL";

$stmt = $pdo->query($sql);
$animatoriOggi = $stmt->fetchAll();

$inviati = 0;
foreach ($animatoriOggi as $a) {
    $link = "https://tuosito.altervista.org/animatore.php?t=" . $a['token'];
    $messaggio = "🎭 *Ciao " . $a['nome'] . "!* \nLa scaletta di stasera è pronta. \n\nClicca qui per vedere i tuoi ruoli e la tua checklist: \n[Apri showPlanner](" . $link . ")";
    
    if (inviaMessaggio($a['telegram_id'], $messaggio)) {
        $inviati++;
    }
}

echo json_encode(["success" => true, "messaggi_inviati" => $inviati]);