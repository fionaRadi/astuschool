console.log("Creation Document tutorial script loaded.");

document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => { 
        startTutorial();
    }, 500);

    function startTutorial() {
        // Note : Les sélecteurs sont génériques (input[type="text"], select, etc.)
        // Assurez-vous qu'ils correspondent bien à votre formulaire HTML dans newDocument.php
        const steps = [
            { selector: 'form', message: "📝 Remplissez ce formulaire pour partager vos connaissances." },
            { selector: 'input[type="text"]', message: "Titre : Choisissez un titre explicite pour votre document." },
            { selector: 'textarea', message: "Description : Ajoutez une courte description ou le contenu du cours." },
            { selector: 'input[type="file"]', message: "Fichier : Sélectionnez le fichier à uploader (PDF, JPG...)." },
            { selector: 'select', message: "Catégorisation : Indiquez la matière, le niveau et le type." },
            { selector: 'button[type="submit"]', message: "Validation : Cliquez ici pour publier le document." }
        ];

        let currentStep = 0;

        function showStep() {
            if (currentStep >= steps.length) {
                window.location.href = 'messages.php?page=messages';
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

                // Mise en avant de l'élément et désactivation des clics dessus
                const originalBorder = element.style.border;
                const originalPosition = element.style.position;
                const originalZIndex = element.style.zIndex;
                const originalPointerEvents = element.style.pointerEvents;
                const originalBackgroundColor = element.style.backgroundColor;

                if (window.getComputedStyle(element).position === 'static') {
                    element.style.position = 'relative';
                }
                element.style.zIndex = '10000';
                element.style.pointerEvents = 'none'; // Rend l'élément "transparent" aux clics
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

                // Clic sur l'overlay (qui capture aussi les clics sur l'élément grâce à pointer-events: none)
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
                // Si l'élément n'est pas trouvé, on passe à l'étape suivante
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