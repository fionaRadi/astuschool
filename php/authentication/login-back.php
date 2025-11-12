<?php
require '../config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM as_utilisateur WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user_id"] = $user["email"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["account_type"] = $user["account_type"];
        if($_SESSION["account_type"]=="admin"){
            header("Location: ../app/dashboard_admin.php");
        }
        else{
            header("Location: ../app/dashboard.php");
        }
    } else {
        $_SESSION["error"] = "Email ou mot de passe incorrect.";
        header("Location: login.php");
    }
}
?>
