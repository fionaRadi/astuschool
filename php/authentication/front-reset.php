<?php
include_once 'header.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style/style.css">
    <title>Réinitialisation du mot de passe</title>
</head>
<body>
    <main>
        <section class="autentication-container">
            <h1>Réinitialisation du mot de passe</h1>
            <?php
                include_once '../succes-error-message.php';
                if (isset($_GET["token"])){
                    $_SESSION["token"] = $_GET["token"];
                }
            ?>
            <form id="resetForm" action="back-reset.php" method="POST">
                <input type="password" name="password" placeholder="Mot de passe *" required>
                <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe *" required>
                <button class="btn btn-primary" type="submit">Reinitialiser mot de passe</button>
            </form>
        </section>
    </main>
</body>
</html>