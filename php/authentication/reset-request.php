<?php
session_start();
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
                if(isset($_SESSION["error"])){
                    ?>
                    <p class="error-message" ><?php echo $_SESSION["error"]; ?></p>
                    <?php
                    unset($_SESSION["error"]);
                }
            ?>
            <form id="resetForm" action="reset-request-back.php" method="POST">
                <input type="email" name="email" placeholder="Email *" required>
                <button class="btn btn-primary" type="submit">recevoir le mail</button>
                <button class="btn btn-secondary" onclick="location.href='login.php'">Se connecter</button>
            </form>
        </section>
    </main>
</body>
</html>