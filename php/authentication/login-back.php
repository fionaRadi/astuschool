<?php
require_once '../pdo.php';
session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $db = new Mypdo();
    $user = $db->getUserByEmail($email);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["email"] = $user["email"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["account_type"] = $user["account_type"];
        $_SESSION["user_id"] = $db->getUserIdByEmail($_SESSION["email"]);//a modif getUserByEmail
        if($_SESSION["account_type"]=="admin"){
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
