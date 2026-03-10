document.addEventListener('DOMContentLoaded', functon() {
    const wsUrl = 'ws://134.209.24.31:8080';
    const msgContainer = document.querySelector('.msg');
    
    const urlParams = new URLSearchParams(window.location.search);
    const destinationId = urlParams.get('destination');
    if (!destinationId) return;
    let conn;
    function initWebSocket() {
        conn = new WebSocket(wsUrl);

        conn.onopen = function(e) {
            console.log("Connexion WebSocket établie !");
        };

        conn.onmessage = function(e) {
            try {
                const data = JSON.parse(e.data);
                console.log(data);
                console.log(data.type === 'chat'  && (data.author_id == destinationId || data.dest_id == destinationId));
                // Vérification du type et de si le message concerne cette conversation
                if (data.type === 'chat'  && (data.author_id == destinationId || data.dest_id == destinationId)) {
                    
                    const p = document.createElement('p');
                    
                    // Si l'auteur est le destinataire de la page (l'ami), c'est msg_1 (gauche)
                    p.className = (data.author_id == myId) ? 'msg_2' : 'msg_1';
                    p.textContent = data.message;
                    
                    if (msgContainer) {
                        msgContainer.appendChild(p);
                        msgContainer.appendChild(document.createElement('br'));
                        msgContainer.scrollTop = msgContainer.scrollHeight;
                    }
                }
            } catch (error) {
                console.error("Erreur parsing message WebSocket:", error);
            }
        };

        conn.onerror = function(e) {
            console.error("Erreur WebSocket:", e);
        };
        
        // Rendre la connexion accessible globalement pour l'envoi de messages
        window.chatConnection = conn;
    }

    initWebSocket();

    // GESTION DE L'ENVOI DU MESSAGE
    const form = document.querySelector('.saisie');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Empêche le rechargement de la page
            
            const input = this.querySelector('input[name="content"]');
            if (!input) return;
            const message = input.value;
            
            if (!message.trim()) return;

            // 1
            // Envoyer au WebSocket (pour le temps réel)
            if (conn && conn.readyState === WebSocket.OPEN) {
                const data = {
                    type: 'chat',
                    author_id: myId, // Variable définie dans message_details.php
                    dest_id: destinationId,
                    message: message
                };
                conn.send(JSON.stringify(data));
            } else {
                console.error("WebSocket non connecté, message non envoyé en temps réel");
            }

            // 2
            // Sauvegarder en Base de Données via AJAX
            const formData = new FormData();
            formData.append('content', message);
            formData.append('ajax', '1'); // Dit au PHP que c'est de l'AJAX

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(res => console.log("Réponse serveur:", res)); // Affiche les erreurs PHP éventuelles

            input.value = ''; // Vider le champ
        });
    }
});
