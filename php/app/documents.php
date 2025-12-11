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
                <option value="seconde">Seconde</option>
                <option value="premiere">Première</option>
                <option value="terminale">Terminale</option>
                <option value="licence">Licence</option>
                <option value="but">BUT</option>
                <option value="bts">BTS</option>
                <option value="prepa">Prépa</option>
                <option value="master">Master</option>
                <option value="ecole">Grandes Écoles</option>
                <option value="autre">Autre</option>
            </select>

            <label>Matière</label>
            <select name="categorie">
                <option value="maths">Mathématiques</option>
                <option value="fr">Français</option>
                <option value="sciences">Sciences</option>
                <option value="social">Sc. Sociales</option>
                <option value="eco">Économie</option>
                <option value="histoire">Histoire</option>
                <option value="anglais">Anglais</option>
                <option value="langues">Langues Vivantes</option>
                <option value="autre">Autre</option>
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
