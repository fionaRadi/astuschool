<?php include 'header.php'; ?>

<script src="../../javascript/document.js"></script>

<body>

<section id="topDocs">
    <h1>Documents en ligne</h1>
</section>

<section id="corpsDocs">

    <!-- Groupe gauche : filtres -->
    <div class="groupe-gauche">

        <button id="activeFiltre">
            <h2>Filtre</h2>
        </button>

        <form method="GET" action="document-back.php" id="form_docs">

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

    </div>

    <!-- Groupe centre : recherche -->
    <div class="groupe-centre">

        <form method="GET" action="document-back.php" id="recherche">
            <input 
                type="search" 
                id="doc-search" 
                name="docsearch" 
                placeholder="Rechercher des ressources..." 
            />
            <button id="rechercherDocs">🔎</button>
        </form>

    </div>

    <!-- Groupe droite -->
    <div class="groupe-droite">
        <a href="./mesdocs.php">
            <button id="boutonMesDocs">
                <h2>Gérer mes documents</h2>
            </button>
        </a>
    </div>

</section>

</body>

<?php include 'footer.php'; ?>
