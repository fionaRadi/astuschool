<?php include 'header.php'; ?>

<script src="../../javascript/document.js"></script>

<?php 
if(isset($_SESSION['new_account']) && $_SESSION['new_account'] == true){
    echo '<script src="../../javascript/documentTuto.js" defer></script>';
}
?>



<body>

<section id="topDocs">
    <h1>Documents en ligne</h1>
</section>
<section class = "panel">
<section id="corpsDocs">

    <!-- Groupe gauche : filtres -->
    <section class="groupe-gauche">

        <button id="activeFiltre">
            <h2>Filtre</h2>
        </button>

        <form method="GET" action="documents-back.php" id="form_docs">

            <label>Niveau d'études</label>
            <select name="study_level">
                <?php $db = new Mypdo();
                foreach($db->getSchoolLevel() as $level){
                    echo '<option value="'.strtolower($level["level_name"]).'">'.$level["level_name"].'</option>';
                } ?>
            </select>

            <label>Matière</label>
            <select name="subject">
                <?php
                foreach($db->getSchoolSubject() as $subject){
                    echo '<option value="'.strtolower($subject["subject_name"]).'">'.$subject["subject_name"].'</option>';
                } ?>
            </select>
 
            <label>Type de document</label>
            <select name="doc_type">
                <option value="">Tous</option>
                <?php
                foreach($db->getDocumentType() as $type){
                    echo '<option value="'.strtolower($type["doc_type_name"]).'">'.$type["doc_type_name"].'</option>';
                } ?>
            </select>

            <label>Chapitre</label>
            <input type="text" name="chapter" placeholder="Rechercher">

            <label>Auteur</label>
            <input type="text" name="author" placeholder="Rechercher">

            <button type="submit">Filtrer</button>

        </form>

    </section>

    <!-- Groupe centre : recherche -->
    <section class="groupe-centre">

        <form method="GET" action="documents-back.php" id="recherche">
            <input 
                type="search" 
                id="doc-search" 
                name="doc_search" 
                placeholder="Rechercher des ressources..." 
            />
            <button id="rechercherDocs">recherche</button>
        </form>

    </section>

    <!-- Groupe droite -->
    <section class="groupe-droite">
        <a href="./mydocs.php">
            <button id="boutonMesDocs">
                <h2>Gérer mes documents</h2>
            </button>
        </a>
    </section>

    </section>
        <?php
            if (!empty($_SESSION['documentFilter'])) {
                $db = new Mypdo();
                $documents = $_SESSION['documentFilter'];
                echo '<h3>Recherche de Documents</h3>';
                include 'presentationDocuments.php';
                unset($_SESSION['documentFilter']);

            } else {
                $db = new Mypdo();
                $documents = $db->filterDocument();
                echo '<h3>Tout les Documents</h3>';
                include 'presentationDocuments.php';
            }
        ?>
    </section>
    </section>
</body>

<?php include 'footer.php'; ?>
