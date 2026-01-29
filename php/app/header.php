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

    // Retrieve notifications and mark as "read" if on the relevant page
    $notifications = $db->getNotificationByUserId($_SESSION['user_id']);
    if($notifications){
        foreach($notifications as $key => $n){
            if(!$n['notification_read'] && strpos($_SERVER['REQUEST_URI'], $n['notification_link']) !== false){
                $db->markNotificationAsRead($n['notification_id']);
                $notifications[$key]['notification_read'] = 1; // Local update for immediate display
            }
        }
    }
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
            <?php //if($db -> getAccountType($_SESSION["user_id"])=="admin"){
            if($_SESSION['account_type'] == "admin"){
                echo '<a href="./report.php"> <i class ="fa-regular fa-flag"></i> </a>';}
            ?>


            <?php
                $unreadCount = 0;
                if($notifications){
                    foreach($notifications as $n){
                        if(!$n['notification_read']){
                            $unreadCount++;
                        }
                    }
                }
            ?>
            <section id="notif">
                <?php if($unreadCount > 0): ?>
                <span class="notif-badge"><?php echo $unreadCount; ?></span>
            <?php endif; ?>
            <i onclick="toggleNotifications()" class="fa-regular fa-bell"></i>
            
            <div id="notifDropdown" class="notif-dropdown"> 
                <div class="notification-container">
                    <?php if($notifications): ?>
                        <?php foreach($notifications as $notif): ?>
                            <a href="<?php echo htmlspecialchars("../../".$notif['notification_link']); ?>" class="<?php echo !$notif['notification_read'] ? 'unread' : ''; ?>">
                                <strong><?php echo htmlspecialchars($notif['username'] ?? 'Système'); ?></strong><br>
                                <?php echo htmlspecialchars($notif['notification_description']); ?>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="notif-empty">Aucune notification</div>
                    <?php endif; ?>
                </div>
            </div>
            </section>
            <a href="../logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>

            <a href="profil.php?page=dashboard">
                <img  src="../../image/ProfilImage/<?php echo $db-> getImageByUserId($_SESSION["user_id"]); ?>" alt="Profil" class="profile-pic-header">
            </a>
        </aside>

    </header>
    <script>
        function toggleNotifications() {
            var dropdown = document.getElementById("notifDropdown");
            if (dropdown.style.display === "block") {
                dropdown.style.display = "none";
            } else {
                dropdown.style.display = "block";
            }
        }
    </script>

    <main>
