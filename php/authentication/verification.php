<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style/style.css">
    <title>validation</title>
</head>

<body>
    <main>

        <section class="autentication-container">
            <h1>validation</h1>
            <?php
            if (isset($_SESSION["succes"])) {
                ?>
                <p class="succes-message"><?php echo $_SESSION["succes"]; ?></p>
                <?php
                unset($_SESSION["succes"]);
            }
            ?>
            <form action="verification-back.php" method="POST">
                <input type="text" name="code" placeholder="Code de verification *" required>
                <button class="btn btn-primary" type="submit">Valider</button>
            </form>
        </section>
    </main>
</body>

</html>