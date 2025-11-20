<?php
class Mypdo
{
    private $bddLink;
    private $extensions = ['jpg', 'jpeg', 'png', 'webp'];
    public function __construct()
    {
        try {
            //$this->bddLink = new PDO("mysql:host=iutdoua-web.univ-lyon1.fr;dbname=p2401756", "p2401756","757328");            
            $this->bddLink = new PDO("mysql:host=localhost;dbname=astuschool;charset=utf8", "root", "");
            $this->bddLink->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die('Erreur de connexion PDO : ' . $e->getMessage());
        }
    }

    function getAllowedExtensions(){
        return $this->extensions;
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

    function deleteImageByUserId($userId){
        foreach ($this->extensions as $ext) {
            if (file_exists("../../image/ProfilImage/".$_SESSION["user_id"].".".$ext)) {
                $imagePath = "../../image/ProfilImage/".$_SESSION["user_id"].".".$ext;
                unlink($imagePath);
            }
        }
    }


    function getImageByUserId($userId){
        $hasImage = false;

        foreach ($this->extensions as $ext) {
            if (file_exists("../../image/ProfilImage/".$_SESSION["user_id"].".".$ext)) {
                $imagePath = "../../image/ProfilImage/".$_SESSION["user_id"].".".$ext;
                $hasImage = true;
                break;
            }
        }
        if (!$hasImage) {
            $imagePath = "../../image/ProfilImage/profil.png";
        }
        return $imagePath;
    }

    function getNbConnectionByUserId($userId){
        $sql = "SELECT COUNT(*) FROM as_amitie where id_user1 = ? OR id_user2 = ?;";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchColumn();//renvoi le nombre de connexions
    }

    function getNbSharedDocumentsByUserId($userId){
        $sql = "SELECT COUNT(*) FROM as_doc where author = ?;";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchColumn(); //renvoi le nombre de doc partager
    }


    function getCoordonnees($bddLink){
        $sql = "SELECT longitude, latitude, nom FROM as_bibliotheque";
        $res = $bddLink->query($sql);
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }


    function getBddLink(){
        return $this->bddLink;
    }

    function getMessages(){
        $id_author = $_GET["destination"];
        $id_user = $this -> getUserByEmail($_SESSION["email"])["id_user"];
        $req = $this -> getBddLink() -> prepare("SELECT * FROM as_message WHERE (id_dest=? AND id_author = ?) OR (id_dest=? AND id_author = ?) ORDER BY date_message ASC");
        $req -> bindparam(1, $id_user);
        $req -> bindparam(2, $id_author);
        $req -> bindparam(4, $id_user);
        $req -> bindparam(3, $id_author);
        $req -> execute();
        $messages = $req->fetchAll();
        foreach($messages as $row){
            if($row["id_author"]==$id_author){
                echo "<p class = msg_1 >".$row["msg_content"]."</p></br>";
            }
            else{
                echo "<p class = msg_2 >".$row["msg_content"]."</p></br>";
            }
        }
    }
}
?>
