<?php
require '../config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM as_users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user_id"] = $user["email"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["status"] = $user["status"];
        if($_SESSION["status"]=="moderateur"){
            header("Location: ../modoapp/dashboard.php");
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
