// assets/js/animatore.js

async function updateStatus(itemId, checkbox) {
    const labelText = checkbox.nextElementSibling;
    const newStatus = checkbox.checked ? 1 : 0;

    // Feedback visivo immediato (ottimo per la UX)
    if (newStatus) {
        labelText.classList.add('strikethrough');
    } else {
        labelText.classList.remove('strikethrough');
    }

    try {
        const response = await fetch('api/updateChecklist.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                id: itemId,
                status: newStatus
            })
        });

        const result = await response.json();

        if (!result.success) {
            alert("Errore nel salvataggio. Riprova.");
            // Re-inverto lo stato se fallisce
            checkbox.checked = !checkbox.checked;
            labelText.classList.toggle('strikethrough');
        }
    } catch (error) {
        console.error("Errore di rete:", error);
        alert("Controlla la tua connessione internet.");
    }
}