<?php include 'header.php'; 
require_once '../pdo.php';
$db = new Mypdo();
?>
<section class="container">   

    <h1>Profil</h1>
    <img  src="../../image/<?php echo $db-> getImageByUserId($_SESSION["user_id"]);?>" alt="Profil" class="profile-pic">
    <h3><?php echo $_SESSION["username"]; ?></h3>
    <p><?php echo $_SESSION["email"]; ?></p>

    <section class="profil-container">   

        <section class="stats">
            <section class="stat-item">
                <h3>127</h3>
                <p>Connexions</p>
            </section>
            <section class="stat-item">
                <h3>15</h3>
                <p>Documents partagés</p>
            </section>
        </section>

        <section class="profil-container-info">
            <section class="profil-container-image-section">
                <i class="fas fa-user"></i>
            </section>
                <p>Informations personnelles</p>
        </section>

        <button type="button" class="btn btn-primary" onclick="location.href='../logout.php'">Déconnexion</button>
    </section>
</section>

<?php include 'footer.php'; ?>