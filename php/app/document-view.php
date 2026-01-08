<?php
include 'header.php';
require_once '../pdo.php';
?>

<section class="document-view-container">

    <?php
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $docId = $_GET['id'];
        $db = new Mypdo();

        $doc = $db->getDocumentById($docId);
        if ($doc) {
            if (isset($_SESSION['user_id'])) {
                $db->recordConsultation($_SESSION['user_id'], $docId);
            }
            ?>

            <article class="document-full">
                <section class="doc-header">
                    <h1><?php echo htmlspecialchars($doc['doc_name']); ?></h1>

                    <section class="doc-meta">
                        <span class="badge subject"><?php echo htmlspecialchars($doc['level_name']); ?></span>
                        <span class="badge level"><?php echo htmlspecialchars($doc['subject_name']); ?></span>
                        <span class="badge type"><?php echo htmlspecialchars($doc['doc_type_name'] ?? ''); ?></span>
                        <span class="date">Publié le : <?php echo date("d/m/Y", strtotime($doc['doc_date'])); ?></span>
                        <a href="document-report.php?id=<?php echo htmlspecialchars($docId);?>"><i class = "fa-solid fa-flag" id="reportflag"></i></a>
                    </section>
                    <a href="profil.php?id=<?php echo $doc['user_id']; ?>" class="no-style-link">
                        <p class="author">
                            <img src="../../image/ProfilImage/<?php echo $db->getImageByUserId($doc['user_id']) ?>" alt="Profil" class="profile-pic-header">
                            Par <strong><?php echo htmlspecialchars($doc['username'] ?? 'Inconnu'); ?></strong>
                        </p>
                    </a>
                </section>

                <section>
                    <p><?php echo nl2br(htmlspecialchars($doc['doc_content'])); ?></p>
                    <?php 
                    if (file_exists("../../file/" . $docId . ".pdf")) {
                        echo "<iframe src='../../file/" . $docId . ".pdf' width='600px' height='800px'></iframe>";
                    } 
                    ?>
                </section>
                
                <hr>
                <?php 
                    if($_SESSION['user_id'] == $doc['author_id'] || $db->getAccountType($_SESSION['user_id'])=="admin"){
                        ?>
                        <form method="POST">
                            <input type="text" class="invisible" name="action" value="suppr"><button type="submit">🗑️ Supprimer le document</button>
                        </form>
                        <form method="POST">
                            <input type="text" class="invisible" name="action" value="modif"><button type="submit">✏️ Modifier le document</button>
                        </form>
                    <?php    
                        if(!empty($_POST)){
                            if($_POST['action'] == "suppr"){
                            
                                $db -> deleteDocument($docId);
                                header("Location:./documents.php");
                            }
                            if($_POST['action'] == "modif"){
                                header("Location:./modifDoc.php");
                            }
                        }
                    }
                    ?>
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