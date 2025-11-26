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
            <h1>Réinitialisation du mot de passe</h1>
            <?php
                if(isset($_SESSION["error"])){
                    ?>
                    <p class="error-message" ><?php echo $_SESSION["error"]; ?></p>
                    <?php
                    unset($_SESSION["error"]);
                }
                if (isset($_GET["token"])){
                    $token = $_GET["token"];
                }
                else
            ?>
            <form id="resetForm" action="reset-back.php" method="POST">
            <!--<input type="email" name="email" placeholder="Email *" <?php //if(!empty($_SESSION["email"])){echo "value=".$_SESSION["email"];}?>  required>-->
                <input type="password" name="password" placeholder="Mot de passe *" required>
                <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe *" required>
                <button class="btn btn-primary" type="submit">Reinitialiser mot de passe</button>
                <button class="btn btn-secondary" onclick="location.href='login.php'">Se connecter</button>
            </form>
        </section>
    </main>
</body>
</html>
<?php
unset($_SESSION["email"]);
?>