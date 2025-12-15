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
    //$id_user = $db -> getUserByEmail($_SESSION["email"])["id_user"];
    $res = $db -> getConversations($_SESSION['user_id']);
    if(empty($res)){
        echo "<p>Vous n'avez aucun message.</p>";
    }
    foreach($res as $row){
        $req = $db->getBddLink()->prepare("SELECT username FROM as_utilisateur WHERE id_user = ?");
        $req -> bindparam(1,$row["id_author"]);
        $req ->execute();
        $pseudo_author = $req -> fetch();
        echo "<a href='./message_details.php?destination=".$row["id_author"]."'><section class = 'profil-container-info'><h3>".$pseudo_author["username"]."</h3></section></a>";
    }
    ?>
</section>
</body>
<?php include('footer.php'); ?>