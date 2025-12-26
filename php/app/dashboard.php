<?php include_once 'header.php'; 
include_once '../pdo.php';


$db = new Mypdo() ;
$bddLink = $db->getBddLink();
$bibliotheques = $db->getCoordonnees($bddLink);

foreach($bibliotheques as $bibli){
    $markers[] = ["lat" => $bibli["latitude"], "lng" => $bibli["longitude"], "name" => $bibli["nom"]];
}

?>


<section class="panel">
        <section class="EDT-Accueil">
            <h2>Emploi du temps</h2>
            <section class="lienEDT">
                <p> a intégré </p>
            </section>
        </section>
        

        <section class="Docs-Accueil">
            <section class="lienDocs">
                <?php 
                $db = new Mypdo();
                $Documents = $db->recentDocument($_SESSION['user_id']);
                echo '<h2>Documents récemment consultés</h2>';
                include 'presentationDocuments.php';?>
            </section>
        </section>

        <?php /*<section class="Carte-Accueil">
            <h2>Cartes</h2>

            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
            <section id="map"></section>
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

            <script>

                const map = L.map('map').setView([45.7640, 4.8357], 13);

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                const markers = <?php echo json_encode($markers); ?>;

                markers.forEach(m => {
                    L.marker([m.lat, m.lng]).addTo(map).bindPopup(m.name);
                });
                

            </script>
        </section>*/ ?>
</section>
</main>
</body>
</html>
<?php include 'footer.php'; 
