<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style/style.css">
    <title>Connexion</title>
</head>
<body>
    <main>
        <section class="autentication-container">
            <h1>Connexion</h1>
            <form id="loginForm" action="login-back.php" method="POST">
                <?php
                if(isset($_SESSION["error"])){
                    ?>
                    <p class="error-message" ><?php echo $_SESSION["error"]; ?></p>
                    <?php
                    unset($_SESSION["error"]);
                }
                ?>
                <?php
                if(isset($_SESSION["succes"])){
                    ?>
                    <p class="succes-message" ><?php echo $_SESSION["succes"]; ?></p>
                    <?php
                    unset($_SESSION["succes"]);
                }
                ?>
                <input type="email" name="email" placeholder="Email *" required>
                <input type="password" name="password" placeholder="Mot de passe *" required>
                <section style="text-align: left; font-size: 13px; margin: 8px 0;">
                    <a href="reset-request.php">Mot de passe oublié</a>
                </section>
                <button class="btn btn-primary" type="submit">Se connecter</button>
                <p>OU</p>
                <button type="button" class="btn btn-secondary" onclick="location.href='register.php'">Créer un compte</button>
            </form>
        </section>
    </main>
</body>
</html>
