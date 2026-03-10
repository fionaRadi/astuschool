<?php include('header.php'); 
$friendId = $_GET["destination"];

// Traitement du formulaire d'envoi de message

if(isset($_POST["content"])){
    $userId = $_SESSION["user_id"]; 
    $content = $_POST["content"];
    
    if(!empty($content)) {
        $db->addMessage($content, $userId, $friendId);
        if(!str_contains($friendId,"g")){
            $db->addNotification($userId, $friendId,'php/app/message_details.php?destination='.$userId, 'nouveau message recu.');
        }else{
            $sql = "SELECT * FROM as_group_member WHERE group_id = ? AND accepted = 1";
            $bddLink = $db->getBddLink();
            $stmt = $bddLink->prepare($sql);
            $stmt->execute([substr($friendId,1)]);
            $members = $stmt -> fetchAll();
            foreach($members as $row){
                $db->addNotification($userId, $row["user_id"],'php/app/message_details.php?destination='.$friendId, 'nouveau message recu.');
            }
        }
    }
}
?>
<body>
    <section class ="panel">
        <?php
        if (!str_contains($friendId,"g")){
        $friendUser = $db->getUserByID($friendId);
        $picPath = $db->getImageByUserId($friendId);
        echo "<a href='profil.php?id=".$friendId."' class='no-style-link conversation-header'>";
        echo "<img src='../../image/ProfilImage/".$picPath."' alt='Profil' class='profile-pic-header'>";
        echo "<h2>".$friendUser["username"]."</h2>";
        echo "</a>";}
        else{
           $group = substr($friendId,1);
           $friendUser = $db->getGroupByID($group);
            echo "<h2>".$friendUser["group_name"]."</h2>";
 
        }
        echo "<section class = 'msg'>";
        if (!str_contains($friendId,"g")){
        $db->getMessages();}
        else{$db->getGroupMessages(substr($friendId,1));}
        echo "</section>";
        ?>
        <form class="saisie" method="POST">
        <input type="text" name="content" required></input>
        <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
        </form>
    </section>
    <script>
        function scrollToBottom() {
            const msgContainer = document.querySelector('.msg');
            if (msgContainer) {
                msgContainer.scrollTop = msgContainer.scrollHeight;
            }
        }

        window.addEventListener('load', scrollToBottom);
        const myId = <?php echo $_SESSION['user_id']; ?>;
    </script>
    <script src="../../javascript/refrech_message.js"></script>
</body>

<?php include('footer.php'); ?>
