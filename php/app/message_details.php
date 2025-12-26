<?php include('header.php'); 
$id_friend = $_GET["destination"];
?>
<body>
    <section class ="panel">
        <?php
        $db = new Mypdo();
        $base = $db->getBddLink();
        $req = $base ->prepare("SELECT username FROM as_utilisateur WHERE id_user = ?");
        $req -> bindparam(1,$id_friend);
        $req ->execute();
        $friend_usr = $req -> fetch();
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
                $req2 = $db->getBddLink() -> prepare("INSERT INTO as_message(msg_content,id_author,id_dest,msg_vu) VALUES (?,?,?,0)");
                $req2 -> bindparam(1, $_POST['content']);
                $req2 -> bindparam(2, $id_user);
                $req2 -> bindparam(3, $id_friend);
                $req2 -> execute();
                header("Refresh:0");
            }
            
        ?>
    </section>
    <script src="../../javascript/refrech_message.js"></script>
</body>

<?php include('footer.php'); ?>