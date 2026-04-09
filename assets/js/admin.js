// assets/js/admin.js

let sketchCount = 0;

async function aggiungiSketchInScaletta() {
    const select = document.getElementById('selectSketch');
    const sketchId = select.value;
    const sketchNome = select.options[select.selectedIndex].text;

    if (!sketchId) return alert("Seleziona uno sketch!");

    sketchCount++;
    
    // Creiamo il contenitore per lo sketch nella scaletta
    const container = document.getElementById('scalettaContainer');
    const sketchBox = document.createElement('div');
    sketchBox.className = 'card';
    sketchBox.id = `sketch_box_${sketchCount}`;
    sketchBox.dataset.sketchId = sketchId;
    
    sketchBox.innerHTML = `
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3>${sketchCount}. ${sketchNome}</h3>
            <button class="btn-danger" style="width:auto; padding:5px 10px;" onclick="rimuoviDaScaletta(${sketchCount})">X</button>
        </div>
        <div class="ruoli-area" id="ruoli_target_${sketchCount}">
            <p style="color:var(--text-secondary);">Caricamento ruoli...</p>
        </div>
    `;
    
    container.appendChild(sketchBox);

    // Chiamata API per recuperare i ruoli dello sketch
    try {
        const response = await fetch(`api/getRoles.php?sketch_id=${sketchId}`);
        const ruoli = await response.json();
        
        const target = document.getElementById(`ruoli_target_${sketchCount}`);
        target.innerHTML = ""; // Puliamo il loading

        ruoli.forEach(ruolo => {
            target.innerHTML += creaRowRuolo(ruolo);
        });

    } catch (e) {
        console.error(e);
    }
}

// Funzione helper per creare l'HTML di ogni ruolo con la select animatori
function creaRowRuolo(ruolo) {
    let optionsAnimatori = `<option value="">-- Chi lo fa? --</option>`;
    listaAnimatori.forEach(a => {
        optionsAnimatori += `<option value="${a.id}">${a.nome}</option>`;
    });

    return `
        <div class="ruolo-row" data-role-id="${ruolo.id}" style="margin-top:15px; border-top:1px solid #333; padding-top:10px;">
            <p><strong>Ruolo:</strong> ${ruolo.nome_ruolo}</p>
            <select class="select-animatore">${optionsAnimatori}</select>
            <textarea class="note-animatore" placeholder="Note per l'animatore..."></textarea>
        </div>
    `;
}

function rimuoviDaScaletta(id) {
    document.getElementById(`sketch_box_${id}`).remove();
}

async function salvaTutto() {
    const dataEvento = document.getElementById('dataEvento').value;
    const assignments = [];

    // Cicliamo tutti i blocchi sketch inseriti
    document.querySelectorAll('[id^="sketch_box_"]').forEach(box => {
        const sketchId = box.dataset.sketchId;
        
        // Per ogni sketch, cicliamo i ruoli
        box.querySelectorAll('.ruolo-row').forEach(row => {
            assignments.push({
                sketch_id: sketchId,
                role_id: row.dataset.roleId,
                animator_id: row.querySelector('.select-animatore').value,
                note: row.querySelector('.note-animatore').value,
                data: dataEvento // Inseriamo la data per ogni assegnazione
            });
        });
    });

    if (assignments.length === 0) return alert("La scaletta è vuota!");

    // Invio al database tramite l'API saveSetlist.php che abbiamo ottimizzato prima
    const response = await fetch('api/saveSetlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ assignments: assignments })
    });

    const res = await response.json();
    if (res.success) {
        alert("Scaletta salvata! Ora puoi inviarla su Telegram.");
    }
}