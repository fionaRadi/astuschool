<?php include 'header.php'; 
$_SESSION["current_page"] = "edit_message";?>
<body>
    <section class = "panel">
    <form method = "POST">
        <p> Sélectionnez le destinataire :</p>
        <select name = "destinataire">
            <?php
            $db = new Mypdo();
            $res = $db->getUsersExcludingEmail($_SESSION["email"]);
            foreach($res as $row){
                echo "<option value=".$row['user_id'].">".$row["username"]."</option>";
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
        $authorId = $db -> getUserByEmail($_SESSION["email"])["user_id"];
        $db->addMessage($_POST['content'], $authorId, $_POST['destinataire']);
}
?>
<?php include 'footer.php';