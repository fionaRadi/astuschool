<?php
try {
    $pdo = new PDO("mysql:host=iutdoua-web.univ-lyon1.fr;dbname=p2401756", "p2401756","757328");
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
