<?php
include_once 'header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $db = new Mypdo();
    $user = $db->getUserByEmail($email);
    if(empty($user)){
        $_SESSION["errors"][] = "Adresse email introuvable.";
        header("Location: front-reset-request.php");
    }
    else{
        $mail = new Mail();
        $mail->MailResetPassword($user['email']);
        $_SESSION["succes"][] = "Mail envoyer!";
        header("Location: front-login.php");
    }
}