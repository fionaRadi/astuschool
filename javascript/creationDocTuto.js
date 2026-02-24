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
            { selector: 'select', message: "Catégorisation : Indiquez la matière, le niveau et le type." },
            { selector: 'textarea', message: "Description : Ajoutez une courte description ou le contenu du cours." },
            { selector: 'input[type="file"]', message: "Fichier : Sélectionnez le fichier à uploader (PDF, JPG...)." },
            { selector: 'button[type="submit"]', message: "Validation : Cliquez ici pour publier le document." }
        ];

        let currentStep = 0;

        function showStep() {
            if (currentStep >= steps.length) {
                window.location.href = 'dashboard.php';
                return;
            }

            const step = steps[currentStep];
            const element = document.querySelector(step.selector);

            if (element) {
                element.scrollIntoView({ behavior: "smooth", block: "center" });
                const originalBorder = element.style.border;
                element.style.border = "3px solid #6a11cb"; 

                const bubble = document.createElement('div');
                bubble.className = 'tutorial-bubble';
                bubble.innerHTML = `
                    <img src="/astuschool/image/tuto/bonhommeAS.png" alt="Guide">
                    <p>${step.message}</p>
                `;
                document.body.appendChild(bubble);

                const rect = element.getBoundingClientRect();
                bubble.style.top = (rect.bottom + window.scrollY + 10) + 'px';
                bubble.style.left = (rect.left + window.scrollX) + 'px';

                bubble.style.cursor = "pointer";
                bubble.addEventListener("click", () => {
                    bubble.remove();
                    element.style.border = "";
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
.tutorial-bubble {
    position: absolute;
    z-index: 10000;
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