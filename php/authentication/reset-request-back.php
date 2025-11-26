<?php
require_once '../mail.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    $mail = new Mail();
    $result = $db->resetPassword($email, $_POST["password"]);
    if ($result->rowCount() > 0) {
        $_SESSION["succes"] = "Mot de passe réinitialisé avec succès !";
        header("Location: login.php");
    } else {
        $_SESSION["error"] = "Adresse email introuvable.";
        header("Location: reset.php");
    }
}
?>