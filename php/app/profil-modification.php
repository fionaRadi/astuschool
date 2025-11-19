<?php include 'header.php'; 
require_once '../pdo.php';
$db = new Mypdo();
?>
<section class="container">   

    <h1>Modifier le Profil</h1>
    
    <img  src="../../image/ProfilImage/<?php echo $db-> getImageByUserId($_SESSION["user_id"]);?>" alt="Profil" class="profile-pic">
    <form method="post" action="profil-modification-back.php" enctype="multipart/form-data">
        <label>
        <?php
            if(isset($_SESSION["error"])){
        ?>
            <p class="error-message" ><?php echo $_SESSION["error"]; ?></p>
        <?php
            unset($_SESSION["error"]);
            }
        ?>
        </label>
        <label>Modifier la photo de Profil
            <input type="file" name="image">
        </label>
        <label for="username">Pseudo:</label>
        <input id="username" name="username" type="text" value="<?php echo $_SESSION["username"]; ?>" required>

        <label for="email">E-mail:</label>
        <input id="email" name="email" type="email" value="<?php echo $_SESSION["email"]; ?>" required>
        <button type="submit" name="update_profile" class="btn-primary">Enregistrer les modifications</button>
    </form>
<?php include 'footer.php'; ?>