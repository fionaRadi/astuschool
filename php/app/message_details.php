<?php include('header.php'); 
$friendId = $_GET["destination"];
?>
<body>
    <section class ="panel">
        <?php
        $db = new Mypdo();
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
        <?php
            if(!empty($_POST["content"])){
                $userId = $db -> getUserByEmail($_SESSION["email"])["user_id"];
                $db->addMessage($_POST['content'], $userId, $friendId);
                $db->addNotification($userId, $friendId,'php/app/message_details.php?destination='.$userId, 'nouveau message recu.');
                header("Refresh:0");
            }
            
        ?>
    </section>
    <script src="../../javascript/refrech_message.js"></script>
</body>

<?php include('footer.php'); ?>