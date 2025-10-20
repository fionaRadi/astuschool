<?php
require '../config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    if ($_POST["password"]!=$_POST["confirm_password"]) {
        $_SESSION["error"] = "Les deux mot de passe sont different *";
        header("Location: reset.php");
    }
    else{
        $newPassword = password_hash($_POST["password"], PASSWORD_DEFAULT);
        $sql = "UPDATE as_utilisateur SET password = ? WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$newPassword, $email]);

        if ($stmt->rowCount() > 0) {
            $_SESSION["succes"] = "Mot de passe réinitialisé avec succès !";
            header("Location: login.php");
        } else{
            $_SESSION["error"] = "Adresse email introuvable.";
            header("Location: reset.php");
        }
    }
}
?>
