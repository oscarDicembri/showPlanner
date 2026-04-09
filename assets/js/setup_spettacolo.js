let ruoloCount = 0;

// Funzione per aggiungere un blocco Ruolo
function aggiungiRuolo() {
    ruoloCount++;
    const container = document.getElementById('ruoliContainer');
    
    const ruoloHTML = `
        <div class="ruolo-card" id="ruolo_${ruoloCount}">
            <h4>Ruolo #${ruoloCount}</h4>
            <input type="text" class="nome-ruolo" placeholder="Nome Ruolo (es. Fioraia)" required>
            
            <input type="text" class="animatore-default" placeholder="Animatore Predefinito (es. MariaElena)">
            
            <label><small>Oggetti necessari (separati da virgola):</small></label>
            <input type="text" class="oggetti-ruolo" placeholder="Es. fiori, vestito bianco, scarpe">
            
            <button type="button" class="btn-danger" onclick="rimuoviRuolo(${ruoloCount})">Rimuovi Ruolo</button>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', ruoloHTML);
}

function rimuoviRuolo(id) {
    document.getElementById(`ruolo_${id}`).remove();
}

// Inserisce automaticamente il primo ruolo all'apertura della pagina
aggiungiRuolo();

// Gestione del salvataggio
document.getElementById('formNuovoSpettacolo').addEventListener('submit', async function(e) {
    e.preventDefault(); // Evita il ricaricamento della pagina

    // 1. Raccogliamo i dati
    const payload = {
        nome_sketch: document.getElementById('nomeSketch').value,
        ruoli: []
    };

    const cards = document.querySelectorAll('.ruolo-card');
    cards.forEach(card => {
        const nomeRuolo = card.querySelector('.nome-ruolo').value;
        const animatore = card.querySelector('.animatore-default').value;
        const oggettiStr = card.querySelector('.oggetti-ruolo').value;
        
        // Trasforma la stringa "fiori, spada" in un array ["fiori", "spada"]
        const oggettiArray = oggettiStr.split(',').map(item => item.trim()).filter(item => item !== "");

        payload.ruoli.push({
            nome: nomeRuolo,
            default_animator: animatore,
            oggetti: oggettiArray
        });
    });

    // 2. Inviamo a PHP
    try {
        const response = await fetch('api/saveNewSketch.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        
        if (result.success) {
            alert("Spettacolo salvato con successo!");
            window.location.reload(); // Ricarica la pagina pulita
        } else {
            alert("Errore: " + result.error);
        }
    } catch (error) {
        console.error("Errore di rete:", error);
    }
});