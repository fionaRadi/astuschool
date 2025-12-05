<?php include('header.php'); 
$_SESSION["current_page"] = "messages";?>
<body>
<h1>Messages</h1>
<section class="panel">
    <form method="POST" action = "edit_message.php">
    <button type='submit'>Ecrire un nouveau message</button>
    </form>
    <h2>Messages reçus</h2>
    <?php
    $db = new Mypdo();
    $id_user = $db -> getUserByEmail($_SESSION["email"])["id_user"];
    $req = $db->getBddLink() -> prepare("SELECT * FROM as_message WHERE id_dest=? ORDER BY date_message DESC");
    $req -> bindparam(1, $id_user);
    $req -> execute();
    $res = $req->fetchAll();
    if($req -> rowcount()==0){
        echo "<p>Vous n'avez aucun message.</p>";
    }
    foreach($res as $row){
        $req = $db->getBddLink()->prepare("SELECT username FROM as_utilisateur WHERE id_user = ?");
        $req -> bindparam(1,$row["id_author"]);
        $req ->execute();
        $pseudo_author = $req -> fetch();
        echo "<a href='./message_details.php?message=".$row["msg_id"]."'><section class = 'profil-container-info'><h3>".$pseudo_author["username"]."</h3><p>".$row['msg_content']."</p></section></a>";
    }
    ?>
</section>
</body>
<?php include('footer.php'); ?>