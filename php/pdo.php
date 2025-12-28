<?php
class Mypdo
{
    private $bddLink;
    private $extensions = ['jpg', 'jpeg', 'png', 'webp'];
    public function __construct()
    {
        try {

            //https://iutdoua-web.univ-lyon1.fr/phpmyadmin/

            //$this->bddLink = new PDO("mysql:host=iutdoua-web.univ-lyon1.fr;dbname=p2405282", "p2405282","760127");            
            $this->bddLink = new PDO("mysql:host=localhost;dbname=astuschool;charset=utf8", "root", "");
            $this->bddLink->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die('Erreur de connexion PDO : ' . $e->getMessage());
        }
    }

    function getAllowedExtensions(){
        return $this->extensions;
    }
    function getSchoolSubject(){
        $sql = "select * from as_matiere";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getSchoolLevel(){
        $sql = "select * from as_niveau_sco";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    function getDocumentType(){
        $sql = "select * from as_type_doc";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    function addConfirationCode($email){
        $code = rand(100000, 999999);
        try {
            $sql = "INSERT INTO as_user_confirmation_code (email, code, date_created) 
                    VALUES (?, ?, NOW()) 
                    ON DUPLICATE KEY UPDATE code = ?, date_created = NOW()";

            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$email, $code, $code]);
            return $code;
        }
        catch (PDOException $e) {
            var_dump($e->getMessage());
            return false;
        }
    }
    public function checkConfirmationCode($email, $code) {
        try {
            $sql = "SELECT * FROM as_user_confirmation_code WHERE email = ?";
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$email]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$result) {
                return false;
            }
            if ((string)$result['code'] === (string)$code) {

                //temporaire mais fait faire en sorte qu'au bout de 15 min y ce suppr dans la base
                /*$dateCreation = new DateTime($result['date_created']);
                $now = new DateTime();
                $interval = $now->diff($dateCreation);
                if ($interval->i > 15 || $interval->h > 0 || $interval->d > 0) {
                    return false; 
                }*/
                $delSql = "DELETE FROM as_user_confirmation_code WHERE email = ?";
                $delStmt = $this->bddLink->prepare($delSql);
                $delStmt->execute([$email]);

                return true;
            }
            return false;

        } catch (PDOException $e) {
            return false;
        }
    }
    
    function getAccountType($userid){
        $req = $this -> getBddLink() -> prepare("SELECT account_type FROM as_utilisateur WHERE id_user = ?");
        $req -> bindparam(1,$userid);
        $req -> execute();
        $res = $req -> fetch();
        return $res["account_type"];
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
            if (file_exists("../../image/ProfilImage/".$userId.".".$ext)) {
                $imagePath = "../../image/ProfilImage/".$userId.".".$ext;
                $hasImage = true;
                break;
            }
        }
        if (!$hasImage) {
            $imagePath = "../../image/ProfilImage/profil.png";
        }
        return $imagePath;
    }

    function getNbFriendByUserId($userId){
        $sql = "SELECT COUNT(*) FROM as_amitie where id_user1 = ? OR id_user2 = ?;";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchColumn();
    }

    function areFriends($id1, $id2) {
    $sql = "SELECT COUNT(*) FROM as_amitie 
            WHERE (id_user1 = ? AND id_user2 = ?) 
            OR (id_user1 = ? AND id_user2 = ?)";
            
    $stmt = $this->bddLink->prepare($sql);
    $stmt->execute([$id1, $id2, $id2, $id1]);
    return $stmt->fetchColumn() > 0;
}

    function getNbSharedDocumentsByUserId($userId){
        $sql = "SELECT COUNT(*) FROM as_doc where author = ?;";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }


    function getCoordonnees($bddLink){
        $sql = "SELECT longitude, latitude, nom FROM as_bibliotheque";
        $res = $bddLink->query($sql);
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }


    function getBddLink(){
        return $this->bddLink;
    }
    function getConversations($id){
        $req = $this -> bddLink -> prepare("SELECT DISTINCT id_author FROM as_message WHERE id_dest=? ORDER BY date_message DESC");
        $req -> bindparam(1, $id);
        $req -> execute();
        $res = $req->fetchAll();
        return $res; 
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

    function createToken($userId) {
        try {
            $token = bin2hex(random_bytes(16)); 
            $sql = "INSERT INTO as_token (id_user, token_value, date_created) 
                    VALUES (?, ?, NOW()) 
                    ON DUPLICATE KEY UPDATE token_value = ?, date_created = NOW()";
            
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$userId, $token, $token]);
            return $token;
        } catch (PDOException $e) {
            return false;
        }
    }

    function getUserIdByToken($token) {
        try {
            $sql = "SELECT id_user FROM as_token WHERE token_value = ? LIMIT 1";
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$token]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result) {

                $dateCreation = new DateTime($result['date_created']);
                $now = new DateTime();
                $interval = $now->diff($dateCreation);
                if ($interval->i > 15 || $interval->h > 0 || $interval->d > 0) {
                    return false; 
                }
                return (int) $result['id_user'];
            } else {
                return -1;
            }
        } catch (PDOException $e) {
            return -1;
        }
    }
    function checkPseudoExists($username){
        $sql = "SELECT COUNT(*) FROM as_utilisateur WHERE username = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$username]);
        $count = $stmt->fetchColumn();
        return $count > 0;
    }

    function filterDocument($filtreAuthor = null, $filtreEtudes = null, $filtreChap = null, $filtreCategorie = null, $filtreTitre = null, $filtreContenu = null, $filtreDate = null, $filtreType = null){
        // Préparation de la requête documents
        $query = "
            SELECT *
            FROM as_doc d 
            join as_utilisateur as u on d.author = u.id_user
            JOIN as_matiere ON d.subject = as_matiere.id_matiere 
            JOIN as_niveau_sco ON d.study_lvl = as_niveau_sco.id_niveau 
            LEFT JOIN as_type_doc ON d.type_doc = as_type_doc.id_type_doc
            WHERE 1=1
        ";

        $params = [];

        if ($filtreAuthor) {
            $query .= " AND d.author LIKE :author";
            $params['author'] = "%" . $filtreAuthor . "%";
        }

        if ($filtreTitre) {
            $query .= " AND d.doc_name LIKE :doc_name";
            $params['doc_name'] = "%" . $filtreTitre . "%";
        }

        if ($filtreContenu) {
            $query .= " AND d.doc_content LIKE :doc_content";
            $params['doc_content'] = "%" . $filtreContenu . "%";
        }

        if ($filtreCategorie) {
            $query .= " AND as_matiere.nom_matiere LIKE :categorie";
            $params['categorie'] = "%" . $filtreCategorie . "%";
        }

        if ($filtreEtudes) {
            $query .= " AND as_niveau_sco.nom_niveau LIKE :study_lvl";
            $params['study_lvl'] = "%" . $filtreEtudes . "%";
        }
        if ($filtreChap) {
            $query .= " AND d.subject LIKE :subject";
            $params['subject'] = "%" . $filtreChap . "%";
        }
        if ($filtreType) {
            $query .= " AND as_type_doc.nom_type_doc LIKE :type_doc";
            $params['type_doc'] = "%" . $filtreType . "%";
        }
        try {     
            $query .= " ORDER by date_doc desc";
            $stmt = $this->bddLink->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('DB error in filterDocument: ' . $e->getMessage());
            return [];
        }
    }


    public function addDocument($name, $authorId, $studyLvl, $subject, $content, $typeDoc) {
        try {
            $sql = "INSERT INTO as_doc (doc_name, author, study_lvl, subject, doc_content, type_doc) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->bddLink->prepare($sql);
            
            $success = $stmt->execute([
                $name, 
                $authorId, 
                $studyLvl, 
                $subject,
                $content,
                $typeDoc
            ]);

            if ($success) {
                $idDoc = $this->bddLink->lastInsertId();
                return $idDoc;
            } else {
                return false;
            }

        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage(); 
            return false;
        }
    }

    function deleteDocument($id){
        $req = $this -> getBddLink() -> prepare("DELETE FROM as_a_consulte WHERE id_doc = ?");
        $req -> bindparam(1,$id);
        $req -> execute();
        $req = $this -> getBddLink() -> prepare("DELETE FROM as_doc WHERE id_doc = ?");
        $req -> bindparam(1,$id);
        $req -> execute();
        if(file_exists("../../file/".$id.".pdf")){
        unlink("../../file/".$id.".pdf");}
    }

    function getDocumentById($idDoc) {
        try {
            $sql = "SELECT *
                    FROM as_doc 
                    LEFT JOIN as_utilisateur ON as_doc.author = as_utilisateur.id_user 
                    LEFT JOIN as_matiere ON as_doc.subject = as_matiere.id_matiere 
                    LEFT JOIN as_niveau_sco ON as_doc.study_lvl = as_niveau_sco.id_niveau 
                    LEFT JOIN as_type_doc ON as_doc.type_doc = as_type_doc.id_type_doc
                    WHERE id_doc = ?";
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$idDoc]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    function getDocumentsByUserId($user_id) {
        try {
            $sql = "SELECT *
                    FROM as_doc 
                    LEFT JOIN as_utilisateur ON as_doc.author = as_utilisateur.id_user 
                    LEFT JOIN as_matiere ON as_doc.subject = as_matiere.id_matiere 
                    LEFT JOIN as_niveau_sco ON as_doc.study_lvl = as_niveau_sco.id_niveau 
                    LEFT JOIN as_type_doc ON as_doc.type_doc = as_type_doc.id_type_doc
                    WHERE as_doc.author = ?
                    order by date_doc desc";
                    
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$user_id]);
            return $stmt->fetchALL(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return false;
        }
    }

    function recentDocument($userId) {
        try {
            $sql = "select * from as_a_consulte 
            join as_doc on as_a_consulte.id_doc = as_doc.id_doc 
            join as_utilisateur on as_doc.author = as_utilisateur.id_user
            LEFT JOIN as_matiere ON as_doc.subject = as_matiere.id_matiere 
            LEFT JOIN as_niveau_sco ON as_doc.study_lvl = as_niveau_sco.id_niveau 
            LEFT JOIN as_type_doc ON as_doc.type_doc = as_type_doc.id_type_doc
            where as_a_consulte.id_user = ? 
            order by date_consult desc";

            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$userId]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return false;
        }
    }

    function recordConsultation($idUser, $idDoc) {
        try {
            $sqlDelete = "DELETE FROM as_a_consulte WHERE id_user = ? AND id_doc = ?";
            $stmtDelete = $this->bddLink->prepare($sqlDelete);
            $stmtDelete->execute([$idUser, $idDoc]);

            $sqlInsert = "INSERT INTO as_a_consulte (id_user, id_doc, date_consult) VALUES (?, ?, NOW())";
            $stmtInsert = $this->bddLink->prepare($sqlInsert);
            $stmtInsert->execute([$idUser, $idDoc]);

            $sqlCount = "SELECT COUNT(*) FROM as_a_consulte WHERE id_user = ?";
            $stmtCount = $this->bddLink->prepare($sqlCount);
            $stmtCount->execute([$idUser]);
            $nbConsultations = $stmtCount->fetchColumn();

            if ($nbConsultations > 6) {
                $sqlClean = "DELETE FROM as_a_consulte 
                            WHERE id_user = ? 
                            ORDER BY date_consult ASC 
                            LIMIT 1";
                $stmtClean = $this->bddLink->prepare($sqlClean);
                $stmtClean->execute([$idUser]);
            }

            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    function addFriendRequest($id1, $id2){
        try {
            $sql = "INSERT INTO as_demande_ami (id_demandeur, id_receveur) VALUES (?, ?)";
            $stmt = $this->bddLink->prepare($sql);
            return $stmt->execute([$id1, $id2]);
        } catch (PDOException $e) {
            return false;
        }
    }
    function isFriendRequest($id1, $id2){
        // 1: id1 a envoyé à id2
        $sql = "SELECT COUNT(*) FROM as_demande_ami WHERE id_demandeur = ? AND id_receveur = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$id1, $id2]);
        if ($stmt->fetchColumn() > 0) return 1;

        // 2: id2 a envoyé à id1
        $sql = "SELECT COUNT(*) FROM as_demande_ami WHERE id_demandeur = ? AND id_receveur = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$id2, $id1]);
        if ($stmt->fetchColumn() > 0) return 2;

        return 0;
    }
    function deleteFriendRequest($id1, $id2){
        try {
            $sql = "DELETE FROM as_demande_ami WHERE id_demandeur = ? AND id_receveur = ?";
            $stmt = $this->bddLink->prepare($sql);
            return $stmt->execute([$id1, $id2]);
        } catch (PDOException $e) {
            return false;
        }
    }
    function deleteFriend($id1, $id2){
        try {
            $sql = "DELETE FROM as_amitie WHERE (id_user1 = ? AND id_user2 = ?) OR (id_user1 = ? AND id_user2 = ?)";
            $stmt = $this->bddLink->prepare($sql);
            return $stmt->execute([$id1, $id2, $id2, $id1]);
        } catch (PDOException $e) {
            return false;
        }
    }
    function acceptFriendRequest($id1, $id2){
        try {
            $this->bddLink->beginTransaction();
            $sqlDel = "DELETE FROM as_demande_ami WHERE id_demandeur = ? AND id_receveur = ?";
            $this->bddLink->prepare($sqlDel)->execute([$id1, $id2]);
            $sqlAdd = "INSERT INTO as_amitie (id_user1, id_user2) VALUES (?, ?)";
            $this->bddLink->prepare($sqlAdd)->execute([$id1, $id2]);
            return $this->bddLink->commit();
        } catch (PDOException $e) {
            $this->bddLink->rollBack();
            return false;
        }
    }

    function getNotificationByUserId($id_user){
        try {
            $sql = "SELECT *
                    FROM as_notification 
                    LEFT JOIN as_utilisateur ON as_notification.utilisateur_demandeur = as_utilisateur.id_user 
                    WHERE utilisateur_receveur = ?
                    order by date_notification desc";
                    
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$id_user]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return false;
        }
    }

    function addNotification ($id_user_sender, $id_user_receiver, $link, $description){
        $sqlDelete = "DELETE FROM as_notification WHERE utilisateur_demandeur = ? AND utilisateur_receveur = ? AND description_notification = ?";
        $stmtDelete = $this->bddLink->prepare($sqlDelete);
        $stmtDelete->execute([$id_user_sender, $id_user_receiver, $description]);

        $sql = "INSERT INTO as_notification (utilisateur_demandeur, utilisateur_receveur, lien_notification, description_notification, vu_notification) 
                VALUES (?, ?, ?, ?, False)";
        $stmt = $this->bddLink->prepare($sql);
        return $stmt->execute([$id_user_sender, $id_user_receiver, $link, $description]);
    }

    function markNotificationAsRead($id_notification){
        $sql = "UPDATE as_notification SET vu_notification = TRUE WHERE id_notification = ?";
        $stmt = $this->bddLink->prepare($sql);
        return $stmt->execute([$id_notification]);
    }

    function addMessage($content, $authorId, $destId){
        $sql = "INSERT INTO as_message(msg_content,id_author,id_dest,msg_vu) VALUES (?,?,?,0)";
        $stmt = $this->bddLink->prepare($sql);
        return $stmt->execute([$content, $authorId, $destId]);
    }
}
