<?php
class Mypdo
{
    private $bddLink;
    private $extensions = ['jpg', 'jpeg', 'png', 'webp'];

    // ---------------------------------------------------------
    // CONNECTION & CONFIGURATION
    // ---------------------------------------------------------

    // Constructor: Establishes the PDO connection to the database
    public function __construct()
    {
        try {
            //$this->bddLink = new PDO("mysql:host=localhost;dbname=astuschool;charset=utf8", "root", "");
            $this->bddLink = new PDO("mysql:host=localhost;dbname=astuschool;charset=utf8", "astuschool", "astuschool");
            $this->bddLink->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die('Erreur de connexion PDO : ' . $e->getMessage());
        }
    }

    // Returns the PDO connection object
    function getBddLink(){
        return $this->bddLink;
    }

    // Returns the list of allowed file extensions
    function getAllowedExtensions(){
        return $this->extensions;
    }

    // ---------------------------------------------------------
    // USER MANAGEMENT
    // ---------------------------------------------------------

    // Retrieves a user by their email address
    function getUserByEmail($email){
        $sql = "SELECT * FROM as_user WHERE email = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user;
    }

    // Retrieves a user by their ID
    function getUserByID($id){
        $sql = "SELECT * FROM as_user WHERE user_id = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user;
    }
    function modifDocument($id,$title, $study_level, $subject, $content, $doc_type){
        $stmt = $this->bddLink->prepare("UPDATE as_document SET doc_name= ?,study_level_id=?,subject_id=?,doc_content=?,doc_type_id=? WHERE doc_id = ?");
        $stmt->execute([$title,$study_level,$subject,$content,$doc_type,$id]);
    }
    // Retrieves all users excluding the one with the specific email
    function getUsersExcludingEmail($email){
        $sql = "SELECT * FROM as_user WHERE email NOT LIKE ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Search users by name with friend status (1 if friend, 0 otherwise)
    function searchUsersWithStatus($term, $currentUserId){
        $term = "%" . $term . "%";
        $sql = "SELECT u.user_id, u.username, 
                CASE WHEN EXISTS (
                    SELECT 1 FROM as_friendship f 
                    WHERE (f.user_id_1 = u.user_id AND f.user_id_2 = ?) 
                       OR (f.user_id_1 = ? AND f.user_id_2 = u.user_id)
                ) THEN 1 ELSE 0 END as is_friend
                FROM as_user u 
                WHERE u.username LIKE ? AND u.user_id != ?
                ORDER BY is_friend DESC, u.username ASC";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$currentUserId, $currentUserId, $term, $currentUserId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Registers a new user in the database
    function addUser($username, $email, $password, $account_type){
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO as_user (username, email, password, account_type, new_account) VALUES (?, ?, ?, ?, 1)";
        $stmt = $this->bddLink->prepare($sql);
        return $stmt->execute([$username, $email, $password, $account_type]);
    }

    // Checks if a username already exists
    function checkPseudoExists($username){
        $sql = "SELECT COUNT(*) FROM as_user WHERE username = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$username]);
        $count = $stmt->fetchColumn();
        return $count > 0;
    }

    // Retrieves the account type (e.g., admin, user) of a user
    function getAccountType($userid){
        $req = $this -> getBddLink() -> prepare("SELECT account_type FROM as_user WHERE user_id = ?");
        $req -> bindparam(1,$userid);
        $req -> execute();
        $res = $req -> fetch();
        return $res["account_type"];
    }

    // Updates the password for a user
    function resetPassword($email, $password){
        $newPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE as_user SET password = ? WHERE email = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$newPassword, $email]);
        return $stmt;
    }

    // Updates the username of a user
    function changeUserName($userId, $username){
        $res = $this->bddLink->prepare("UPDATE as_user SET username = ? WHERE ? = user_id");
        $res->execute([$username, $userId]);
        return $res;
    }

    // Updates the email address of a user
    function changeUserEmail($userId, $email){
        $res = $this->bddLink->prepare("UPDATE as_user SET email = ? WHERE ? = user_id");
        $res->execute([$email, $userId]);
        return $res;

    }

    // Deletes the profile image of a user
    function deleteImageByUserId($userId){
        foreach ($this->extensions as $ext) {
            if (file_exists("../../image/ProfilImage/".$_SESSION["user_id"].".".$ext)) {
                $imagePath = "../../image/ProfilImage/".$_SESSION["user_id"].".".$ext;
                unlink($imagePath);
            }
        }
    }
    
