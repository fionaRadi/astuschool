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
                <option value="seconde">Seconde</option>
                <option value="premiere">Première</option>
                <option value="terminale">Terminale</option>
                <option value="licence">Licence</option>
                <option value="but">BUT</option>
                <option value="bts">BTS</option>
                <option value="prepa">Prépa</option>
                <option value="master">Master</option>
                <option value="ecole">Grandes Écoles</option>
                <option value="autre">Autre</option>
            </select>

            <label>Matière *</label>
            <select name="categorie" required>
                <option value="maths">Mathématiques</option>
                <option value="fr">Français</option>
                <option value="sciences">Sciences</option>
                <option value="social">Sc. Sociales</option>
                <option value="eco">Économie</option>
                <option value="histoire">Histoire</option>
                <option value="anglais">Anglais</option>
                <option value="langues">Langues Vivantes</option>
                <option value="autre">Autre</option>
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