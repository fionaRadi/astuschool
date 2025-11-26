<?php
require_once '../pdo.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["password"]!=$_POST["confirm_password"]) {
        $_SESSION["error"] = "Les deux mot de passe sont different *";
        header("Location: reset-request.php");
    }
    else{
        $db = new Mypdo();

        $userId = $db->getUserIdByToken($_SESSION["token"]);
        if($userId == -1){
            $_SESSION["error"] = "le token n'existe pas";
            header("Location: reset-request.php");
        }
        else{
            $email = $db->getUserByID($userId)['email'];
            $result = $db->resetPassword($email, $_POST["password"]);
            if ($result->rowCount() > 0) {
                $_SESSION["succes"] = "Mot de passe réinitialisé avec succès !";
                header("Location: login.php");
            } else{
                $_SESSION["error"] = "Adresse email introuvable.";
                header("Location: reset-request.php");
            }
        }
    }
}
?>
