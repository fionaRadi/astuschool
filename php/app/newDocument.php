<?php include_once 'header.php';
$db = new Mypdo();?> 

<?php 
if(isset($_SESSION['new_account']) && $_SESSION['new_account'] == true){
    echo '<script src="../../javascript/creationDocTuto.js" defer></script>';
}
?>

<main>
<h1>Nouveau document</h1>
<section class="panel">
    <form action="newDocument-Back.php" method="POST" enctype="multipart/form-data" id="newdoc">
        <fieldset>
            <label>Titre de la publication *  (max 30 caractères)</label>
            <input name="title" type="text" maxlength="30" required ></input>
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
            <select name="study_level" required>
                <?php $db = new Mypdo();
                foreach($db->getSchoolLevel() as $level){
                    echo '<option value="'.strtolower($level["level_id"]).'">'.$level["level_name"].'</option>';
                } ?>
            </select>

            <label>Matière *</label>
            <select name="subject" required>
                <?php
                foreach($db->getSchoolSubject() as $subject){
                    echo '<option value="'.strtolower($subject["subject_id"]).'">'.$subject["subject_name"].'</option>';
                } ?>
            </select>

            <label>Type de document *</label>
            <select name="doc_type" required>
                <?php
                foreach($db->getDocumentType() as $type){
                    echo '<option value="'.$type["doc_type_id"].'">'.$type["doc_type_name"].'</option>';
                } ?>
            </select>
        </fieldset>
        <button type="submit">Publier</button>
    </form>
</section>
</main>
<?php
include 'footer.php'; 
?>