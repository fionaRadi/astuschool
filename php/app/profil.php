<?php 
include 'header.php';
require_once '../pdo.php';
$db = new Mypdo();

$myId = $_SESSION['user_id'];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $targetId = $_GET['id'];
} else {
    $targetId = $myId;
}

$isMe = ($targetId == $myId);



$userInfo = $db->getUserById($targetId);

if (!$userInfo) {
    echo "<p class='error'>Utilisateur introuvable.</p>";
    include 'footer.php';
    exit;
}

if (!$isMe) {
    $isFriend = $db->areFriends($myId, $targetId); 
    $userDocs = $db->getDocumentsByUserId($targetId); 
}
?>
<script src="../../javascript/profil.js"></script>
<section class="container">

    <h1><?php echo $isMe ? "Profil" : "Profil de " . htmlspecialchars($userInfo['username']); ?></h1>
    
    <?php if (isset($_SESSION["succes"])) { ?>
        <p class="succes-message"><?php echo $_SESSION["succes"]; unset($_SESSION["succes"]); ?></p>
    <?php } ?>

    <img src="../../image/ProfilImage/<?php echo $db->getImageByUserId($targetId); ?>" alt="Profil" class="profile-pic">
    
    <h3><?php echo htmlspecialchars($userInfo['username']); ?></h3>
    
    <?php if ($isMe) { ?>
        <p><?php echo htmlspecialchars($userInfo['email']); ?></p>
    <?php } ?>

    <section class="profil-container">

        <section class="stats">
            <section class="stat-item">
                <?php if ($isMe): ?>
                    <h3><?php echo $db->getNbFriendByUserId($myId); ?></h3>
                    <p>Amis</p>
                <?php else: ?>
                     <h3><?php echo $db->getNbFriendByUserId($targetId); ?></h3>
                    <p>Amis</p>
                <?php endif; ?>
            </section>
            
            <section class="stat-item">
                <h3><?php echo $db->getNbSharedDocumentsByUserId($targetId); ?></h3>
                <p>Documents partagés</p>
            </section>
        </section>


        <?php if ($isMe): ?>

            <section class="profil-parametre">
                <a href="profil-modification.php">
                    <section class="profil-container-info">
                        <section class="profil-container-image-section profil-icon-blue">
                            <i class="fas fa-user"></i>
                        </section>
                        <p>Informations personnelles</p>
                    </section>
                </a>

                <a href="mydocs.php">
                    <section class="profil-container-info">
                        <section class="profil-container-image-section profil-icon-green">
                            <i class="fa-solid fa-book"></i>
                        </section>
                        <p>Mes documents</p>
                    </section>
                </a>

                    <section class="profil-container-info" onclick="toggleNotifications()">
                        <section class="profil-container-image-section profil-icon-orange">
                            <i class="fa-regular fa-bell"></i>
                        </section>
                        <p>Notification</p>
                    </section>
                

                <a href="help.php">
                    <section class="profil-container-info">
                        <section class="profil-container-image-section profil-icon-gray">
                            <i class="fa-solid fa-circle-question"></i>
                        </section>
                        <p>Aide et support</p>
                    </section>
                </a>
            </section>

            <button type="button" class="btn btn-primary" onclick="location.href='../logout.php'">Déconnexion</button>

        <?php else: ?>

            <section id="friend-request-container">
                <?php if ($isFriend): ?>
                    <a href="message_details.php?destination=<?php echo $targetId; // set correct value and id to reach message with someone?>">
                        <button class="btn btn-primary btn-message">Message</button>
                    </a>
                    <form action="friend_request.php" method="GET">
                        <input type="hidden" name="id" value="<?php echo $targetId; ?>">
                        <button type="submit" name="action" value="delete" class="btn btn-secondary">supprimer ami</button>
                    </form>
                <?php else: 
                    $friend_request = $db->isFriendRequest($myId,$targetId);
                    if ($friend_request === 0): ?>
                        <form action="friend_request.php" method="GET">
                            <input type="hidden" name="id" value="<?php echo $targetId; ?>">
                            <button type="submit" name="action" value="add" class="btn btn-primary">Ajouter</button>
                        </form>
                    <?php elseif($friend_request === 1): ?>
                        <form action="friend_request.php" method="GET">
                            <input type="hidden" name="id" value="<?php echo $targetId; ?>">
                            <button type="submit" name="action" value="cancel" class="btn btn-secondary">Annuler demande d'ami</button>
                        </form>
                    <?php elseif($friend_request === 2): ?>
                        <form action="friend_request.php" method="GET">
                            <input type="hidden" name="id" value="<?php echo $targetId; ?>">
                            <button type="submit" name="action" value="accept" class="btn btn-primary">Accepter demande d'ami</button>
                        </form>
                        <form action="friend_request.php" method="GET">
                            <input type="hidden" name="id" value="<?php echo $targetId; ?>">
                            <button type="submit" name="action" value="refuse" class="btn btn-secondary">Refuser demande d'ami</button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>

                <button class="btn btn-tertiary" onclick="shareProfile()">Partager</button>
            </section>

            <h2 class="shared-docs-title">Documents partagés</h2>
            
            <section class="document">
                <?php
                if (!empty($userDocs)) {
                    foreach ($userDocs as $doc) {
                        ?>
                        <section class="document-item">
                            <a href="document-view.php?id=<?php echo $doc['doc_id']; ?>" class="link-spanner"></a>
                            <h4><?php echo htmlspecialchars($doc['doc_name']); ?></h4>
                            <section class="doc-meta">
                                <span class="badge subject"><?php echo htmlspecialchars(mb_convert_encoding($doc['subject_name'], 'UTF-8', 'ISO-8859-1')); ?></span>
                                <span class="badge level"><?php echo htmlspecialchars(mb_convert_encoding($doc['level_name'], 'UTF-8', 'ISO-8859-1')); ?></span>
                                <span class="badge type"><?php echo htmlspecialchars(mb_convert_encoding($doc['doc_type_name'], 'UTF-8', 'ISO-8859-1') ?? ''); ?></span>
                                <span class="date">Publié le : <?php echo date("d/m/Y", strtotime($doc['doc_date'])); ?></span>
                            </section>
                        </section>
                        <?php
                    }
                } else {
                    echo "<p>Aucun document partagé.</p>";
                }
                ?>
            </section>

        <?php endif; ?>

    </section>
</section>



<?php include 'footer.php'; ?>