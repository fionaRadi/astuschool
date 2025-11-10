<?php
require_once '../pdo.php';
session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $account_type = $_POST["account_type"];
    $db = new Mypdo();
    $user = $db->getUserByEmail($email);
    if($user){
        $_SESSION["error"] = "Email deja enregistre ";
        header("Location: login.php");
    }
    elseif ($_POST["password"]!=$_POST["confirm_password"]) {
        $_SESSION["error"] = "Les deux mot de passe sont different";
        $_SESSION["email"] = $email;
        $_SESSION["username"]= $username;
        $_SESSION["account_type"]= $account_type;
        header("Location: register.php");
    }
    else{
        if($db->addUser($username, $email, $_POST["password"], $account_type)){
            $_SESSION["succes"] = "Compte créé avec succès !";
            header("Location: login.php");
        }
        else{
            $_SESSION["error"] = "Probleme lors de l'insertion de l'utilisateur";
            header("Location: register.php");
        }

        
    }
}
?>
