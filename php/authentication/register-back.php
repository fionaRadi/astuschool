<?php
session_start();
require_once '../pdo.php';
require_once '../mail.php';
require_once '../../phpmailer/vendor/autoload.php';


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
    elseif ($db->checkPseudoExists($username)) {
        $_SESSION["error"] = "Le pseudo est deja utiliser";
        $_SESSION["email"] = $email;
        $_SESSION["username"]= $username;
        $_SESSION["account_type"]= $account_type;
        header("Location: register.php");
    }
    else{
        $_SESSION["succes"] = "Mail de verification envoye ! Veuillez verifier votre boite mail.";
        $_SESSION["tmp_email"] = $email;
        $_SESSION["tmp_username"]= $username;
        $_SESSION["tmp_account_type"]= $account_type;
        $_SESSION["tmp_password"]= $_POST["password"];
        $code = $db->addConfirationCode($email);
        $mail = new Mail();
        $mail->MailVerificationCode($email, $code);
        header("Location: verification.php");
    }
}
?>
