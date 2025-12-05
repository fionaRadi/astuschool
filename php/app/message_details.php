<?php include('header.php'); 
$id_message = $_GET["message"];
?>
<body>
    <section class ="panel">
        <?php
        $db = new Mypdo();
        $base = $db->getBddLink();
        $req = $base -> prepare("SELECT * FROM as_message WHERE msg_id=?");
        $req -> bindparam(1,$id_message);
        $req->execute();
        $res = $req->fetch();
        $req = $pdo ->prepare("SELECT username FROM as_utilisateur WHERE id_user = ?");
        $req -> bindparam(1,$res["id_author"]);
        $req ->execute();
        $pseudo_author = $req -> fetch();
        echo "<h2> Message de ".$pseudo_author["username"]." :</h2></br><p>".$res['msg_content']."</p>";
        ?>
        <form method='POST' action='edit_message.php'>
            <button type="submit">Répondre</button>
        </form>
    </section>
</body>

<?php include('footer.php'); ?>