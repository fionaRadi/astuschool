<?php include('header.php'); 
$id_friend = $_GET["destination"];
?>
<body>
    <section class ="panel">
        <?php
        $db = new Mypdo();
        $friend_usr = $db->getUserByID($id_friend);
        echo "<h2> Conversation avec ".$friend_usr["username"]." :</h2></br>";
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
                $id_user = $db -> getUserByEmail($_SESSION["email"])["id_user"];
                $db->addMessage($_POST['content'], $id_user, $id_friend);
                $db->addNotification($id_user, $id_friend,'php/app/message_details.php?destination='.$id_user, 'nouveau message recu.');
                header("Refresh:0");
            }
            
        ?>
    </section>
    <script src="../../javascript/refrech_message.js"></script>
</body>

<?php include('footer.php'); ?>