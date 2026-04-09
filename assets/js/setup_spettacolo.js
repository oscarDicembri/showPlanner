/**
 * GESTIONE CREAZIONE/MODIFICA SPETTACOLO
 */

// 1. Funzione per aggiungere un nuovo blocco ruolo nel DOM
function aggiungiRuolo() {
    const container = document.getElementById('ruoli-container');
    if (!container) return;

    // Costruiamo le opzioni del menù a tendina
    let options = '<option value="">-- Seleziona Animatore (opzionale) --</option>';
    listaAnimatori.forEach(animatore => {
        options += `<option value="${animatore.nome}">${animatore.nome}</option>`;
    });

    const div = document.createElement('div');
    div.className = 'ruolo-item card';
    div.style.padding = '15px';
    div.style.marginBottom = '10px';
    div.style.borderLeft = '4px solid #007bff';

    div.innerHTML = `
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <strong>🎭 Dettagli Ruolo</strong>
            <button type="button" onclick="this.closest('.ruolo-item').remove()" class="btn-remove btn-danger" style="padding: 2px 8px;">✖</button>
        </div>
        <div class="form-group" style="margin-bottom: 8px;">
            <input type="text" name="ruolo_nome[]" placeholder="Nome Ruolo (es. Presentatore)" required style="width: 100%;">
        </div>
        <div class="form-group" style="margin-bottom: 8px;">
            <select name="ruolo_animatore[]" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ddd;">
                ${options}
            </select>
        </div>
        <div class="form-group">
            <input type="text" name="ruolo_oggetti[]" placeholder="Oggetti di Scena" style="width: 100%;">
        </div>
    `;
    container.appendChild(div);
}

// 2. Inizializzazione al caricamento della pagina
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('ruoli-container');
    
    // Se stiamo creando un nuovo sketch (container vuoto), aggiungiamo il primo campo
    if (container && container.children.length === 0) {
        aggiungiRuolo();
    }

    // 3. Gestione invio Form
    const form = document.getElementById('formSketch'); // Verifica che l'ID nel PHP sia formSketch
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(form);
            const isEdit = formData.get('id') !== "" && formData.get('id') !== null;
            const endpoint = isEdit ? 'api/update_sketch.php' : 'api/saveNewSketch.php';

            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    body: formData // Inviamo come FormData per gestire facilmente gli array ruoli[]
                });
                
                const data = await response.json();
                if (data.success) {
                    alert(isEdit ? "✅ Modifiche salvate!" : "✅ Sketch creato con successo!");
                    window.location.href = 'nuovo_spettacolo.php';
                } else {
                    alert("❌ Errore: " + data.error);
                }
            } catch (error) {
                console.error("Errore invio:", error);
                alert("🚨 Errore di rete o database.");
            }
        });
    }
});