<?php include('header.php'); 
$_SESSION["current_page"] = "messages";?>
<script src="../../javascript/search_users.js"></script>
<?php 
if(isset($_SESSION['new_account']) && $_SESSION['new_account'] == true){
    echo '<script src="../../javascript/messageTuto.js" defer></script>';
    unset($_SESSION['new_account']);
}
?>

<body>
<h1>Messages</h1>
<section class="panel">
    <div>
    <!-- Barre de recherche -->
    <section class="search-bar-container">
        <input type="text" id="user-search-input" placeholder="Rechercher un utilisateur pour discuter...">
        
        <!-- Grand encadré pour les résultats -->
        <div id="search-results-container">
        </div>
    </section>
     <section class="msg">
    <h2>Messages</h2>
    <?php
    //$id_user = $db -> getUserByEmail($_SESSION["email"])["id_user"];
    $res = $db -> getConversations($_SESSION['user_id']);
    if(empty($res[0])){
        echo "<p>Vous n'avez aucun message.</p>";
    }
    foreach($res[0] as $row){
        $otherId = $row['conversation_user_id'];
        $otherUser = $db->getUserByID($otherId);
        $picPath = $db->getImageByUserId($otherId);

        $dateMsg = new DateTime($row['message_date']);
        $now = new DateTime();
       // $now->modify("+2 hour");
        $interval = $now->diff($dateMsg);
        
        if ($interval->y > 0) $ago = $interval->y . " an(s)";
        elseif ($interval->m > 0) $ago = $interval->m . " mois";
        elseif ($interval->d > 0) $ago = $interval->d . " j";
        elseif ($interval->h > 0) $ago = $interval->h . " h";
        else $ago = $interval->i . " min";
        
        echo "<a href='./message_details.php?destination=".$otherId."' class='no-style-link'>";
        echo "<section class='profil-container-info message-item-container'>";
        echo "<img src='../../image/ProfilImage/".$picPath."' alt='Profil' class='message-profile-pic'>";
        echo "<section>";
        echo "<h3 class='message-username'>".$otherUser["username"]."</h3>";
        
        if ($row['last_author_id'] == $_SESSION['user_id']) {
            echo "<p class='message-preview'>Envoyé il y a " . $ago . "</p>";
        } else {
            $msg = htmlspecialchars($row['message_content']);
            if (strlen($msg) > 50) $msg = substr($msg, 0, 50) . "...";
            echo "<p class='message-preview'>" . $msg . "</p>";
        }
        echo "</section>";
        echo "</section></a>";
    }
    echo "</div><div id=group_sec> <h2>Groupes</h2>";
    if(empty($res[1])){
        echo "<p>Vous n'avez aucun message.</p>";
    }
    foreach($res[1] as $row){
        $otherId = $row['group_id'];
        $otherUser = $db->getGroupById($otherId);
        $dateMsg = new DateTime($row['message_date']);
        $now = new DateTime();
        //$now->modify("+1 hour");
        $interval = $now->diff($dateMsg);
        
        if ($interval->y > 0) $ago = $interval->y . " an(s)";
        elseif ($interval->m > 0) $ago = $interval->m . " mois";
        elseif ($interval->d > 0) $ago = $interval->d . " j";
        elseif ($interval->h > 0) $ago = $interval->h . " h";
        else $ago = $interval->i . " min";
        
        echo "<a href='./message_details.php?destination=g".$otherId."' class='no-style-link'>";
        echo "<section class='profil-container-info message-item-container'>";
        echo "<section>";
        echo "<h3 class='message-username'>".$otherUser["group_name"]."</h3>";
        
        if ($row['author_id'] == $_SESSION['user_id']) {
            echo "<p class='message-preview'>Envoyé il y a " . $ago . "</p>";
        } else {
            $msg = htmlspecialchars($row['message_content']);
            if (strlen($msg) > 50) $msg = substr($msg, 0, 50) . "...";
            echo "<p class='message-preview'>" . $msg . "</p>";
        }
        echo "</section>";
        echo "</section></a>";
    }
    ?>
    </section>
</section>
</body>
<?php include('footer.php'); ?>
