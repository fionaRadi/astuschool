<?php include_once 'header.php'; 

    $db = new Mypdo();
    
    //$Documents = $db->recentDocument($_SESSION['user_id']);
    $Documents = $db->getDocumentsByUserId($_SESSION['user_id']);
    
    
    
    echo '<section class="panel"><h2>Mes documents</h2>
    <a href = "newDocument.php">
        <button> Créer un nouveau document</button>
    <a>';
    include 'presentationDocuments.php';
    ?>
    </section>
    
<?php
include 'footer.php'; 
?>