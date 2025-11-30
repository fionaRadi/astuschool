<?php
require_once '../pdo.php';
require_once '../mail.php';
require_once '../../phpmailer/vendor/autoload.php';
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
        var_dump($db->getUserByEmail($_SESSION["email"]));
        $_SESSION["user_id"] = $db->getUserByEmail($_SESSION["email"])["id_user"];
        if($_SESSION["account_type"]=="admin"){
            header("Location: ../app/dashboard_admin.php");
        }
        else{
            $mail = new Mail();
            $mail->newConnection($_SESSION["email"]);
            header("Location: ../app/dashboard.php");
        }
    } else {
        $_SESSION["error"] = "Email ou mot de passe incorrect.";
        header("Location: login.php");
    }
}
?>
