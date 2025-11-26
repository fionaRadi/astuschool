<?php
require_once '../mail.php';
require_once '../../phpmailer/vendor/autoload.php';
require_once '../pdo.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $db = new Mypdo();
    $user = $db->getUserByEmail($email);
    if(empty($user)){
        $_SESSION["error"] = "Adresse email introuvable.";
        header("Location: reset-request.php");
    }
    else{
        $mail = new Mail();
        $mail->MailResetPassword($user['email']);
        $_SESSION["succes"] = "Mail envoyer!";
        header("Location: login.php");
    }
}
?>