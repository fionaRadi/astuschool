<?php
class Mypdo
{
    private $bddLink;
    public function __construct()
    {
        try {
            //$this->bddLink = new PDO("mysql:host=localhost;dbname=astuschool", "root","");
            $this->bddLink = new PDO("mysql:host=iutdoua-web.univ-lyon1.fr;dbname=p2401756", "p2401756", "757328");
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

    function changeUserName($UserId, $username){
        //change le pseudo de l'utilisateur a partir de l'user ID
    }

    function changeUserEmail($UserId, $email){
        //change le mail de l'utilisateur a partir de l'user ID
    }

    function getImageByUserId($UserId){
        return "profil.png"; //renvoi le nom de la photo de profil
    }

    function getNbConnectionByUserId($UserId){
        return 127; //renvoi le nombre de connexions
    }

    function getNbSharedDocumentsByUserId($UserId){
        return 15; //renvoi le nombre de doc partager
    }


    function getCoordonnees($bddLink){
        $sql = "SELECT longitude, latitude FROM as_bibliotheque";
        $res = $bddLink->query($sql);
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }


    function getBddLink(){
        return $this->bddLink;
    }

}
?>