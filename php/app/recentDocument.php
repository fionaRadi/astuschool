<section class="document">
    <h3>Documents récemment consultés</h3>
    <?php
    try {
        $db = new Mypdo();
        $mesDocuments = $db->recentDocument($_SESSION['user_id']);
        if (!empty($mesDocuments)) {
            foreach ($mesDocuments as $doc) {
                echo '<a href="document-view.php?id=' . $doc['id_doc'] . '" style="text-decoration:none; color:inherit;">';
                echo '<section class="document-item">';
                echo '<h4>' . htmlspecialchars($doc['doc_name']) . '</h4>';
                echo '<p>Auteur : ' . htmlspecialchars($doc['username']) . '</p>';
                echo '</section>';
                echo '</a>';
            }
        } else {
            echo "<p>Aucun document récent.</p>";
        }

    } catch (Exception $e) {
        echo "<p>Erreur lors de la récupération : " . $e->getMessage() . "</p>";
    }
    ?>
</section>