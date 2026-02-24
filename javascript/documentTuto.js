console.log("Document tutorial script loaded.");

document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
            startTutorial();
        
    }, 500);

    function startTutorial() {
        const steps = [
            { selector: '.groupe-gauche', message: "🔍 Utilisez ces filtres pour trouver des documents par niveau, matière ou type." },
            { selector: '.groupe-centre', message: "📝 Vous pouvez aussi rechercher des documents par mots-clés ici." },
            { selector: '#boutonMesDocs', message: "📤 C'est ici que vous pouvez gérer vos documents et en ajouter de nouveaux." },
            { selector: '.document', message: "📚 Voici la liste des documents disponibles. Cliquez dessus pour les consulter." }
        ];

        let currentStep = 0;

        function showStep() {
            if (currentStep >= steps.length) {
                window.location.href = 'messages.php';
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