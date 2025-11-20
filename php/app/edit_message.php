<?php include 'header.php'; 
$_SESSION["current_page"] = "edit_message";?>
<body>
    <section class = "panel">
    <form method = "POST">
        <p> Sélectionnez le destinataire :</p>
        <select name = "destinataire">
            <?php
            $db = new Mypdo();
            $req = $db->getBddLink()-> prepare("SELECT * FROM as_utilisateur WHERE email NOT LIKE ?");
            $req -> bindparam(1, $_SESSION["email"]);
            $req -> execute();
            $res = $req -> fetchAll();
            foreach($res as $row){
                echo "<option value=".$row['id_user'].">".$row["username"]."</option>";
            }?>
        </select>
        <p>Contenu du message</p>
        <textarea name="content" required></textarea>
        <button type="submit">Envoyer le message</button>
        </form>
    </section>
</body>
<?php
if(!empty($_POST["destinataire"]) && !empty($_POST["content"])){
        $id_aut = $db -> getUserByEmail($_SESSION["email"])["id_user"];
        $req2 = $db->getBddLink() -> prepare("INSERT INTO as_message(msg_content,id_author,id_dest,msg_vu) VALUES (?,?,?,0)");
        $req2 -> bindparam(1, $_POST['content']);
        $req2 -> bindparam(2, $id_aut);
        $req2 -> bindparam(3, $_POST['destinataire']);
        $req2 -> execute();
}
?>
<?php include 'footer.php'; ?>