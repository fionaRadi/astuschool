function shareProfile() {
    const url = window.location.href;
    if (navigator.share) {
        navigator.share({ title: 'Profil SchoolHub', url: url });
    } else {
        navigator.clipboard.writeText(url);
        alert('Lien copié !');
    }
}





function refreshfriendContainer() {
    // On ajoute un timestamp pour éviter que le navigateur ne cache la réponse
    const url = new URL(window.location.href);
    url.searchParams.set('ts', Date.now());

    fetch(url.toString())
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau');
            }
            return response.text();
        })
        .then(html => {
            // On convertit le texte HTML reçu en document DOM manipulable
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // On récupère la nouvelle section de messages et l'actuelle
            const newButtonSection = doc.querySelector("#friend-request-container")
            const currentButtonSection = document.querySelector("#friend-request-container")

            // Si les sections existent
            if (newButtonSection && currentButtonSection) {
                // On ne met à jour que si le contenu a changé (évite les clignotements)
                if (newButtonSection.innerHTML !== currentButtonSection.innerHTML) {
                    currentButtonSection.innerHTML = newButtonSection.innerHTML;
                    
                    // Optionnel : Scroller automatiquement vers le bas pour voir le dernier message
                    // currentButtonSection.scrollTop = currentButtonSection.scrollHeight;
                }
            }
        })
        .catch(error => console.error('Erreur lors de la récupération des bouton:', error));
}

// Exécuter la fonction toutes les 3000 millisecondes (3 secondes)
setInterval(refreshfriendContainer, 3000);