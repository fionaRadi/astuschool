console.log(events);

const monthYear = document.getElementById("month-year");
const calendarDays = document.getElementById("calendar-days");

/* test pour les evenement du jour par default car pas de clic  */
const today = `${new Date().getFullYear()}-${String(new Date().getMonth() + 1).padStart(2,'0')}-${String(new Date().getDate()).padStart(2,'0')}`;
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
        let isToday = (i === new Date().getDate() && month === new Date().getMonth() && year === new Date().getFullYear());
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
const modal2 = document.getElementById("modal2");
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
    modal2.style.display = "flex";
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

        const heureDebut = e.heure_debut.slice(0,5);
        const heureFin = e.heure_fin.slice(0,5);

        div.innerHTML = `
            <strong>${e.titre}</strong><br>
            ${heureDebut} - ${heureFin}
        `;

        container.appendChild(div);
    });
}

/* Partie pour creer un groupe de discussion */


/* const groupsContainer = document.getElementById("groups-container");

groupButt.addEventListener("click", () => {

    const activeDay = document.querySelector(".day.active");
    if (!activeDay) return alert("Sélectionnez un jour d'abord");

    const day = activeDay.textContent;
    const month = date.getMonth() + 1;
    const year = date.getFullYear();
    const fullDate = `${year}-${String(month).padStart(2,'0')}-${String(day).padStart(2,'0')}`;

    const dayEvents = events.filter(e => e.date === fullDate);
    if (dayEvents.length === 0) return alert("Aucun événement pour ce jour");

    const groupDiv = document.createElement("div");
    groupDiv.className = "group";

    groupDiv.innerHTML = `
        <h3>Groupe pour le ${fullDate}</h3>
        <ul>
            ${dayEvents.map(e => `<li>${e.titre} (${e.heure_debut.slice(0,5)} - ${e.heure_fin.slice(0,5)})</li>`).join("")}
        </ul>
    `;

    groupsContainer.appendChild(groupDiv);

    console.log("Groupe créé :", dayEvents);
}); */



