<?php
session_start();
require_once '../pdo.php';
$db = new Mypdo();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.html");
    exit;
}
if (isset($_GET['action']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    switch ($_GET['action']) {
        case 'suppr':
            
            $db -> deleteDocument($_GET['id']);
            header("Location:./documents.php");
            break;

        case 'modif':
            header("Location:./modifDoc.php?id=" .$_GET['id']);
            break;
    }
    
}
else{
    echo "probleme";
}