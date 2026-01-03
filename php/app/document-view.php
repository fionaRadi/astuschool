<?php
include 'header.php';
require_once '../pdo.php';
?>

<section class="document-view-container" style="margin-top: 120px;">

    <?php
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $idDoc = $_GET['id'];
        $db = new Mypdo();

        $doc = $db->getDocumentById($idDoc);
        if ($doc) {
            if (isset($_SESSION['user_id'])) {
                $db->recordConsultation($_SESSION['user_id'], $idDoc);
            }
            ?>

            <article class="document-full">
                <section class="doc-header">
                    <h1><?php echo htmlspecialchars($doc['doc_name']); ?></h1>
                    <section class="doc-meta">
                        <span class="badge subject"><?php echo htmlspecialchars($doc['subject']); ?></span>
                        <span class="badge level"><?php echo htmlspecialchars($doc['study_lvl']); ?></span>
                        <span class="date">Publié le : <?php echo date("d/m/Y", strtotime($doc['date_doc'])); ?></span>
                        <a href="document-report.php?id=<?php echo htmlspecialchars($idDoc);?>"><i class = "fa-solid fa-flag" id="reportflag"></i></a>
                    </section>
                    <a href="profil.php?id=<?php echo $doc['id_user']; ?>"style="text-decoration:none; color:inherit;">
                        <p class="author">
                            <img src="../../image/ProfilImage/<?php echo $db->getImageByUserId($doc['id_user']) ?>" alt="Profil" class="profile-pic-header">
                            Par <strong><?php echo htmlspecialchars($doc['username'] ?? 'Inconnu'); ?></strong>
                        </p>
                    </a>
                </section>

                <section>
                    <p><?php echo htmlspecialchars($doc['doc_content']); ?></p>
                    <?php 
                    if (file_exists("../../file/" . $idDoc . ".pdf")) {
                        echo "<iframe src='../../file/" . $idDoc . ".pdf' width='600px' height='800px'></iframe>";
                    } 
                    ?>
                </section>
                
                <hr>
                <?php 
                    if($_SESSION['user_id'] == $doc['author'] || $db->getAccountType($_SESSION['user_id'])=="admin"){
                        ?><form method="POST"><input type="text" class="invisible" name = "suppr" value="suppr"></input><button type=submit>Supprimer le document</button></form>
                    <?php    
                        if(!empty($_POST)){
                        $db -> deleteDocument($idDoc);
                        header("Location:./documents.php");
                        }
                    }?>
                <section class="doc-actions">
                    <button onclick="history.back()">← Retour</button>
                </section>
            </article>

            <?php
        } else {
            echo "<p class='error'>Ce document n'existe pas ou a été supprimé.</p>";
        }
    } else {
        echo "<p class='error'>Aucun document sélectionné.</p>";
    }
    ?>

</section>
<?php include 'footer.php'; ?>