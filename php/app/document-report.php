<?php
include 'header.php';
$idDoc = $_GET['id'];
$doc = $db->getDocumentById($idDoc);
?>
<section class="panel">
    <?php if(($db -> checkReoprt($_SESSION["user_id"],$idDoc))==0){?>
    <h2>Signaler le document : <?php $doc["doc_name"]?></h2>
    <form method ="POST">
    <label>Raison du signalement *</label>
    <select name = "cause" required>
        <option>Divulgation de données personnelles (nom et prénom, adresse mail, adresse,...)</option>
        <option>Propos à caractère discriminatoire / Contenu relevant du harcèlement</option>
        <option>Document contenant de fausses informations</option>
        <option>Autre</option>
    </select>
    <label>Description du/des problème(s) *</label>
    <textarea required name = "details"></textarea>
    <button type="submit">Envoyer le signalement</button>
    </form>
    <?php }else{
        echo "<p>Vous avez déjà signalé ce document</p>";
    }?>
</section>
<?php
    if(!empty($_POST)){
        $db -> addReport($_SESSION["user_id"],$idDoc,$_POST["cause"],$_POST["details"]);
    }
?>
<?php include 'footer.php'; ?>