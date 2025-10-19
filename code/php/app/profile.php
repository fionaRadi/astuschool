<?php $_SESSION["current_page"] = "dashboard";
include 'header.php'; ?>

<h1>Bienvenue, <?= $_SESSION["username"]; ?> !</h1>
<a href="../logout.php">Déconnexion</a>

<?php include 'footer.php'; ?>