<?php include 'header.php'; ?>

<script src="../../javascript/document.js"></script>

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
            <select name="etudes">
                <?php $db = new Mypdo();
                foreach($db->getSchoolLevel() as $level){
                    echo '<option value="'.strtolower($level["nom_niveau"]).'">'.$level["nom_niveau"].'</option>';
                } ?>
            </select>

            <label>Matière</label>
            <select name="categorie">
                <?php
                foreach($db->getSchoolSubject() as $subject){
                    echo '<option value="'.strtolower($subject["nom_matiere"]).'">'.$subject["nom_matiere"].'</option>';
                } ?>
            </select>
 

            <label>Chapitre</label>
            <input type="text" name="chapitre" placeholder="Rechercher">

            <label>Auteur</label>
            <input type="text" name="auteur" placeholder="Rechercher">

            <button type="submit">Filtrer</button>

        </form>

    </section>

    <!-- Groupe centre : recherche -->
    <section class="groupe-centre">

        <form method="GET" action="documents-back.php" id="recherche">
            <input 
                type="search" 
                id="doc-search" 
                name="docsearch" 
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
            if (isset($_SESSION['documentFilter']) && !empty($_SESSION['documentFilter'])) {
                $db = new Mypdo();
                $Documents = $_SESSION['documentFilter'];
                echo '<h3>Recherche de Documents</h3>';
                include 'presentationDocuments.php';
                unset($_SESSION['documentFilter']);

            } else {
                $db = new Mypdo();
                $Documents = $db->filterDocument(null,null,null,null,null,null);
                echo '<h3>Recherche de Documents</h3>';
                include 'presentationDocuments.php';
            }
        ?>
    </section>
    </section>
</body>

<?php include 'footer.php'; ?>
