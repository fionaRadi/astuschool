<?php include_once 'header.php'; 
include_once '../pdo.php';


$db = new Mypdo() ;
$bibliotheques = $db->getCoordonnees();

$markers = [];
foreach($bibliotheques as $bibli){
    $markers[] = ["lat" => $bibli["latitude"], "lng" => $bibli["longitude"], "name" => $bibli["name"]];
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
                $events = $db -> getTodaysEvents($_SESSION["user_id"]);
                if(empty($events)){
                    echo "<p>Il n'y a pas d'évenement prévu aujourd'hui.</p>";
                }else{
                foreach($events as $e){
                    echo "<section class = 'dash-event'><h3>".$e["titre"]."</h3><p>".$e["heure_debut"]."</p><p>".$e["heure_fin"]."</p></section>";
                }}?>
            </section>
        </section>
        

        <section class="Docs-Accueil">
            <section class="lienDocs">
                <?php 
                
                $documents = $db->recentDocument($_SESSION['user_id']);
                echo '<h2>Documents récemment consultés</h2>';
                include 'presentationDocuments.php';?>
            </section>
        </section>

        <section class="Carte-Accueil">
            <h2>Carte</h2>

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
        </section>
</section>
<?php include 'footer.php'; ?>
