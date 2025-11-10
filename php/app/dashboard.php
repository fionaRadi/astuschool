<?php include 'header.php'; ?>

<section class="panel">
        <section class="EDT-Accueil">
            <h2>Emploi du temps</h2>
            <div class="lienEDT">
                <p> a intégré </p>
            </div>
        </section>

        <section class="Docs-Accueil">
            <h2>Documents recemment consultés</h2>
            <div class="lienDocs">
                <p> a intégré </p>
            </div>
        </section>

        <section class="Carte-Accueil">
            <h2>Cartes</h2>
            <div id="map">
                <script>
                    function initMap() {
                        var location = { lat: 48.8566, lng: 2.3522 };

                        var map = new google.maps.Map(document.getElementById("map"), {
                            zoom: 12,
                            center: location,
                        });

                        new google.maps.Marker({
                            position: location,
                            map: map,
                            title: "Paris",
                        });
                    }
                </script>
                
                <script async defer
                    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA5mxJVm3ma5PAx63CQKVu4R1KOVMu8pIw&callback=initMap">
                </script>
            </div>
        </section>
</section>
</main>
</body>
</html>
<?php include 'footer.php'; ?>
