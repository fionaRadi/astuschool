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
        calendarDays.innerHTML += `<div class="day">${i}</div>`;
    }

    const days = document.querySelectorAll(".day");
    days.forEach(d => {
        d.addEventListener("click", () => {
            document.querySelectorAll(".active").forEach(a => a.classList.remove("active"));
            d.classList.add("active");
        });
    });
}

document.getElementById("prev-month").onclick = () => {
    date.setMonth(date.getMonth() - 1);
    renderCalendar();
};
document.getElementById("next-month").onclick = () => {
    date.setMonth(date.getMonth() + 1);
    renderCalendar();
};

renderCalendar();
