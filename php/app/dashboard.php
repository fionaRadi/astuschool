<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Fonction pour forcer l’UTF-8 (corrige les caractères mal encodés)
 */
function cleanUtf8($string) {
    return mb_convert_encoding($string, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252');
}

$markers = [];

include_once 'header.php';
include_once '../pdo.php';

$db = new Mypdo();


$bibliotheques = $db->getCoordonnees();

if (is_array($bibliotheques)) {
    foreach ($bibliotheques as $bibli) {
        if (isset($bibli['latitude'], $bibli['longitude'])) {
            $markers[] = [
                'lat'  => (float)$bibli['latitude'],
                'lng'  => (float)$bibli['longitude'],
                'name' => cleanUtf8($bibli['name'] ?? ''),
                'id'   => $bibli['id'] ?? null // on garde l'id pour la réservation
            ];
        }
    }
}
?>

<section class="panel">
    <section class="EDT-Accueil">
        <h2>Emploi du temps</h2>
        <section class="lienEDT">
            <?php
            $events = $db->getTodaysEvents($_SESSION["user_id"]);

            if (empty($events)) {
                echo "<p>Il n'y a pas d'événement prévu aujourd'hui.</p>";
            } else {
                foreach ($events as $e) {
                    echo "
                        <section class='dash-event'>
                            <h3>{$e['titre']}</h3>
                            <p>{$e['heure_debut']}</p>
                            <p>{$e['heure_fin']}</p>
                        </section>
                    ";
                }
            }
            ?>
        </section>
    </section>

    <section class="Docs-Accueil">
        <section class="lienDocs">
            <h2>Documents récemment consultés</h2>
            <?php
            $documents = $db->recentDocument($_SESSION['user_id']);
            include 'presentationDocuments.php';
            ?>
        </section>
    </section>
 
    <section class="Carte-Accueil">
        <h2>Carte</h2>

        <!-- Leaflet -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        <!-- Conteneur carte -->
        <section id="map" style="height:400px; width:100%;"></section>

        <!-- Fenêtre modale réservation -->
        <div id="reservationModal" style="
            display:none;
            position:fixed;
            top:50%;
            left:50%;
            transform:translate(-50%,-50%);
            background:white;
            padding:20px;
            border:2px solid #444;
            z-index:1000;
        ">
            <h3 id="modalBibli">Réserver une salle</h3>
            <form id="reservationForm">
                <input type="hidden" name="bibli_id" id="bibli_id">
                <label>Salle :</label>
                <input type="text" name="salle" required><br><br>
                <label>Date :</label>
                <input type="date" name="date" required><br><br>
                <label>Heure :</label>
                <input type="time" name="heure" required><br><br>
                <button type="submit">Envoyer la réservation</button>
                <button type="button" id="closeModal">Annuler</button>
            </form>
        </div>

        <script>
            const markers = <?= json_encode($markers, JSON_UNESCAPED_UNICODE) ?>;
            const map = L.map('map').setView([45.7640, 4.8357], 13);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);





            // Références modal
            const modal = document.getElementById('reservationModal');
            const modalTitle = document.getElementById('modalBibli');
            const bibliIdInput = document.getElementById('bibli_id');
            const closeModal = document.getElementById('closeModal');
            const form = document.getElementById('reservationForm');

            closeModal.addEventListener('click', () => modal.style.display = 'none');

            markers.forEach(m => {
                L.marker([m.lat, m.lng])
                    .addTo(map)
                    .bindPopup(`<b>${m.name}</b><br><button onclick="openReservation(${m.id}, '${m.name.replace("'", "\\'")}')">Réserver une salle</button>`);
            });

            function openReservation(id, name) {
                modal.style.display = 'block';
                modalTitle.textContent = "Réserver une salle à " + name;
                bibliIdInput.value = id;
            }

            // Envoi réservation
            form.addEventListener('submit', function(e){
                e.preventDefault();
                const data = new FormData(form);

                fetch('/php/api/reserveRoom.php', {
                    method: 'POST',
                    body: data
                })
                .then(resp => resp.json())
                .then(res => {
                    alert(res.message);
                    if(res.success) modal.style.display = 'none';
                })
                .catch(err => {
                    console.error(err);
                    alert("Erreur lors de la réservation");
                });
            });

        </script>

    </section>

</section>

</main>
</body>
</html>

<?php include 'footer.php'; ?>
