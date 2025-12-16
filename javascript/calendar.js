const monthYear = document.getElementById("month-year");
const calendarDays = document.getElementById("calendar-days");

/* test pour les evenement du jour par default car pas de clic  */
today = new Date().getFullYear() + '-' + new Date().getMonth() + '-' + new Date().getDate()
console.log(today);
showEventsForDate(today);

let date = new Date();

function calendar() {
    const year = date.getFullYear();
    const month = date.getMonth();

    const firstDay = new Date(year, month, 1).getDay();
    const lastDate = new Date(year, month + 1, 0).getDate();
    const prevLastDate = new Date(year, month, 0).getDate();

    monthYear.textContent = date.toLocaleDateString("fr-FR", {month: "long", year: "numeric"});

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

            const day = d.textContent;
            const fullDate = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            showEventsForDate(fullDate);
        });
    });
}

const prevBtn = document.getElementById("prev-month");
const nextBtn = document.getElementById("next-month");
const addButt = document.getElementsByClassName("add-panel")[0]
const groupButt = document.getElementsByClassName("group-button")[0]

prevBtn.addEventListener("click", (ev) => {
    date.setMonth(date.getMonth() - 1);
    calendar();
});

nextBtn.addEventListener("click", (ev) => {
    date.setMonth(date.getMonth() + 1);
    calendar();
});

calendar();

const modal = document.getElementById("modal");
const open = document.getElementById("openModal");

addButt.addEventListener("click", (ev) => {
    modal.style.display = "flex";
});

modal.addEventListener("click", (ev) => {
    if (ev.target === modal) {
        modal.style.display = "none";
    }
});

groupButt.addEventListener("click", (ev) => {
    console.log("ça marche")
});

/* partie sur l'ajout d'evenements (en cours)*/

function showEventsForDate(dateStr) {
  const container = document.getElementById("events-container");
  container.innerHTML = "";

  const dayEvents = events.filter(e => e.date === dateStr);

  if (dayEvents.length === 0) {
    container.innerHTML = "<p>Aucun événement</p>";
    return;
  }

  dayEvents.forEach(e => {
    const div = document.createElement("div");
    div.className = "event-item";

    const heureDebut = e.heure_debut.split(':').slice(0,2).join(':');
    const heureFin = e.heure_fin.split(':').slice(0,2).join(':');

    div.innerHTML = `<strong>${e.titre}</strong><br>${heureDebut} - ${heureFin}` + `<i class="fa-solid fa-minus"></i>`;
    container.appendChild(div);

    const icon = document.querySelectorAll("i")
    for (i of icon ){
        i.addEventListener("click", (ev)=> {
            console.log("caca")
        })
    }
  });
}




