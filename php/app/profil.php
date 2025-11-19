<?php include 'header.php';
require_once '../pdo.php';
$db = new Mypdo();
?>
<section class="container">

    <h1>Profil</h1>
    
    <?php
    if (isset($_SESSION["succes"])) {
        ?>
        <p class="succes-message"><?php echo $_SESSION["succes"]; ?></p>
        <?php
        unset($_SESSION["succes"]);
    }
    ?>

    <img src="../../image/ProfilImage/<?php echo $db->getImageByUserId($_SESSION["user_id"]); ?>" alt="Profil" class="profile-pic">
    <h3><?php echo $_SESSION["username"]; ?></h3>
    <p><?php echo $_SESSION["email"]; ?></p>

    <section class="profil-container">

        <section class="stats">
            <section class="stat-item">
                <h3><?php echo $db->getNbConnectionByUserId($_SESSION["user_id"]);?></h3>
                <p>Connexions</p>
            </section>
            <section class="stat-item">
                <h3><?php echo $db->getNbSharedDocumentsByUserId($_SESSION["user_id"]);?></h3>
                <p>Documents partagés</p>
            </section>
        </section>
        <section class="profil-parametre">
            <a href="profil-modification.php">
                <section class="profil-container-info">
                    <section class="profil-container-image-section" style="background-color: blue;">
                        <i class="fas fa-user"></i>
                    </section>
                    <p>Informations personnelles</p>
                </section>
            </a>

            <a href="dashboard.php">
                <section class="profil-container-info">
                    <section class="profil-container-image-section" style="background-color: green;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </section>
                    <p>Sécutité et confidentialité</p>
                </section>
            </a>

            <!--<a href="dashboard.php">
                <section class="profil-container-info">
                    <section class="profil-container-image-section" style="background-color: purple;">
                        <i class="fa-solid fa-star"></i>
                    </section>
                    <p>Abonnement Premium</p>
                </section>
            </a>-->

            <a href="dashboard.php">
                <section class="profil-container-info">
                    <section class="profil-container-image-section" style="background-color: orange;">
                        <i class="fa-regular fa-bell"></i>
                    </section>
                    <p>Notification</p>
                </section>
            </a>

            <a href="dashboard.php">
                <section class="profil-container-info">
                    <section class="profil-container-image-section" style="background-color: gray;">
                        <i class="fa-solid fa-circle-question"></i>
                    </section>
                    <p>Aide et support</p>
                </section>
            </a>
        </section>
        <button type="button" class="btn btn-primary" onclick="location.href='../logout.php'">Déconnexion</button>
    </section>
</section>

<?php include 'footer.php'; ?>