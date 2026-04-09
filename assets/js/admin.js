// assets/js/admin.js
console.log("✅ File admin.js caricato correttamente!");

let sketchCount = 0;

/**
 * Aggiunge un nuovo blocco sketch alla scaletta
 */
async function aggiungiSketchInScaletta() {
    const select = document.getElementById('selectSketch');
    const sketchId = select.value;
    const sketchNome = select.options[select.selectedIndex].text;

    if (!sketchId) {
        alert("Per favore, seleziona uno sketch dalla lista.");
        return;
    }

    sketchCount++;
    const container = document.getElementById('scalettaContainer');
    const sketchBox = document.createElement('div');
    sketchBox.className = 'card';
    sketchBox.id = `sketch_box_${sketchCount}`;
    sketchBox.dataset.sketchId = sketchId;
    
    // Struttura HTML del blocco sketch
    sketchBox.innerHTML = `
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3 style="color:var(--primary);">${sketchNome}</h3>
            <button class="btn-danger" style="width:auto; padding:5px 15px;" onclick="document.getElementById('sketch_box_${sketchCount}').remove()">Rimuovi</button>
        </div>
        <div class="ruoli-area" id="ruoli_target_${sketchCount}" style="margin-top:10px;">
            <p style="color:var(--text-secondary);">Caricamento ruoli in corso...</p>
        </div>
    `;
    container.appendChild(sketchBox);

    // Chiamata API per ottenere i ruoli collegati allo sketch scelto
    try {
        const response = await fetch(`api/getRoles.php?sketch_id=${sketchId}`);
        const ruoli = await response.json();
        const target = document.getElementById(`ruoli_target_${sketchCount}`);
        target.innerHTML = "";

        if (ruoli.length === 0) {
            target.innerHTML = "<p>Nessun ruolo definito per questo sketch.</p>";
        }

        ruoli.forEach(ruolo => {
            target.innerHTML += creaRowRuolo(ruolo);
        });
    } catch (e) {
        console.error("Errore nel caricamento dei ruoli:", e);
        alert("Impossibile caricare i ruoli per questo sketch.");
    }
}

/**
 * Genera l'HTML per ogni singolo ruolo (Select animatori + Note)
 */
function creaRowRuolo(ruolo) {
    // Genera dinamicamente le opzioni usando la variabile globale 'listaAnimatori' definita in index.php
    let options = `<option value="">-- Chi interpreta ${ruolo.nome_ruolo}? --</option>`;
    if (typeof listaAnimatori !== 'undefined') {
        listaAnimatori.forEach(a => {
            options += `<option value="${a.id}">${a.nome}</option>`;
        });
    }

    return `
        <div class="ruolo-row" data-role-id="${ruolo.id}" style="margin-top:15px; border-top:1px solid #444; padding-top:10px;">
            <p style="margin-bottom:5px;"><strong>🎭 Ruolo:</strong> ${ruolo.nome_ruolo}</p>
            <select class="select-animatore">${options}</select>
            <textarea class="note-animatore" placeholder="Note specifiche (es: entra da destra, cambia costume veloce)"></textarea>
        </div>
    `;
}

/**
 * Raccoglie tutti i dati inseriti e li invia al server
 */
async function salvaScaletta() {
    console.log("Avvio salvataggio scaletta...");
    const dataEvento = document.getElementById('dataEvento').value;
    const assignments = [];

    // Seleziona tutti i blocchi sketch presenti nel container
    const sketchBlocks = document.querySelectorAll('[id^="sketch_box_"]');
    
    if (sketchBlocks.length === 0) {
        alert("La scaletta è vuota! Aggiungi almeno uno sketch.");
        return;
    }

    sketchBlocks.forEach(box => {
        const sketchId = box.dataset.sketchId;
        const rows = box.querySelectorAll('.ruolo-row');
        
        rows.forEach(row => {
            const animatorId = row.querySelector('.select-animatore').value;
            const note = row.querySelector('.note-animatore').value;
            
            // Salviamo solo se è stato selezionato un animatore
            if (animatorId) {
                assignments.push({
                    event_date: dataEvento,
                    sketch_id: sketchId,
                    role_id: row.dataset.roleId,
                    animator_id: animatorId,
                    note: note
                });
            }
        });
    });

    if (assignments.length === 0) {
        alert("Attenzione: devi assegnare almeno un animatore a un ruolo per salvare.");
        return;
    }

    // Invio dati all'API
    try {
        const response = await fetch('api/saveSetlist.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ assignments: assignments })
        });

        const res = await response.json();
        
        if (res.success) {
            console.log("Salvataggio completato con successo!");
            window.location.href = 'dashboard.php?saved=1';
        } else {
            alert("Errore del server: " + (res.error || "Errore sconosciuto"));
        }
    } catch (error) {
        console.error("Errore durante la fetch:", error);
        alert("Errore di rete o server non raggiungibile.");
    }
}

