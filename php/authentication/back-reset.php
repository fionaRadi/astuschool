<?php
include_once 'header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["password"]!=$_POST["confirm_password"]) {
        $_SESSION["errors"][] = "Les deux mot de passe sont different *";
    }
    else{
        $db = new Mypdo();

        $userId = $db->getUserIdByToken($_SESSION["token"]);
        if($userId == -1){
            $_SESSION["errors"][] = "le token n'existe pas";
        }
        else{
            $email = $db->getUserByID($userId)['email'];
            $result = $db->resetPassword($email, $_POST["password"]);
            if ($result->rowCount() > 0) {
                $_SESSION["succes"][] = "Mot de passe réinitialisé avec succès !";
                header("Location: front-login.php");
            } else{
                $_SESSION["errors"][] = "Adresse email introuvable.";
            }
        }
    }
    header("Location: front-reset-request.php");
}
