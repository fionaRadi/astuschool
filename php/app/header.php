<?php
    session_start();
    error_reporting(E_ALL);
    ini_set("display_errors", 1);
    if(!isset($_SESSION["user_id"])){
        header("Location: ../../index.html");
    } 

    if (!isset($_SESSION["current_page"])) {
        $_SESSION["current_page"] = "dashboard";
    }
    if (isset($_GET["page"])){
        $_SESSION["current_page"] = $_GET["page"];
    }
    require_once "../pdo.php";
    $db = new Mypdo();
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
        </nav>

        <aside class="header-right">
            <i class="fa-regular fa-bell" id="notif"></i>
            <a href="../logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>

            <a href="profil.php?page=dashboard">
                <img  src="../../image/ProfilImage/<?php echo $db-> getImageByUserId($_SESSION["user_id"]); ?>" alt="Profil" class="profile-pic-header">
            </a>
        </aside>

    </header>
        <section class="notifpanel">
            <h3>Notifications</h3>
            <?php
                $new = $db -> getUnreadMessages();
                if(empty($new)){
                    echo "<p>Aucune notification</p>";
                }else{
                    foreach($new as $msg){
                        echo "<a href='./message_details.php?destination=".$msg["id_author"]."'><section class = 'notification-container'><p>".$db -> getUserByID($msg["id_author"])["username"]."</p><p>".$msg["msg_content"]."</p></section></a>";
                    }
                }
            ?>
        </section>
    <main>