async function configuraBot() {
    if(!confirm("Vuoi aggiornare il Webhook di Telegram con l'URL attuale?")) return;

    try {
        const response = await fetch('api/setup_bot.php');
        const data = await response.json();

        if (data.success) {
            alert("✅ Ottimo! Webhook impostato.\n" + data.message);
        } else {
            alert("❌ Errore Bot: " + data.error);
        }
    } catch (error) {
        console.error(error);
        alert("🚨 Errore di rete durante la configurazione.");
    }
}

async function deleteSketch(id) {
    if (!confirm("Sei sicuro di voler eliminare definitivamente questo sketch?")) return;

    try {
        const response = await fetch(`api/delete_sketch.php?id=${id}`);
        const data = await response.json();

        if (data.success) {
            alert("✅ Sketch eliminato.");
            location.reload(); // Ricarica per aggiornare la lista
        } else {
            alert("❌ Errore: " + data.error);
        }
    } catch (e) {
        alert("🚨 Errore di connessione.");
    }
}

function editSketch(id) {
    // Reindirizziamo alla pagina di creazione passandogli l'ID per la modifica
    window.location.href = `nuovo_spettacolo.php?edit_id=${id}`;
}

async function aggiungiSketchInScaletta() {
    const select = document.getElementById('selectSketch');
    const sketchId = select.value;
    const sketchNome = select.options[select.selectedIndex].text;

    if (!sketchId) {
        alert("Seleziona uno sketch prima!");
        return;
    }

    try {
        // 1. Chiediamo al server i dettagli (ruoli, predefiniti, oggetti)
        const response = await fetch(`api/get_sketch_details.php?id=${sketchId}`);
        const data = await response.json();

        if (!data.success) {
            alert("Errore nel recupero dettagli sketch");
            return;
        }

        // 2. Creiamo il contenitore della riga in scaletta
        const container = document.getElementById('scalettaContainer');
        const sketchDiv = document.createElement('div');
        sketchDiv.className = 'card item-scaletta';
        sketchDiv.dataset.sketchId = sketchId; // Utile per il salvataggio
        
        // Prepariamo l'HTML dei ruoli
        let ruoliHtml = '';
        data.ruoli.forEach(ruolo => {
            // Generiamo le opzioni del menù a tendina con l'animatore predefinito selezionato
            let selectAnimatori = `<select name="animatore_assegnato[]" class="select-animatore">
                <option value="">-- Seleziona --</option>`;
            
            listaAnimatori.forEach(a => {
                // Se il nome dell'animatore nel DB corrisponde al predefinito dello sketch, lo selezioniamo
                const isSelected = (a.nome === ruolo.default_animator) ? 'selected' : '';
                selectAnimatori += `<option value="${a.id}" ${isSelected}>${a.nome}</option>`;
            });
            selectAnimatori += `</select>`;

            ruoliHtml += `
                <div class="ruolo-row">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px;">
                        <span style="flex:1;"><strong>${ruolo.nome_ruolo}</strong></span>
                        <div style="flex:1;">${selectAnimatori}</div>
                    </div>
                    ${ruolo.oggetti ? `<small style="color:var(--text-secondary); display:block; margin-top:5px;">📦 Oggetti: ${ruolo.oggetti}</small>` : ''}
                </div>
            `;
        });

        sketchDiv.innerHTML = `
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:15px; border-bottom:1px solid #444; padding-bottom:10px;">
                <h3 style="margin:0;">🎭 ${sketchNome}</h3>
                <button type="button" class="btn-small btn-danger" onclick="this.closest('.card').remove()">Elimina</button>
            </div>
            <div class="ruoli-container">
                ${ruoliHtml}
            </div>
        `;

        container.appendChild(sketchDiv);
        
        // Reset della select principale
        select.value = "";

    } catch (error) {
        console.error("Errore:", error);
        alert("🚨 Errore di connessione al server.");
    }
}