<?php include_once 'header.php'; 

    $db = new Mypdo();
    
    //$Documents = $db->recentDocument($_SESSION['user_id']);
    $Documents = $db->getDocumentsByUserId($_SESSION['user_id']);
    echo '<h3>mes document</h3>';
    include 'presentationDocuments.php';
    ?>
    <a href = "newDocument.php">
        <button> cree un nouveau document</button>
    <a>
<?php
include 'footer.php'; 