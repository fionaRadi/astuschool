<?php include_once 'header.php';
$db = new Mypdo();

// If an id is provided, fetch the document to prefill the form
$doc = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $docId = intval($_GET['id']);
    $doc = $db->getDocumentById($docId);
}
?> 
<main>
<h1><?php echo isset($doc) && $doc ? 'Modifier le document' : 'Nouveau document'; ?></h1>
<section class="panel">
    <form action="modifDoc-Back.php?id=<?php echo $docId?>" method="POST" enctype="multipart/form-data" id="newdoc">
        <?php if (!empty($doc['doc_id'])): ?>
            <input type="hidden" name="doc_id" value="<?php echo htmlspecialchars($doc['doc_id']); ?>">
        <?php endif; ?>
        <fieldset>
            <label>Titre de la publication *  (max 30 caractères)</label>
            <input name="title" type="text" maxlength="30" required value="<?php echo isset($doc['doc_name']) ? htmlspecialchars($doc['doc_name']) : ''; ?>"></input>
        </fieldset>
        <fieldset>
            <label>Contenu écrit *</label>
            </br>
            <textarea name="content" height="10" required><?php echo isset($doc['doc_content']) ? htmlspecialchars($doc['doc_content']) : ''; ?></textarea>
        </fieldset>
        <fieldset>
            <label>Fichier (au format PDF)</label>
            <input type="file" name="optionalfile" id="optionalfile" accept=".pdf"></input>
            <?php if (!empty($doc['doc_id']) && file_exists('../../file/' . $doc['doc_id'] . '.pdf')): ?>
                <p>Fichier actuel : <a href="../../file/<?php echo htmlspecialchars($doc['doc_id']); ?>.pdf" target="_blank"><?php echo htmlspecialchars($doc['doc_id']); ?>.pdf</a></p>
            <?php endif; ?>
        </fieldset>
        <fieldset> 
            <label>Niveau d'études *</label>
            <select name="study_level" required>
                <?php $db = new Mypdo();
                foreach($db->getSchoolLevel() as $level){
                    $selected = (isset($doc['study_level_id']) && $doc['study_level_id'] == $level['level_id']) ? ' selected' : '';
                    echo '<option value="'.htmlspecialchars($level["level_id"]).'"'.$selected.'>'.$level["level_name"].'</option>';
                } ?>
            </select>

            <label>Matière *</label>
            <select name="subject" required>
                <?php
                foreach($db->getSchoolSubject() as $subject){
                    $selected = (isset($doc['subject_id']) && $doc['subject_id'] == $subject['subject_id']) ? ' selected' : '';
                    echo '<option value="'.htmlspecialchars($subject["subject_id"]).'"'.$selected.'>'.$subject["subject_name"].'</option>';
                } ?>
            </select>

            <label>Type de document *</label>
            <select name="doc_type" required>
                <?php
                foreach($db->getDocumentType() as $type){
                    $selected = (isset($doc['doc_type_id']) && $doc['doc_type_id'] == $type['doc_type_id']) ? ' selected' : '';
                    echo '<option value="'.htmlspecialchars($type["doc_type_id"]).'"'.$selected.'>'.$type["doc_type_name"].'</option>';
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