<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Fonction pour forcer l’UTF-8 (pour le bug sur les PC de l'IUT)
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
                'adr' => cleanUtf8($bibli['address'] ?? ''),
                'id'   => $bibli['id'] ?? null // on garde l'id pour la réservation
            ];
        }
    }
}
?>
<?php
$user = $db->getUserById($_SESSION['user_id']);
if(isset($user) && $user['new_account'] == 1){
    $_SESSION['new_account'] = true;
    echo '<script src="../../javascript/dashboardTuto.js?v=' . time() . '" defer></script>';
    //$db -> setNotNewAccount($_SESSION['user_id']);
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


        <script>
            const markers = <?= json_encode($markers, JSON_UNESCAPED_UNICODE) ?>;
            const map = L.map('map').setView([45.7640, 4.8357], 13);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);



       
            const modalTitle = document.getElementById('modalBibli');
            const bibliIdInput = document.getElementById('bibli_id');
           
            const form = document.getElementById('reservationForm');

     

            markers.forEach(m => {
                L.marker([m.lat, m.lng])
                    .addTo(map)
                    .bindPopup(`<b>${m.name}</b></br><br>Adresse : ${m.adr}</br>`);
            });

            

            

        </script>

    </section>

</section>

</main>
</body>
</html>

<?php include 'footer.php'; ?>
