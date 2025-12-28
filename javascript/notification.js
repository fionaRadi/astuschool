document.addEventListener("DOMContentLoaded", ()=> {
console.log("notifPanel");
const bell = document.querySelector("#notif");
const notifPanel = document.querySelector(".notifpanel");

bell.addEventListener("click",()=>{
    if (notifPanel) {

        if (notifPanel.style.display === "flex") {

            console.log("Display avant :", notifPanel.style.display);
            notifPanel.style.display = "none";
            console.log("Display après :", notifPanel.style.display);

        } else {

            console.log("Display avant :", notifPanel.style.display);
            notifPanel.style.display = "flex";
            console.log("Display après :", notifPanel.style.display);

        }
    }
});
})
