<?php
include_once 'header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $account_type = $_POST["account_type"];
    $db = new Mypdo();
    $user = $db->getUserByEmail($email);
    if($user){
        $_SESSION["errors"][] = "Email deja enregistre ";
        header("Location: front-login.php");
    }
    elseif ($_POST["password"]!=$_POST["confirm_password"]) {
        $_SESSION["errors"][] = "Les deux mot de passe sont different";
        $_SESSION["email"] = $email;
        $_SESSION["username"]= $username;
        $_SESSION["account_type"]= $account_type;
        header("Location: front-register.php");
    }
    elseif ($db->checkPseudoExists($username)) {
        $_SESSION["errors"][] = "Le pseudo est deja utiliser";
        $_SESSION["email"] = $email;
        $_SESSION["username"]= $username;
        $_SESSION["account_type"]= $account_type;
        header("Location: front-register.php");
    }
    else{
        $_SESSION["succes"][] = "Mail de verification envoye ! Veuillez verifier votre boite mail.";
        $_SESSION["tmp_email"] = $email;
        $_SESSION["tmp_username"]= $username;
        $_SESSION["tmp_account_type"]= $account_type;
        $_SESSION["tmp_password"]= $_POST["password"];
        $code = $db->addConfirationCode($email);
        $mail = new Mail();
        $mail->MailVerificationCode($email, $code);
        header("Location: front-verification.php");
    }
}
