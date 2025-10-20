<?php
require '../config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $status = $_POST["status"];

    $sql = "SELECT * FROM as_users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if($user){
        $_SESSION["error"] = "Email deja enregistre ";
        header("Location: login.php");
    }
    elseif ($_POST["password"]!=$_POST["confirm_password"]) {
        $_SESSION["error"] = "Les deux mot de passe sont different *";
        header("Location: register.php");
    }
    else{
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

        $sql = "INSERT INTO as_users (username, email, password, status) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email, $password, $status]);

        $_SESSION["succes"] = "Compte créé avec succès !";
        header("Location: login.php");
    }
}
?>
