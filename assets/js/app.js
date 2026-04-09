// Recupero ruoli moderno
async function fetchRoles(sketchId) {
    try {
        const response = await fetch(`api/getRoles.php?sketch_id=${sketchId}`);
        if (!response.ok) throw new Error('Errore di rete');
        
        const data = await response.json();
        // render dinamico ruoli...
        console.log("Ruoli recuperati:", data);
        
    } catch (error) {
        console.error("Errore nel fetch ruoli:", error);
        alert("Impossibile caricare i ruoli.");
    }
}

// Aggiornamento checklist live moderno
async function toggleChecklist(itemId, newStatus) {
    try {
        const response = await fetch('api/updateChecklist.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: itemId, status: newStatus })
        });
        
        const result = await response.json();
        if (result.error) throw new Error(result.error);
        
        console.log("Stato aggiornato con successo!");
        
    } catch (error) {
        console.error("Errore salvataggio:", error);
        // Qui potresti rimettere il checkbox nello stato precedente se fallisce!
    }
}