    // Retrieves the path to the user's profile image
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

    function setNotNewAccount($userId){
        $sql = "UPDATE as_user SET new_account = 0 WHERE user_id = ?";
        $stmt = $this->bddLink->prepare($sql); 
        $stmt->execute([$userId]);
        return $stmt;
    }  

    // ---------------------------------------------------------
    // AUTHENTICATION & SECURITY
    // ---------------------------------------------------------

    // Generates and stores a confirmation code for email verification
    function addConfirationCode($email){
        $code = rand(100000, 999999);
        try {
            $sql = "INSERT INTO as_user_confirmation_code (email, code, created_at) 
                    VALUES (?, ?, NOW()) 
                    ON DUPLICATE KEY UPDATE code = ?, created_at = NOW()";

            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$email, $code, $code]);
            return $code;
        }
        catch (PDOException $e) {
            var_dump($e->getMessage());
            return false;
        }
    }

    // Verifies if the provided confirmation code is valid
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
                /*$dateCreation = new DateTime($result['created_at']);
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
    
    // Creates a security token for password reset or other actions
    function createToken($userId) {
        try {
            $token = bin2hex(random_bytes(16)); 
            $sql = "INSERT INTO as_token (user_id, token_value, created_at) 
                    VALUES (?, ?, NOW()) 
                    ON DUPLICATE KEY UPDATE token_value = ?, created_at = NOW()";
            
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$userId, $token, $token]);
            return $token;
        } catch (PDOException $e) {
            return false;
        }
    }

    // Retrieves the user ID associated with a valid token
    function getUserIdByToken($token) {
        try {
            $sql = "SELECT user_id FROM as_token WHERE token_value = ? LIMIT 1";
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$token]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result) {

                $dateCreation = new DateTime($result['created_at']);
                $now = new DateTime();
                $interval = $now->diff($dateCreation);
                if ($interval->i > 15 || $interval->h > 0 || $interval->d > 0) {
                    return false; 
                }
                return (int) $result['user_id'];
            } else {
                return -1;
            }
        } catch (PDOException $e) {
            return -1;
        }
    }

    // ---------------------------------------------------------
    // RESOURCES (SUBJECTS, LEVELS, TYPES)
    // ---------------------------------------------------------

    // Retrieves the list of school subjects
    function getSchoolSubject(){
        $sql = "select * from as_subject";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Retrieves the list of school levels
    function getSchoolLevel(){
        $sql = "select * from as_school_level";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Retrieves the list of document types
    function getDocumentType(){
        $sql = "select * from as_doc_type";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } 

    // ---------------------------------------------------------
    // DOCUMENT MANAGEMENT
    // ---------------------------------------------------------

    // Adds a new document to the database
    public function addDocument($name, $authorId, $studyLvl, $subject, $content, $docType) {
        try {
            $sql = "INSERT INTO as_document (doc_name, author_id, study_level_id, subject_id, doc_content, doc_type_id) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->bddLink->prepare($sql);
            
            $success = $stmt->execute([
                $name, 
                $authorId, 
                $studyLvl, 
                $subject,
                $content,
                $docType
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

    // Retrieves a document by its ID
    function getDocumentById($docId) {
        try {
            $sql = "SELECT *
                    FROM as_document 
                    LEFT JOIN as_user ON as_document.author_id = as_user.user_id 
                    LEFT JOIN as_subject ON as_document.subject_id = as_subject.subject_id 
                    LEFT JOIN as_school_level ON as_document.study_level_id = as_school_level.level_id 
                    LEFT JOIN as_doc_type ON as_document.doc_type_id = as_doc_type.doc_type_id
                    WHERE doc_id = ?";
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$docId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Retrieves all documents uploaded by a specific user
    function getDocumentsByUserId($user_id) {
        try {
            $sql = "SELECT *
                    FROM as_document 
                    LEFT JOIN as_user ON as_document.author_id = as_user.user_id 
                    LEFT JOIN as_subject ON as_document.subject_id = as_subject.subject_id 
                    LEFT JOIN as_school_level ON as_document.study_level_id = as_school_level.level_id 
                    LEFT JOIN as_doc_type ON as_document.doc_type_id = as_doc_type.doc_type_id
                    WHERE as_document.author_id = ?
                    order by doc_date desc";
                    
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$user_id]);
            return $stmt->fetchALL(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return false;
        }
    }

    // Filters documents based on various criteria
    function filterDocument($filterAuthor = null, $filterLevel = null, $filterChapter = null, $filterSubject = null, $filterTitle = null, $filterContent = null, $filterDate = null, $filterType = null){
        // Préparation de la requête documents
        $query = "
            SELECT *
            FROM as_document d 
            join as_user as u on d.author_id = u.user_id
            JOIN as_subject ON d.subject_id = as_subject.subject_id 
            JOIN as_school_level ON d.study_level_id = as_school_level.level_id 
            LEFT JOIN as_doc_type ON d.doc_type_id = as_doc_type.doc_type_id
            WHERE 1=1
        ";

        $params = [];

        if ($filterAuthor) {
            $query .= " AND d.author_id LIKE :author";
            $params['author'] = "%" . $filterAuthor . "%";
        }

        if ($filterTitle) {
            $query .= " AND d.doc_name LIKE :doc_name";
            $params['doc_name'] = "%" . $filterTitle . "%";
        }

        if ($filterContent) {
            $query .= " AND d.doc_content LIKE :doc_content";
            $params['doc_content'] = "%" . $filterContent . "%";
        }

        if ($filterSubject) {
            $query .= " AND as_subject.subject_name LIKE :categorie";
            $params['categorie'] = "%" . $filterSubject . "%";
        }

        if ($filterLevel) {
            $query .= " AND as_school_level.level_name LIKE :study_lvl";
            $params['study_lvl'] = "%" . $filterLevel . "%";
        }
        if ($filterChapter) {
            $query .= " AND d.subject_id LIKE :subject";
            $params['subject'] = "%" . $filterChapter . "%";
        }
        if ($filterType) {
            $query .= " AND as_doc_type.doc_type_name LIKE :type_doc";
            $params['type_doc'] = "%" . $filterType . "%";
        }
        try {     
            $query .= " ORDER by doc_date desc";
            $stmt = $this->bddLink->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('DB error in filterDocument: ' . $e->getMessage());
            return [];
        }
    }

    // Deletes a document and its associated files/data
    function deleteDocument($id){
        $req = $this -> getBddLink() -> prepare("DELETE FROM as_consulted WHERE doc_id = ?");
        $req -> bindparam(1,$id);
        $req -> execute();
        $req = $this -> getBddLink() -> prepare("DELETE FROM as_report WHERE id_doc = ?");
        $req -> bindparam(1,$id);
        $req -> execute();
        $req = $this -> getBddLink() -> prepare("DELETE FROM as_document WHERE doc_id = ?");
        $req -> bindparam(1,$id);
        $req -> execute();
        if(file_exists("../../file/".$id.".pdf")){
        unlink("../../file/".$id.".pdf");}
    }

    // ---------------------------------------------------------
    // CONSULTATIONS & HISTORY
    // ---------------------------------------------------------

    // Retrieves documents recently consulted by a user
    function recentDocument($userId) {
        try {
            $sql = "select * from as_consulted 
            join as_document on as_consulted.doc_id = as_document.doc_id 
            join as_user on as_document.author_id = as_user.user_id
            LEFT JOIN as_subject ON as_document.subject_id = as_subject.subject_id 
            LEFT JOIN as_school_level ON as_document.study_level_id = as_school_level.level_id 
            LEFT JOIN as_doc_type ON as_document.doc_type_id = as_doc_type.doc_type_id
            where as_consulted.user_id = ? 
            order by consult_date desc";

            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$userId]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return false;
        }
    }

    // Records a document consultation and manages history limit
    function recordConsultation($userId, $docId) {
        try {
            $sqlDelete = "DELETE FROM as_consulted WHERE user_id = ? AND doc_id = ?";
            $stmtDelete = $this->bddLink->prepare($sqlDelete);
            $stmtDelete->execute([$userId, $docId]);

            $sqlInsert = "INSERT INTO as_consulted (user_id, doc_id, consult_date) VALUES (?, ?, NOW())";
            $stmtInsert = $this->bddLink->prepare($sqlInsert);
            $stmtInsert->execute([$userId, $docId]);

            $sqlCount = "SELECT COUNT(*) FROM as_consulted WHERE user_id = ?";
            $stmtCount = $this->bddLink->prepare($sqlCount);
            $stmtCount->execute([$userId]);
            $nbConsultations = $stmtCount->fetchColumn();

            if ($nbConsultations > 6) {
                $sqlClean = "DELETE FROM as_consulted 
                            WHERE user_id = ? 
                            ORDER BY consult_date ASC 
                            LIMIT 1";
                $stmtClean = $this->bddLink->prepare($sqlClean);
                $stmtClean->execute([$userId]);
            }

            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    // ---------------------------------------------------------
    // SOCIAL (FRIENDS)
    // ---------------------------------------------------------

    // Sends a friend request
    function addFriendRequest($id1, $id2){
        try {
            $sql = "INSERT INTO as_friend_request (requester_id, receiver_id) VALUES (?, ?)";
            $stmt = $this->bddLink->prepare($sql);
            return $stmt->execute([$id1, $id2]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Checks the status of a friend request (sent, received, or none)
    function isFriendRequest($id1, $id2){
        // 1: id1 a envoyé à id2
        $sql = "SELECT COUNT(*) FROM as_friend_request WHERE requester_id = ? AND receiver_id = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$id1, $id2]);
        if ($stmt->fetchColumn() > 0) return 1;

        // 2: id2 a envoyé à id1
        $sql = "SELECT COUNT(*) FROM as_friend_request WHERE requester_id = ? AND receiver_id = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$id2, $id1]);
        if ($stmt->fetchColumn() > 0) return 2;

        return 0;
    }

    // Deletes a friend request
    function deleteFriendRequest($id1, $id2){
        try {
            $sql = "DELETE FROM as_friend_request WHERE requester_id = ? AND receiver_id = ?";
            $stmt = $this->bddLink->prepare($sql);
            return $stmt->execute([$id1, $id2]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Accepts a friend request and creates the friendship
    function acceptFriendRequest($id1, $id2){
        try {
            $this->bddLink->beginTransaction();
            $sqlDel = "DELETE FROM as_friend_request WHERE requester_id = ? AND receiver_id = ?";
            $this->bddLink->prepare($sqlDel)->execute([$id1, $id2]);
            $sqlAdd = "INSERT INTO as_friendship (user_id_1, user_id_2) VALUES (?, ?)";
            $this->bddLink->prepare($sqlAdd)->execute([$id1, $id2]);
            return $this->bddLink->commit();
        } catch (PDOException $e) {
            $this->bddLink->rollBack();
            return false;
        }
    }

    // Removes a friend
    function deleteFriend($id1, $id2){
        try {
            $sql = "DELETE FROM as_friendship WHERE (user_id_1 = ? AND user_id_2 = ?) OR (user_id_1 = ? AND user_id_2 = ?)";
            $stmt = $this->bddLink->prepare($sql);
            return $stmt->execute([$id1, $id2, $id2, $id1]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Checks if two users are friends
    function areFriends($id1, $id2) {
    $sql = "SELECT COUNT(*) FROM as_friendship 
            WHERE (user_id_1 = ? AND user_id_2 = ?) 
            OR (user_id_1 = ? AND user_id_2 = ?)";
            
    $stmt = $this->bddLink->prepare($sql);
    $stmt->execute([$id1, $id2, $id2, $id1]);
    return $stmt->fetchColumn() > 0;
    }

    // Counts the number of friends a user has
    function getNbFriendByUserId($userId){
        $sql = "SELECT COUNT(*) FROM as_friendship where user_id_1 = ? OR user_id_2 = ?;";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchColumn();
    }

    // Counts the number of shared documents a user has
    function getNbSharedDocumentsByUserId($userId){
        $sql = "SELECT COUNT(*) FROM as_document where author_id = ?;";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }


    // ---------------------------------------------------------
    // MESSAGING
    // ---------------------------------------------------------

    // Sends a message to another user
    function addMessage($content, $authorId, $destId){
        if(!str_contains($destId,"g")){
            $sql = "INSERT INTO as_message(message_content,author_id,dest_id,message_read) VALUES (?,?,?,0)";
            $stmt = $this->bddLink->prepare($sql);
            return $stmt->execute([$content, $authorId, $destId]);}
        else{
            $sql = "INSERT INTO as_message(message_content,author_id,group_id,message_read) VALUES (?,?,?,0)";
            $stmt = $this->bddLink->prepare($sql);
            return $stmt->execute([$content, $authorId, substr($destId,1)]);
        }
        
    }

    // Retrieves and displays messages between two users
    function getMessages(){
        $authorId = $_GET["destination"];
        $userId = $this -> getUserByEmail($_SESSION["email"])["user_id"];
        $req = $this -> getBddLink() -> prepare("SELECT * FROM as_message WHERE (dest_id=? AND author_id = ?) OR (dest_id=? AND author_id = ?) ORDER BY message_date ASC");
        $req -> bindparam(1, $userId);
        $req -> bindparam(2, $authorId);
        $req -> bindparam(4, $userId);
        $req -> bindparam(3, $authorId);
        $req -> execute();
        $messages = $req->fetchAll();
        foreach($messages as $row){
            if($row["author_id"]==$authorId){
                echo "<p class = msg_1 >".$row["message_content"]."</p></br>";
            }
            else{
                echo "<p class = msg_2 >".$row["message_content"]."</p></br>";
            }
        }
    }

    function getGroupMessages($gid){
        $userId = $this -> getUserByEmail($_SESSION["email"])["user_id"];
        $req = $this -> getBddLink() -> prepare("SELECT * FROM as_message WHERE (group_id=?) ORDER BY message_date ASC");
        $req -> bindparam(1, $gid);
        $req -> execute();
        $messages = $req->fetchAll();
        foreach($messages as $row){
            if($row["author_id"]!=$userId){
                echo "<p class = msg_1 >".$row["message_content"]."</p></br>";
            }
            else{
                echo "<p class = msg_2 >".$row["message_content"]."</p></br>";
            }
        }
    }

    // Retrieves the list of users with whom a conversation exists
    function getConversations($id){
        $sql = "SELECT 
                    m.message_content,
                    m.message_date,
                    m.author_id as last_author_id,
                    CASE 
                        WHEN m.author_id = ? THEN m.dest_id 
                        ELSE m.author_id 
                    END as conversation_user_id
                FROM as_message m
                INNER JOIN (
                    SELECT MAX(message_id) as max_id
                    FROM as_message
                    WHERE (author_id = ? OR dest_id = ?) AND group_id IS NULL
                    GROUP BY 
                        CASE 
                            WHEN author_id = ? THEN dest_id 
                            ELSE author_id 
                        END
                ) latest ON m.message_id = latest.max_id
                ORDER BY m.message_date DESC";
        $req = $this -> bddLink -> prepare($sql);
        $req -> execute([$id, $id, $id, $id]);
        $res = $req->fetchAll();
        $sql = "SELECT m.* 
                FROM as_message m
                INNER JOIN (
                    SELECT MAX(m2.message_id) as max_id
                    FROM as_message m2
                    INNER JOIN as_group_member gm ON m2.group_id = gm.group_id
                    WHERE gm.user_id = ? AND gm.accepted = 1
                    GROUP BY m2.group_id
                ) latest ON m.message_id = latest.max_id
                ORDER BY m.message_date DESC";
        $req = $this -> bddLink -> prepare($sql);
        $req -> execute([$id]);
        $res2 = $req->fetchAll();
        return [$res,$res2]; 
    }

    // ---------------------------------------------------------
    // NOTIFICATIONS
    // ---------------------------------------------------------

    // Adds a notification for a user
    function addNotification ($senderId, $receiverId, $link, $description){
        $sqlDelete = "DELETE FROM as_notification WHERE requester_user_id = ? AND receiver_user_id = ? AND notification_description = ?";
        $stmtDelete = $this->bddLink->prepare($sqlDelete);
        $stmtDelete->execute([$senderId, $receiverId, $description]);
        
        $sql = "INSERT INTO as_notification (requester_user_id, receiver_user_id, notification_link, notification_description, notification_read) 
                VALUES (?, ?, ?, ?, False)";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$senderId, $receiverId, $link, $description]);
        
        
        $sqlCount = "SELECT COUNT(*) FROM as_notification WHERE receiver_user_id = ?";
        $stmtCount = $this->bddLink->prepare($sqlCount);
        $stmtCount->execute([$receiverId]);
        $nbConsultations = $stmtCount->fetchColumn();

        if ($nbConsultations > 3) {
            $sqlClean = "DELETE FROM as_notification 
                        WHERE receiver_user_id = ? 
                        ORDER BY  notification_date ASC 
                        LIMIT 1";
            $stmtClean = $this->bddLink->prepare($sqlClean);
            $stmtClean->execute([$receiverId]);
        }
    }

    // Retrieves notifications for a specific user
    function getNotificationByUserId($userId){
        try {
            $sql = "SELECT *
                    FROM as_notification 
                    LEFT JOIN as_user ON as_notification.requester_user_id = as_user.user_id 
                    WHERE receiver_user_id = ?
                    order by notification_date desc";
                    
            $stmt = $this->bddLink->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return false;
        }
    }

    // Marks a specific notification as read
    function markNotificationAsRead($notificationId){
        $sql = "UPDATE as_notification SET notification_read = TRUE WHERE notification_id = ?";
        $stmt = $this->bddLink->prepare($sql);
        return $stmt->execute([$notificationId]);
    }

    // ---------------------------------------------------------
    // CALENDAR & MAPS
    // ---------------------------------------------------------

    // Retrieves calendar events for a specific month and year
    public function getCalendarEvents($user_id) {
    $sql = "SELECT * FROM as_events_calendrier WHERE user_id = ?";
    $stmt = $this->getBddLink()->prepare($sql);
    $stmt -> bindparam(1,$user_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    function addGroupMember($id_u,$id_g,$nb){
        $stmt = $this->bddLink->prepare("INSERT INTO as_group_member VALUES (?,?,?)");
        $stmt->bindparam(1,$id_u);
        $stmt ->bindparam(2,$id_g);
        $stmt->bindparam(3,$nb);
        $stmt->execute();
        return $stmt->fetch();
    }
    function addGroup($name,$desc,$creator_id){
        $stmt = $this->bddLink->prepare("INSERT INTO as_study_group(group_name,description,creator_id) VALUES (?,?,?)");
        $stmt->bindparam(1,$name);
        $stmt->bindparam(2,$desc);
        $stmt->bindparam(3,$creator_id);
        $stmt->execute();
        $stmt = $this->bddLink->prepare("SELECT * FROM as_study_group WHERE group_name = ? ORDER BY group_name DESC");
        $stmt->bindparam(1,$name);
        $stmt->execute();
        $groupline = $stmt->fetch();
        $sql = "INSERT INTO as_message(message_content,author_id,group_id,message_read) VALUES (?,?,?,0)";
        $stmt2 = $this->bddLink->prepare($sql);
        $stmt2->execute(["Bienvenue dans le groupe ".$name.". Message du créateur du groupe :".$desc, $creator_id, $groupline["group_id"]]);
        return $groupline;
    }
    function getGroupById($id){
        $sql = "SELECT * FROM as_study_group WHERE group_id = ?";
        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Adds a calendar event
    
    function addCalendarEvent($user_id,$titre, $date, $heure_debut, $heure_fin,$g_id=null){
        $sql = "INSERT INTO as_events_calendrier (user_id,titre, date, heure_debut, heure_fin,group_id)
                VALUES (:id,:titre, :date, :heure_debut, :heure_fin, :group_id)";

        $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([
            ':id' => $user_id,
            ':titre' => $titre,
            ':date' => $date,
            ':heure_debut' => $heure_debut,
            ':heure_fin' => $heure_fin,
            ':group_id' => $g_id
        ]);
    }

    function maj($id){
        $sql = "UPDATE as_events_calendrier set user_id = $id" ;
        $stmt = $stmt = $this->bddLink->prepare($sql);
        $stmt->execute([':user_id' => $id]);
    }

    // Retrieves coordinates of libraries
    function getCoordonnees(){
        $sql = "SELECT longitude, latitude, address, name FROM as_library";
        $res = $this->bddLink->query($sql);
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }

    function getReports(){
        $req = $this->bddLink->prepare("SELECT * FROM as_report ORDER BY id_report DESC");
        $req->execute();
        $res = $req->fetchAll();
        return $res;
    }
    function checkReoprt($id_user,$id_doc){
        $req = $this->bddLink->prepare("SELECT * FROM as_report WHERE id_sender = ? AND id_doc = ?");
        $req -> bindparam(1,$id_user);
        $req -> bindparam(2,$id_doc);
        $req->execute();
        $res = $req->rowCount();
        return $res;
    }
    function addReport($id_user,$id_doc,$cause,$details){
        $req = $this->bddLink->prepare("INSERT INTO as_report (id_sender, id_doc, cause, details) VALUES (?,?,?,?)");
        $req -> bindparam(1,$id_user);
        $req -> bindparam(2,$id_doc);
        $req -> bindparam(3,$cause);
        $req -> bindparam(4,$details);
        $req->execute();
        header("Location:./documents.php");
    }

    function getTodaysEvents($user_id){
        $req = $this->bddLink->prepare("SELECT * FROM as_events_calendrier WHERE date = CURRENT_DATE() and user_id = ?");
        $req->bindparam(1,$user_id);
        $req->execute();
        $res = $req->fetchAll();
        return $res;
    }

}
