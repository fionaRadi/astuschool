<?php
session_start();
require_once '../pdo.php';

error_reporting(E_ALL);
ini_set("display_errors", 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $newUserName = trim($_POST['username'] ?? '');
	$newEmail = trim($_POST['email'] ?? '');
    $db = new Mypdo();


    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $tmpName = $_FILES['image']['tmp_name'];
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
<<<<<<< HEAD
=======
        //verifier si l'extention est bonne
>>>>>>> 7cf64a1a2bff3afba9cf85760387f82e875d62ac
        if (in_array(strtolower($extension), $db->getAllowedExtensions())) {
            $db->deleteImageByUserId($_SESSION["user_id"]);
            $imageName = $_SESSION["user_id"].".".$extension; 
            move_uploaded_file($tmpName, '../../image/ProfilImage/'. $imageName);
        }
        else {
            $message = "l'image a pas la bonne extention(";
            foreach ($db->getAllowedExtensions() as $ext) {
                $message .= "".$ext." ";
            }
            $message .= ")";
            $_SESSION["error"] = $message;
        }
    }


    if ($newUserName === '') {
		$_SESSION["error"] = 'Le pseudo ne peut pas être vide';
	}
    else{
        if (!($_SESSION["username"] == $newUserName)){
            $result = $db->changeUserName($_SESSION["user_id"], $newUserName);
            if ($result->rowCount() > 0) {
                $_SESSION["succes"] = "Mise a jour effectuer";
                $_SESSION["username"] = $newUserName;
            }
            else {
                $_SESSION["error"] = "Le pseudo n'a pas ete changer a cause d'un probleme avec la BDD";
            }
        }
    }
	if ($newEmail === '' ) {
		$_SESSION["error"] = "L'email' ne peut pas être vide";
	}
    else{
        if (!($_SESSION["email"] == $newEmail)){
            $result = $db->changeUserEmail($_SESSION["user_id"], $newEmail);
            if ($result->rowCount() > 0) {
                $_SESSION["succes"] = "Mise a jour effectuer";
                $_SESSION["email"] = $newEmail;
            }
            else {
                $_SESSION["error"] = "L'email n'a pas ete changer a cause d'un probleme avec la BDD";
            }
        }
    }

}

if(isset($_SESSION["error"])){
    header("Location: profil-modification.php");
}
else{  
    header("Location: profil.php");
}