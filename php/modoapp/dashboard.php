<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: index.html");
    exit;
}
echo "Bienvenue au modo, " . $_SESSION["username"] . "   ". $_SESSION["status"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstuSchool</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <a href="../logout.php">Déconnexion</a>
