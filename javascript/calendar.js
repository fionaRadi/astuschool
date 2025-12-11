const monthYear = document.getElementById("month-year");
const calendarDays = document.getElementById("calendar-days");

let date = new Date();

function renderCalendar() {
    const year = date.getFullYear();
    const month = date.getMonth();

    const firstDay = new Date(year, month, 1).getDay();
    const lastDate = new Date(year, month + 1, 0).getDate();
    const prevLastDate = new Date(year, month, 0).getDate();

    monthYear.textContent = date.toLocaleDateString("fr-FR", {
        month: "long",
        year: "numeric",
    });

    calendarDays.innerHTML = "";

    let start = firstDay === 0 ? 6 : firstDay - 1;

    for (let i = start; i > 0; i--) {
        calendarDays.innerHTML += `<div class="inactive">${prevLastDate - i + 1}</div>`;
    }

    for (let i = 1; i <= lastDate; i++) {
        let isToday = (i === new Date().getDate() &&month === new Date().getMonth() && year === new Date().getFullYear());
        calendarDays.innerHTML += `<div class="day ${isToday ? "active" : ""}">${i}</div>`;
    }


    

    const days = document.querySelectorAll(".day");
    
    days.forEach(d => {
        d.addEventListener("click", () => {
            document.querySelectorAll(".active").forEach(a => a.classList.remove("active"));
            d.classList.add("active");
        });
    });
}

const prevBtn = document.getElementById("prev-month");
const nextBtn = document.getElementById("next-month");

prevBtn.addEventListener("click", (ev) => {
    date.setMonth(date.getMonth() - 1);
    renderCalendar();
});

nextBtn.addEventListener("click", (ev) => {
    date.setMonth(date.getMonth() + 1);
    renderCalendar();
});

renderCalendar();



function ajouterCours() {
    
}


const ajoutBtn = document.getElementById("next-month");

ajoutBtn.addEventListener("click", ajouterCours);




