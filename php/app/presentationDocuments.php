<section class="document">
    <?php
    try {
        if (!empty($Documents)) {
            foreach ($Documents as $doc) {
                echo '<a href="document-view.php?id=' . $doc['id_doc'] . '" style="text-decoration:none; color:inherit;">';
                echo '<section class="document-item">';
                echo '<h4>' . htmlspecialchars($doc['doc_name']) . '</h4>';
                echo '<section>';
                    echo '<img src="../../image/ProfilImage/'.$db->getImageByUserId($doc['id_user']).'" alt="Profil" class="profile-pic-header">';
                    echo '<p>Auteur : ' . htmlspecialchars($doc['username']) . '</p>';
                echo '</section>';
                echo '</section>';
                echo '</a>';
            }
        } else {
            echo "<p>Aucun document.</p>";
        }

    } catch (Exception $e) {
        echo "<p>Erreur lors de la récupération : " . $e->getMessage() . "</p>";
    }
    ?>
</section>