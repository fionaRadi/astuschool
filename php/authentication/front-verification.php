<?php
include_once 'header.php';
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
        <?php
        if (isset($_GET["resend"]) && $_GET["resend"]== "true") {
            $_SESSION["succes"][] = "Mail de verification renvoye ! Veuillez verifier votre boite mail.";
            $email = $_SESSION["tmp_email"];
            $db = new Mypdo();
            $code = $db->addConfirationCode($email);
            $mail = new Mail();
            $mail->MailVerificationCode($email, $code);
        }
        ?>
        <section class="autentication-container">
            <h1>validation</h1>
            <?php
                include_once '../succes-error-message.php';
            ?>
            <form action="back-verification.php" method="POST">
                <input type="text" name="code" placeholder="Code de verification *" required>
                <button class="btn btn-primary" type="submit">Valider</button>
            </form>
            <form action="front-verification.php?resend=true" method="POST">
                <button class="btn btn-secondary" type="submit">renvoyer le mail</button>
            </form>
        </section>
    </main>
</body>

</html>