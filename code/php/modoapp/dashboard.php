<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}
echo "Bienvenue au modo, " . $_SESSION["username"] . "   ". $_SESSION["status"];
?>
<a href="../logout.php">Déconnexion</a>
