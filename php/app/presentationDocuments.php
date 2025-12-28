<section class="document">
    <?php
    try {
        if (!empty($Documents)) {
            foreach ($Documents as $doc) {
                ?>
                <section class="document-item" style="position: relative;">
                    
                    <a href="document-view.php?id=<?php echo $doc['id_doc']; ?>" class="link-spanner" style="text-decoration:none; color:inherit;"></a>

                    <h4><?php echo htmlspecialchars($doc['doc_name']); ?></h4>

                    <section class="doc-meta">
                        <span class="badge subject"><?php echo htmlspecialchars($doc['nom_matiere']); ?></span>
                        <span class="badge level"><?php echo htmlspecialchars($doc['nom_niveau']); ?></span>
                        <span class="badge type"><?php echo htmlspecialchars($doc['nom_type_doc'] ?? ''); ?></span>
                        <span class="date">Publié le : <?php echo date("d/m/Y", strtotime($doc['date_doc'])); ?></span>
                    </section>

                    <section class="author-section-wrapper">
                        <a href="profil.php?id=<?php echo $doc['id_user']; ?>" class="author-link" style="text-decoration:none; color:inherit;">
                            <img src="../../image/ProfilImage/<?php echo $db->getImageByUserId($doc['id_user']); ?>" alt="Profil" class="profile-pic-header">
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