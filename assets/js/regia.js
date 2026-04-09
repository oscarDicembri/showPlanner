// assets/js/regia.js

async function fetchLiveStatus() {
    const container = document.getElementById('liveContainer');
    const connStatus = document.getElementById('connectionStatus');

    try {
        const response = await fetch('api/getLiveStatus.php');
        const data = await response.json();

        if (data.length === 0) {
            container.innerHTML = `<div class="card"><p>Nessuna assegnazione per oggi.</p></div>`;
            return;
        }

        // Organizziamo i dati per Sketch
        const sketches = {};
        data.forEach(item => {
            if (!sketches[item.sketch]) sketches[item.sketch] = [];
            sketches[item.sketch].push(item);
        });

        // Generiamo l'HTML
        let html = "";
        for (const [nomeSketch, animatori] of Object.entries(sketches)) {
            html += `<div class="card">
                        <h3>${nomeSketch}</h3>`;
            
            animatori.forEach(an => {
                const isReady = parseInt(an.ready_props) === parseInt(an.total_props);
                const badgeClass = isReady ? 'status-ready' : 'status-waiting';
                const badgeText = isReady ? 'PRONTO' : 'IN PREPARAZIONE';

                html += `
                    <div class="animator-row">
                        <div>
                            <span>${an.animatore}</span>
                            <span class="progress-mini">(${an.ready_props}/${an.total_props})</span>
                        </div>
                        <span class="status-badge ${badgeClass}">${badgeText}</span>
                    </div>
                `;
            });

            html += `</div>`;
        }

        container.innerHTML = html;
        connStatus.innerText = "Aggiornato: " + new Date().toLocaleTimeString();
        connStatus.style.color = "var(--secondary)";

    } catch (error) {
        console.error("Errore fetch live:", error);
        connStatus.innerText = "Errore di connessione";
        connStatus.style.color = "var(--error)";
    }
}

// Avvia il monitoraggio
fetchLiveStatus();

// Aggiorna ogni 10 secondi
setInterval(fetchLiveStatus, 10000);