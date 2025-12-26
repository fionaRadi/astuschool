

function refreshMessages() {
    // On utilise l'URL actuelle qui contient déjà le paramètre ?destination=ID
    fetch(window.location.href)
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
            const newMsgSection = doc.querySelector('.msg');
            const currentMsgSection = document.querySelector('.msg');

            // Si les sections existent
            if (newMsgSection && currentMsgSection) {
                // On ne met à jour que si le contenu a changé (évite les clignotements)
                if (newMsgSection.innerHTML !== currentMsgSection.innerHTML) {
                    currentMsgSection.innerHTML = newMsgSection.innerHTML;
                    
                    // Optionnel : Scroller automatiquement vers le bas pour voir le dernier message
                    // currentMsgSection.scrollTop = currentMsgSection.scrollHeight;
                }
            }
        })
        .catch(error => console.error('Erreur lors de la récupération des messages:', error));
}

// Exécuter la fonction toutes les 3000 millisecondes (3 secondes)
setInterval(refreshMessages, 3000);
