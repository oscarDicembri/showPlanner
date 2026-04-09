<?php
require_once("../config/db.php");
require_once("../config/telegram_config.php");

// IMPOSTAZIONI MASTER
$OSCAR_ID = "810169152"; // <--- ASSICURATI CHE SIA IL TUO ID NUMERICO

function inviaMessaggio($chatId, $testo) {
    $url = "https://api.telegram.org/bot" . TELEGRAM_TOKEN . "/sendMessage";
    $data = ['chat_id' => $chatId, 'text' => $testo, 'parse_mode' => 'Markdown'];
    $options = ['http' => ['header' => "Content-type: application/x-www-form-urlencoded\r\n", 'method' => 'POST', 'content' => http_build_query($data)]];
    $context = stream_context_create($options);
    return file_get_contents($url, false, $context);
}

// 1. Recuperiamo l'ultimo evento salvato
$stmtEv = $pdo->query("SELECT id, data FROM sp_events ORDER BY id DESC LIMIT 1");
$evento = $stmtEv->fetch();
if (!$evento) die(json_encode(["success" => false, "error" => "Nessun evento trovato"]));
$event_id = $evento['id'];

// 2. Recuperiamo TUTTE le assegnazioni (anche di chi non ha telegram)
$sql = "SELECT an.id as anim_id, an.nome, an.telegram_id, an.token, 
               s.nome as sketch_nome, r.nome_ruolo, a.note,
               (SELECT GROUP_CONCAT(p.nome SEPARATOR ' + ') 
                FROM sp_role_props rp 
                JOIN sp_props p ON rp.prop_id = p.id 
                WHERE rp.role_id = r.id) as oggetti
        FROM sp_assignments a
        JOIN sp_animators an ON a.animator_id = an.id
        JOIN sp_sketches s ON a.sketch_id = s.id
        JOIN sp_roles r ON a.role_id = r.id
        WHERE a.event_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$event_id]);
$tutte_assegnazioni = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Raggruppiamo per animatore per i messaggi singoli
$per_animatore = [];
foreach ($tutte_assegnazioni as $row) {
    $per_animatore[$row['anim_id']][] = $row;
}

$inviati = 0;
$report_master = "🎧 *REPORT MASTER REGIA*\nData: " . date('d/m', strtotime($evento['data'])) . "\n\n";

// 3. Ciclo di invio
foreach ($per_animatore as $anim_id => $compiti) {
    $a = $compiti[0];
    
    // Costruiamo il blocco di testo per questo animatore
    $corpo_messaggio = "*👤 " . $a['nome'] . "*\n";
    foreach ($compiti as $c) {
        $corpo_messaggio .= "▪️ " . $c['sketch_nome'] . " (" . $c['nome_ruolo'] . ")\n";
        if($c['oggetti']) $corpo_messaggio .= "  └ 📦 " . $c['oggetti'] . "\n";
        if($c['note']) $corpo_messaggio .= "  └ 📝 _" . $c['note'] . "_\n";
    }
    $corpo_messaggio .= "\n";

    // Aggiungiamo questo animatore al report di Oscar
    $report_master .= $corpo_messaggio;

    // Se l'animatore ha Telegram, gli inviamo il suo link personale
    if (!empty($a['telegram_id'])) {
        $msg_personale = "🎭 *I TUOI COMPITI*\n\n" . $corpo_messaggio;
        $msg_personale .= "🔗 [APRI CHECKLIST](https://oscardicembri.altervista.org/showPlanner/animatore.php?t=" . $a['token'] . ")";
        
        if (inviaMessaggio($a['telegram_id'], $msg_personale)) {
            $inviati++;
        }
    }
}

// 4. INVIO FINALE A OSCAR
$report_master .= "🔗 [VAI ALLA REGIA LIVE](https://oscardicembri.altervista.org/showPlanner/regia.php)";
inviaMessaggio($OSCAR_ID, $report_master);

echo json_encode(["success" => true, "messaggi_inviati" => $inviati, "master_sent" => true]);