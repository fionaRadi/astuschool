<?php
    session_start();
    if(!isset($_SESSION["user_id"])){
        header("Location: ../../index.html");
    }
    if (!isset($_SESSION["current_page"])) {
        $_SESSION["current_page"] = "dashboard";
    }
    if (isset($_GET["page"])){
        $_SESSION["current_page"] = $_GET["page"];
    }
    require "../config.php";
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstuSchool</title>
    <link rel="stylesheet" href="../../style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <img src="../../image/logo.png" alt="AstuSchool" width="70">
        <nav class = "desktop-menu">
            <a href="dashboard.php?page=dashboard" class="<?php 
                    if($_SESSION["current_page"] === 'dashboard'){echo 'active';}
                    else{echo'';} ?>">
                <span>Accueil</span>
            </a>
            <a href="calendar.php?page=calendar" class="<?php 
                    if($_SESSION["current_page"] === 'calendar'){echo 'active';}
                    else{echo'';} ?>">
                <span>Planning</span>
            </a>
            <a href="documents.php?page=documents" class="<?php 
                    if($_SESSION["current_page"] === 'documents'){echo 'active';}
                    else{echo'';} ?>">
                <span>Documents</span>
            </a>
            <a href="messages.php?page=messages" class="<?php 
                    if($_SESSION["current_page"] === 'messages'){echo 'active';}
                    else{echo'';} ?>">
                <span>Messages</span>
            </a>
            <a href="../logout.php" class="deco">Déconnexion</a>
        </nav>
        
        <aside class="header-right">
            <i class="fa-regular fa-bell"></i>
            <a href="profile.php?page=dashboard">
                <img  src="../../image/profile.png" alt="Profil" class="profile-pic">
            </a>
        </aside>
    </header>
    <main>
