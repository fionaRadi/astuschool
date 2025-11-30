<?php
session_start();
require_once '../pdo.php';
require_once '../mail.php';
require_once '../../phpmailer/vendor/autoload.php';


$db = new Mypdo();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if($db->checkConfirmationCode($_SESSION["tmp_email"], $_POST["code"])){
        if($db->addUser($_SESSION["tmp_username"], $_SESSION["tmp_email"], $_SESSION["tmp_password"], $_SESSION["tmp_account_type"])){
            $_SESSION["succes"] = "Compte créé avec succès !";
            $mail = new Mail();
            $mail->accountCreationConfirmation($_SESSION["tmp_email"]);
            header("Location: login.php");
        }
        else{
            $_SESSION["error"] = "Probleme lors de l'insertion de l'utilisateur";
            header("Location: register.php");
        }
    }
    else{
        $_SESSION["error"] = "Code de verification incorrect";
        header("Location: verification.php");
    }
}