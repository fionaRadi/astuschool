<?php include('header.php'); 
$_SESSION["current_page"] = "reports";
if($db -> getAccountType($_SESSION["user_id"])!="admin"){
    header("Location:./index.html");}
?>
<section class = "panel">
    <h2>Signalements des utilisateurs</h2>
    <?php
    
    $rep = $db -> getReports();
    if(!empty($rep)){
        foreach($rep as $r){
            $doc = $db -> getDocumentById($r["id_doc"]);
            echo $r["id_doc"];
            echo "<a href='document-view.php?id=".$doc["id_doc"]."'><div class = 'report'>";
            echo "<h4> Nom du document : ".$doc["doc_name"]."</h4>";
            echo "<p> Raison : ".$r["cause"]."</p>";
            echo "<p> Détails : ".$r["details"]."</p>";
            echo "</div></a>";
        }
    }
    else{
        echo "<h3>Aucun signalement pour le moment.</h3>";
    }
    ?>
</section>
<?php include("footer.php")?>