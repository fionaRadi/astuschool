<?php include_once 'header.php';
$db = new Mypdo();?> 
<main>
<h1>Nouveau document</h1>
<section class="panel">
    <form method="POST" enctype="multipart/form-data" id="newdoc">
        <fieldset>
            <label>Titre de la publication *</label>
            <input name="title" type="text" maxlength="100" required ></input>
        </fieldset>
        <fieldset>
            <label>Contenu écrit *</label>
            </br>
            <textarea name="content" height="10" required></textarea>
        </fieldset>
        <fieldset>
            <label>Fichier (au format PDF)</label>
            <input type="file" name="optionalfile" id="optionalfile" accept=".pdf"></input>
        </fieldset>
        <fieldset> 
            <label>Niveau d'études *</label>
            <select name="etudes" required>
                <?php $db = new Mypdo();
                foreach($db->getSchoolLevel() as $level){
                    echo '<option value="'.strtolower($level["id_niveau"]).'">'.$level["nom_niveau"].'</option>';
                } ?>
            </select>

            <label>Matière *</label>
            <select name="categorie" required>
                <?php
                foreach($db->getSchoolSubject() as $subject){
                    echo '<option value="'.strtolower($subject["id_matiere"]).'">'.$subject["nom_matiere"].'</option>';
                } ?>
            </select>
        </fieldset>
        <button type="submit">Publier</button>
    </form>
</section>

<?php
if(!empty($_POST)){
    //$id_aut = $db->getUserByEmail($_SESSION["email"])["id_user"];
    $id_aut = $_SESSION["user_id"];

    if (!empty($_FILES["optionalfile"]["name"])) {

        if (strtolower(pathinfo($_FILES["optionalfile"]["name"], PATHINFO_EXTENSION)) != "pdf") {
            echo "<p>Annulation : fichier non PDF</p>";
        } else {

            $req = $db->getBddLink()->prepare("
                INSERT INTO as_doc(doc_name, author, study_lvl, subject, doc_content)
                VALUES (?, ?, ?, ?, ?)
            ");
            $req->bindParam(1, $_POST['title']);
            $req->bindParam(2, $id_aut);
            $req->bindParam(3, $_POST['etudes']);
            $req->bindParam(4, $_POST['categorie']);
            $req->bindParam(5, $_POST['content']);
            $req->execute();

            $idDoc = $db->getBddLink()->lastInsertId();
            $fileName = $idDoc . ".pdf";

            if (!move_uploaded_file($_FILES["optionalfile"]["tmp_name"], '../../file/' . $fileName)) {
                echo "Erreur lors du déplacement du fichier";
            }
        }
    }
    else{
                $req = $db->getBddLink() -> prepare("INSERT INTO as_doc(doc_name,author,study_lvl,subject,doc_content) VALUES (?,?,?,?,?)");
                $req -> bindparam(1, $_POST['title']);
                $req -> bindparam(2, $id_aut);
                $req -> bindparam(3, $_POST['etudes']);
                $req -> bindparam(4, $_POST['categorie']);
                $req -> bindparam(5, $_POST['content']);
                $req -> execute();
            } 
    header("Location: mydocs.php");
}?>
</main>
<?php
include 'footer.php'; 
?>