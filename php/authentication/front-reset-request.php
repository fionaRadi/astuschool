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
            <h1>Demande de réinitialisation du mot de passe</h1>
            <?php
                include_once '../succes-error-message.php';
            ?>
            <form id="resetForm" action="back-reset-request.php" method="POST">
                <input type="email" name="email" placeholder="Email *" required>
                <button class="btn btn-primary" type="submit">recevoir le mail</button>
                <button class="btn btn-secondary" onclick="location.href='front-login.php'">Se connecter</button>
            </form>
        </section>
    </main>
</body>
</html>