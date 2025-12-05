<?php
include_once 'header.php';

$db = new Mypdo();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    var_dump($_SESSION["tmp_email"]);
    if($db->checkConfirmationCode($_SESSION["tmp_email"], $_POST["code"])){
        if($db->addUser($_SESSION["tmp_username"], $_SESSION["tmp_email"], $_SESSION["tmp_password"], $_SESSION["tmp_account_type"])){
            $_SESSION["succes"][] = "Compte créé avec succès !";
            $mail = new Mail();
            $mail->accountCreationConfirmation($_SESSION["tmp_email"]);
            header("Location: front-login.php");
        }
        else{
            $_SESSION["errors"][] = "Probleme lors de l'insertion de l'utilisateur";
            header("Location: front-register.php");
        }
    }
    else{
        $_SESSION["errors"][] = "Code de verification incorrect";
        header("Location: front-verification.php");
    }
}