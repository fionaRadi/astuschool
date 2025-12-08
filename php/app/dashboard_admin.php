<?php
include_once("../app/header.php");
if (!isset($_SESSION["user_id"])) {
    header("Location: index.html");
    exit;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstuSchool</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <?php echo "<h1 id='bienvenue'>Bienvenue, " . $_SESSION["username"] . ".</h1>"; ?>
    <section class="panel">
        <h3><a href="../calendear.php">Emploi du temps</a></h3>
        <h3>Documents récemment consultés</h3>
        <h3>Carte</h3>
    </section>
</body>
<?php include_once("../app/footer.php");?>