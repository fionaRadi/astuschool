document.addEventListener("DOMContentLoaded", function() {

    const body = document.querySelector("body");
    const grpG = document.getElementById("activeFiltre");
    const form = document.querySelector("#form_docs");

    console.log("grpG :", grpG);
    console.log("form :", form);

    if (grpG) {
        grpG.addEventListener("click", displayFiltre);
    } else {
        console.log("ERREUR : Élément activeFiltre non trouvé");
    }

    function displayFiltre() {

        if (form) {

            if (form.style.display === "flex") {

                console.log("Display avant :", form.style.display);
                form.style.display = "none";
                console.log("Display après :", form.style.display);

            } else {

                console.log("Display avant :", form.style.display);
                form.style.display = "flex";
                console.log("Display après :", form.style.display);

            }
        }
    }

});
