<?php include('header.php'); 
$friendId = $_GET["destination"];

// Traitement du formulaire d'envoi de message

if(isset($_POST["content"])){
    $userId = $_SESSION["user_id"]; 
    $content = $_POST["content"];
    
    if(!empty($content)) {
        $db->addMessage($content, $userId, $friendId);
        $db->addNotification($userId, $friendId,'php/app/message_details.php?destination='.$userId, 'nouveau message recu.');
    }
}
?>
<body>
    <section class ="panel">
        <?php
        $friendUser = $db->getUserByID($friendId);
        $picPath = $db->getImageByUserId($friendId);
        echo "<a href='profil.php?id=".$friendId."' class='no-style-link conversation-header'>";
        echo "<img src='../../image/ProfilImage/".$picPath."' alt='Profil' class='profile-pic-header'>";
        echo "<h2>".$friendUser["username"]."</h2>";
        echo "</a>";
        echo "<section class = 'msg'>";
        $db->getMessages();
        echo "</section>";
        ?>
        <form class="saisie" method="POST">
        <input type="text" name="content" required></input>
        <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
        </form>
    </section>
    <script>
        // On transmet l'ID de l'utilisateur connecté au JavaScript
        const myId = <?php echo $_SESSION['user_id']; ?>;
    </script>
    <script src="../../javascript/refrech_message.js"></script>
</body>

<?php include('footer.php'); ?>