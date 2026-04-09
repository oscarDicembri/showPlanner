<?php
require_once("config/db.php");

$token = $_GET['t'] ?? null;

if (!$token) {
    die("Accesso negato. Token mancante.");
}

// 1. Identifichiamo l'animatore tramite il token
$stmtAnim = $pdo->prepare("SELECT id, nome FROM sp_animators WHERE token = ?");
$stmtAnim->execute([$token]);
$animatore = $stmtAnim->fetch();

if (!$animatore) {
    die("Token non valido.");
}

// 2. Recuperiamo la scaletta di OGGI per questo animatore
// Usiamo i JOIN per avere i nomi degli sketch, dei ruoli e gli oggetti della checklist
$sql = "SELECT 
            s.nome AS sketch_nome, 
            r.nome_ruolo, 
            a.note, 
            cs.id AS checklist_id, 
            cs.status, 
            p.nome AS prop_nome
        FROM sp_assignments a
        JOIN sp_sketches s ON a.sketch_id = s.id
        JOIN sp_roles r ON a.role_id = r.id
        LEFT JOIN sp_checklist_status cs ON cs.assignment_id = a.id
        LEFT JOIN sp_props p ON cs.prop_id = p.id
        WHERE a.animator_id = ? 
        AND a.event_id IN (SELECT id FROM sp_events WHERE data = CURDATE())
        ORDER BY a.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$animatore['id']]);
$rows = $stmt->fetchAll();

// Organizziamo i dati: uno sketch può avere più oggetti nella checklist
$scaletta = [];
foreach ($rows as $row) {
    $sketchNome = $row['sketch_nome'];
    if (!isset($scaletta[$sketchNome])) {
        $scaletta[$sketchNome] = [
            'ruolo' => $row['nome_ruolo'],
            'note' => $row['note'],
            'checklist' => []
        ];
    }
    if ($row['checklist_id']) {
        $scaletta[$sketchNome]['checklist'][] = [
            'id' => $row['checklist_id'],
            'nome' => $row['prop_nome'],
            'status' => $row['status']
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Animatore - <?php echo htmlspecialchars($animatore['nome']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .check-item {
            display: flex;
            align-items: center;
            background: #252525;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            cursor: pointer;
        }
        .check-item input { width: auto; margin-right: 15px; transform: scale(1.5); }
        .strikethrough { text-decoration: line-through; color: var(--text-secondary); }
        .note-box { font-style: italic; color: var(--secondary); margin-bottom: 10px; }
    </style>
</head>
<body>

    <header>
        <p>Ciao, <strong><?php echo htmlspecialchars($animatore['nome']); ?></strong>!</p>
        <h2>I tuoi impegni di oggi</h2>
    </header>

    <main>
        <?php if (empty($scaletta)): ?>
            <div class="card">
                <p>Nessuno sketch assegnato per stasera. Riposati! 🍺</p>
            </div>
        <?php else: ?>
            <?php foreach ($scaletta as $titolo => $dati): ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($titolo); ?></h3>
                    <p><strong>Ruolo:</strong> <?php echo htmlspecialchars($dati['ruolo']); ?></p>
                    
                    <?php if ($dati['note']): ?>
                        <div class="note-box">📝 <?php echo htmlspecialchars($dati['note']); ?></div>
                    <?php endif; ?>

                    <div class="checklist">
                        <?php foreach ($dati['checklist'] as $item): ?>
                            <label class="check-item">
                                <input type="checkbox" 
                                       onchange="updateStatus(<?php echo $item['id']; ?>, this)" 
                                       <?php echo $item['status'] ? 'checked' : ''; ?>>
                                <span class="<?php echo $item['status'] ? 'strikethrough' : ''; ?>">
                                    <?php echo htmlspecialchars($item['nome']); ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

    <script src="assets/js/animatore.js"></script>
</body>
</html>