<?php
class Mypdo
{
    private $bddLink;
    public function __construct()
    {
        try {
            $this->bddLink = new PDO("mysql:host=localhost;dbname=astuschool", "root","");
            //$this->bddLink = new PDO("mysql:host=iutdoua-web.univ-lyon1.fr;dbname=p2410537", "p2410537", "765029");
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

    function resetPassword($email, $password){
        $newPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE as_utilisateur SET password = ? WHERE email = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$newPassword, $email]);
        return $stmt;
    }

    function changeUserName($userId, $username){
        $res = $this->bddLink->prepare("UPDATE as_utilisateur SET username = ? WHERE ? = id_user");
        $res->execute([$username, $userId]);
        return $res;
    }

    function changeUserEmail($userId, $email){
        $res = $this->bddLink->prepare("UPDATE as_utilisateur SET email = ? WHERE ? = id_user");
        $res->execute([$email, $userId]);
        return $res;

    }

    function getImageByUserId($userId){
        return "profil.png"; //renvoi le nom de la photo de profil
    }

    function getNbConnectionByUserId($userId){
        return 127; //renvoi le nombre de connexions
    }

    function getNbSharedDocumentsByUserId($userId){
        return 15; //renvoi le nombre de doc partager
    }


    function getCoordonnees($bddLink){
        $sql = "SELECT longitude, latitude, nom FROM as_bibliotheque";
        $res = $bddLink->query($sql);
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }


    function getBddLink(){
        return $this->bddLink;
    }

}
?>