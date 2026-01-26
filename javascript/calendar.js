console.log(events);

const monthYear = document.getElementById("month-year");
const calendarDays = document.getElementById("calendar-days");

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


/* Partie sur les boutons du calendrier --> quelques soucis à régler */
const modal = document.querySelector("#modal");
const modalGroup = document.querySelector("#modalGroup");
const open = document.getElementById("openModal");


/* A repprendre car on peut faire plus condenscé je pense*/ 
addButt.addEventListener("click", (ev) => {
    modal.style.display = "flex";
});

modal.addEventListener("click", (ev) => {
    if (ev.target === modal) {
        modal.style.display = "none";
    }
});

modalGroup.addEventListener("click", (ev) => {
    if (ev.target === modalGroup) {
        modalGroup.style.display = "none";
    }
});

groupButt.addEventListener("click", (ev) => {
    modalGroup.style.display = "flex";
});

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

/* Partie pour la création d'evenement de groupes */

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('user-search-input');
    const resultsContainer = document.getElementById('search-results-container');
    const selectedUsersDiv = document.getElementById('selected-users');
    const hiddenInput = document.getElementById('user-ids-input');

    let selectedUsers = [{ id: currentUserId }];
    updateSelectedUsers();

    let debounceTimeout;

    function updateSelectedUsers() {
        selectedUsersDiv.innerHTML = '';
        hiddenInput.value = selectedUsers.map(u => u.id).join(',');

        selectedUsers.forEach(u => {
            const span = document.createElement('span');
            span.className = 'selected-user';
            span.textContent = u.name;

            if (u.id !== currentUserId) {
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                const icon = document.createElement("i")
                icon.classList.toggle("fa-solid");
                icon.classList.toggle("fa-x");
                removeBtn.appendChild(icon);
                removeBtn.addEventListener('click', () => {
                    selectedUsers = selectedUsers.filter(user => user.id !== u.id);
                    updateSelectedUsers();
                });
                span.appendChild(removeBtn);
            }

            selectedUsersDiv.appendChild(span);
        });
    }


    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimeout);

            debounceTimeout = setTimeout(() => {
                const query = this.value.trim();

                if (query.length === 0) {
                    resultsContainer.innerHTML = '';
                    resultsContainer.style.display = 'none';
                    return;
                }

                fetch(`search_users_backend.php?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(users => {
                        resultsContainer.innerHTML = '';

                        if (users.length === 0) {
                            resultsContainer.style.display = 'block';
                            resultsContainer.innerHTML = '<p>Aucun utilisateur trouvé.</p>';
                            return;
                        }

                        resultsContainer.style.display = 'block';

                        users.forEach(user => {
                            if (selectedUsers.includes(user.user_id)) return;

                            const div = document.createElement('div');
                            div.className = 'search-result';
                            div.textContent = user.username;

                            div.addEventListener('click', () => {
                                if (selectedUsers.some(u => u.id === user.user_id)) return;
                                selectedUsers.push({ id: user.user_id, name: user.username });
                                updateSelectedUsers();
                                resultsContainer.innerHTML = '';
                                searchInput.value = '';
                            });
                            resultsContainer.appendChild(div);
                        });
                    })
                    .catch(err => console.error('Erreur recherche utilisateurs :', err));
            }, 300); 
        });
    }

    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !resultsContainer.contains(e.target)) {
            resultsContainer.style.display = 'none';
        }
    });
});



/* Partie pour creer un groupe de discussion */





