<?php include_once 'header.php';
$db = new Mypdo();?> 
<main>
<h1>Nouveau document</h1>
<section class="panel">
    <form action="newDocument-Back.php" method="POST" enctype="multipart/form-data" id="newdoc">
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

            <label>Type de document *</label>
            <select name="type_doc" required>
                <?php
                foreach($db->getDocumentType() as $type){
                    echo '<option value="'.$type["id_type_doc"].'">'.$type["nom_type_doc"].'</option>';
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