<?php
require '../config.php';
class Mypdo
{
    private $bddLink;
    public function __construct()
    {
        try {
            $this->bddLink = new PDO("mysql:host=iutdoua-web.univ-lyon1.fr;dbname=p2401756", "p2401756","757328");
            $this->bddLink->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die('Erreur de connexion PDO : ' . $e->getMessage());
        }
    }

    function getUserByEmail($email){
        $sql = "SELECT * FROM as_utilisateur WHERE email = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user;
    }

    function addUser($username, $email, $password, $account_type){
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO as_utilisateur (username, email, password, account_type) VALUES (?, ?, ?, ?)";
        $stmt = $this->bddLink->prepare($sql);
        return $stmt->execute([$username, $email, $password, $account_type]);
    }

    function resetPassword($password){
        $newPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE as_utilisateur SET password = ? WHERE email = ?";
        $stmt = $this->bddLink->prepare($sql);
        return $stmt->execute([$newPassword, $email]);
    }

    function getImageByUserId($UserId){
        //renvoi la photo de profil
    }

}
?>