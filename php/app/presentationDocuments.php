<section class="document">
    <?php
    try {
        if (!empty($documents)) {
            foreach ($documents as $doc) {
                ?>
                <section class="document-item">
                    
                    <a href="document-view.php?id=<?php echo $doc['doc_id']; ?>" class="link-spanner no-style-link"></a>

                    <h4><?php echo htmlspecialchars($doc['doc_name']); ?></h4>

                    <section class="doc-meta">
                        <span class="badge subject"><?php echo htmlspecialchars(mb_convert_encoding($doc['subject_name'], 'UTF-8', 'ISO-8859-1')); ?></span>
                        <span class="badge level"><?php echo htmlspecialchars(mb_convert_encoding($doc['level_name'], 'UTF-8', 'ISO-8859-1')); ?></span>
                        <span class="badge type"><?php echo htmlspecialchars(mb_convert_encoding($doc['doc_type_name'], 'UTF-8', 'ISO-8859-1') ?? ''); ?></span>
                        <span class="date">Publié le : <?php echo date("d/m/Y", strtotime($doc['doc_date'])); ?></span>
                    </section>

                    <section class="author-section-wrapper">
                        <a href="profil.php?id=<?php echo $doc['user_id']; ?>" class="author-link no-style-link">
                            <img src="../../image/ProfilImage/<?php echo $db->getImageByUserId($doc['user_id']); ?>" alt="Profil" class="profile-pic-header">
                            <p>Auteur : <?php echo htmlspecialchars($doc['username']); ?></p>
                        </a>
                    </section>

                </section>
                <?php
            }
        } else {
            echo "<p>Aucun document.</p>";
        }

    } catch (Exception $e) {
        echo "<p>Erreur lors de la récupération : " . $e->getMessage() . "</p>";
    }
    ?>
</section>