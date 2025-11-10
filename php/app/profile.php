<?php include 'header.php'; 
require_once '../pdo.php';
$db = new Mypdo();
?>

<h1>Profil</h1>
<img src="../../image/"<?php echo $db->getImageByUserId($_SESSION["user_id"])?> />


<a href="../logout.php">Déconnexion</a>
<?php include 'footer.php'; ?>