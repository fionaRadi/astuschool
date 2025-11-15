<?php
require_once '../pdo.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    if ($_POST["password"]!=$_POST["confirm_password"]) {
        $_SESSION["error"] = "Les deux mot de passe sont different *";
        $_SESSION["email"] = $email;
        header("Location: reset.php");
    }
    else{
        $db = new Mypdo();
        $result = $db->resetPassword($email, $_POST["password"]);
        if ($result->rowCount() > 0) {
            $_SESSION["succes"] = "Mot de passe réinitialisé avec succès !";
            header("Location: login.php");
        } else{
            $_SESSION["error"] = "Adresse email introuvable.";
            header("Location: reset.php");
        }
    }
}
?>
