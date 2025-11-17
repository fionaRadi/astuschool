<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style/style.css">
    <title>Créer un compte</title>
</head>
<body>
    <main>
        <section class="autentication-container">
            <h1>Créer un compte</h1>
            <?php
                if(isset($_SESSION["error"])){
                    ?>
                    <p class="error-message" ><?php echo $_SESSION["error"]; ?></p>
                    <?php
                    unset($_SESSION["error"]);
                }
                if(isset($_SESSION["account_type"])){
                    var_dump($_SESSION["account_type"]);
                }
            ?>
            <form id="registerForm" action="register-back.php" method="POST">
                <input type="email" name="email" placeholder="Email *" <?php if(!empty($_SESSION["email"])){echo "value=".$_SESSION["email"];}?> required>
                <input type="text" name="username" placeholder="Identifiant *" <?php if(!empty($_SESSION["username"])){echo "value=".$_SESSION["username"];} ?> required>
                <input type="password" name="password" placeholder="Mot de passe *" required>
                <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe *" required>

                <section class="radio-register">
                    <label><input type="radio" name="account_type" value="eleve" <?php if(isset($_SESSION["account_type"]) && ($_SESSION["account_type"]=="eleve")){echo "checked";}?> required> Élève</label>
                    <label><input type="radio" name="account_type" value="professeur" <?php if(isset($_SESSION["account_type"]) && ($_SESSION["account_type"]=="professeur")){echo "checked";}?> required> Professeur</label>
                </section>
                <button class="btn btn-primary" type="submit">Créer un compte</button>
                <button class="btn btn-secondary" onclick="location.href='login.php'">Se connecter</button>
            </form>
            </section>
    </main>
</body>
</html>
<?php
unset($_SESSION["email"]);
unset($_SESSION["username"]);
unset($_SESSION["account_type"]);
?>