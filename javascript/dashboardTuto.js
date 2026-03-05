console.log("Dashboard tutorial script loaded.");

document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
        if (confirm("Bienvenue sur votre tableau de bord ! Souhaitez-vous une visite guidée ?")) {
        startTutorial();
}
        
    }, 500);

    function startTutorial() {
        const steps = [
            { selector: '.EDT-Accueil', message: "📅 Voici votre emploi du temps du jour." },
            { selector: '.Docs-Accueil', message: "📚 Retrouvez ici vos documents récemment consultés." },
            { selector: '.Carte-Accueil', message: "🗺️ Localisez les bibliothèques universitaires sur cette carte." }
        ];

        let currentStep = 0;

        function showStep() {
            if (currentStep >= steps.length) {
                window.location.href = 'calendar.php?page=calendar';
                return;
            }

            const step = steps[currentStep];
            const element = document.querySelector(step.selector);

            if (element) {
                element.scrollIntoView({ behavior: "smooth", block: "center" });

                // Création du fond grisé
                const overlay = document.createElement('div');
                overlay.className = 'tutorial-overlay';
                document.body.appendChild(overlay);

                // Mise en avant de l'élément
                const originalBorder = element.style.border;
                const originalPosition = element.style.position;
                const originalZIndex = element.style.zIndex;
                const originalPointerEvents = element.style.pointerEvents;
                const originalBackgroundColor = element.style.backgroundColor;

                if (window.getComputedStyle(element).position === 'static') {
                    element.style.position = 'relative';
                }
                element.style.zIndex = '10000';
                element.style.pointerEvents = 'none';
                element.style.border = "3px solid #6a11cb";
                element.style.backgroundColor = "white";

                const bubble = document.createElement('div');
                bubble.className = 'tutorial-bubble';
                bubble.innerHTML = `
                    <img src="/astuschool/image/tuto/bonhommeAS.png" alt="Guide">
                    <div>
                        <p>${step.message}</p>
                        <p style="font-size: 10px; color: #888; margin-top: 5px;">(Cliquez n'importe où pour continuer)</p>
                    </div>
                `;
                document.body.appendChild(bubble);

                const rect = element.getBoundingClientRect();
                bubble.style.top = (rect.bottom + window.scrollY + 10) + 'px';
                bubble.style.left = (rect.left + window.scrollX) + 'px';

                overlay.addEventListener('click', () => {
                    overlay.remove();
                    bubble.remove();
                    element.style.border = originalBorder;
                    element.style.position = originalPosition;
                    element.style.zIndex = originalZIndex;
                    element.style.pointerEvents = originalPointerEvents;
                    element.style.backgroundColor = originalBackgroundColor;
                    currentStep++;
                    showStep();
                });
            } else {
                currentStep++;
                showStep();
            }
        }

        showStep();
    }
});

const style = document.createElement('style');
style.innerHTML = `
.tutorial-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    cursor: pointer;
}
.tutorial-bubble {
    position: absolute;
    z-index: 10001;
    background: white;
    border: 2px solid #6a11cb;
    border-radius: 10px;
    padding: 15px;
    display: flex;
    align-items: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    max-width: 400px;
}
.tutorial-bubble img {
    width: 150px;
    height: auto;
    margin-right: 15px;
}
.tutorial-bubble p {
    margin: 0;
    font-size: 14px;
    color: #333;
}
`;
document.head.appendChild(style);
