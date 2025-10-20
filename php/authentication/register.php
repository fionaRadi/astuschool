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
        <section class="container">
            <h1>Créer un compte</h1>
            <?php
                if(isset($_SESSION["error"])){
                    ?>
                    <p class="error-message" ><?php echo $_SESSION["error"]; ?></p>
                    <?php
                    unset($_SESSION["error"]);
                }
            ?>
            <form id="registerForm" action="register-back.php" method="POST">
                <input type="email" name="email" placeholder="Email *" required>
                <input type="text" name="username" placeholder="Identifiant *" required>
                <input type="password" name="password" placeholder="Mot de passe *" required>
                <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe *" required>

                <select name="etablissement" required>
                    <option value="">Établissement *</option>
                    <option value="Lycee">Lycée</option>
                    <option value="College">Collège</option>
                    <option value="Universite">Université</option>
                </select>
                <section class="radio-register">
                    <label><input type="radio" name="account_type" value="eleve" required> Élève</label>
                    <label><input type="radio" name="account_type" value="professeur" required> Professeur</label>
                </section>
                <button class="btn btn-primary" type="submit">Créer un compte</button>
                <button class="btn btn-secondary" onclick="location.href='login.php'">Se connecter</button>
            </form>
            </section>
    </main>
</body>
</html>
