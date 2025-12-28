<?php
session_start();
require_once '../pdo.php';
$db = new Mypdo();
error_reporting(E_ALL);
ini_set("display_errors", 1);
if(!empty($_POST)){
    //$id_aut = $db->getUserByEmail($_SESSION["email"])["id_user"];
    $authorId = $_SESSION["user_id"];
    var_dump($_FILES["optionalfile"]["name"]);
    
    $fileName = $db->addDocument($_POST['title'], $authorId, $_POST['study_level'], $_POST['subject'], $_POST['content'], $_POST['doc_type']);
    if (!empty($_FILES["optionalfile"]["name"])) {

        if (strtolower(pathinfo($_FILES["optionalfile"]["name"], PATHINFO_EXTENSION)) != "pdf") {
            echo "<p>Annulation : fichier non PDF</p>";
        } else {
            if (!move_uploaded_file($_FILES["optionalfile"]["tmp_name"], '../../file/' . $fileName.".pdf")) {
                echo "Erreur lors du déplacement du fichier";
            }
        }
    }
    header("Location: mydocs.php");
}?>