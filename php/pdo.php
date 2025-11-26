<?php
class Mypdo
{
    private $bddLink;
    private $extensions = ['jpg', 'jpeg', 'png', 'webp'];
    public function __construct()
    {
        try {
            //$this->bddLink = new PDO("mysql:host=iutdoua-web.univ-lyon1.fr;dbname=p2401756", "p2401756","757328");            
            $this->bddLink = new PDO("mysql:host=localhost;dbname=databaseastuscool;charset=utf8", "root", "");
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

    function getUserByID($id){
        $sql = "SELECT * FROM as_utilisateur WHERE id_user = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$id]);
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

    /**
     * Génère un token aléatoire, l'enregistre en base et le retourne.
     * Si l'utilisateur a déjà un token, il est écrasé par le nouveau.
     */
    function createToken($userId) {
        try {
            // 1. Générer un token aléatoire sécurisé (32 caractères hexadécimaux)
            $token = bin2hex(random_bytes(16)); 

            // 2. Préparer la requête SQL
            // ON DUPLICATE KEY UPDATE permet de mettre à jour le token si l'id_user existe déjà
            $sql = "INSERT INTO as_token (id_user, token_value, date_created) 
                    VALUES (?, ?, NOW()) 
                    ON DUPLICATE KEY UPDATE token_value = ?, date_created = NOW()";
            
            $stmt = $this->bddLink->prepare($sql);
            
            // 3. Exécuter la requête
            $stmt->execute([$userId, $token, $token]);
            // 4. Retourner le token généré (la chaîne de caractères, pas l'ID entier)
            return $token;

        } catch (PDOException $e) {
            // En cas d'erreur, on peut loguer l'erreur ou retourner false
            // error_log($e->getMessage());
            return false;
        }
    }

    /**
     * Récupère l'ID utilisateur associé à un token.
     * Retourne -1 si le token n'existe pas ou est invalide.
     */
    function getUserIdByToken($token) {
        try {
            // 1. Préparer la requête pour chercher l'user ID
            $sql = "SELECT id_user FROM as_token WHERE token_value = ? LIMIT 1";
            $stmt = $this->bddLink->prepare($sql);
            
            // 2. Exécuter avec le token reçu
            $stmt->execute([$token]);
            
            // 3. Récupérer le résultat
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result) {
                return (int) $result['id_user']; // On cast en entier pour être sûr
            } else {
                return -1; // Pas trouvé
            }

        } catch (PDOException $e) {
            return -1; // Erreur SQL
        }
    }

}
?>
