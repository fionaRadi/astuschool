<?php include 'header.php'; ?>

<section class="panel">
    <h1>Aide et Support</h1>
    
    <section class="help-section">
        <h2>Questions Fréquentes</h2>
        
        <details>
            <summary>Comment modifier mon profil ?</summary>
            <p>Pour modifier vos informations (photo, pseudo, email), allez sur votre <a href="profil.php">Profil</a> et cliquez sur la section "Informations personnelles".</p>
        </details>

        <details>
            <summary>Comment partager un document ?</summary>
            <p>Rendez-vous dans l'onglet <a href="documents.php">Documents</a>, cliquez sur "Gérer mes documents" en bas à droite, puis sur le bouton "Créer un nouveau document".</p>
        </details>

        <details>
            <summary>Comment trouver d'autres utilisateurs ?</summary>
            <p>Allez dans l'onglet <a href="messages.php">Messages</a>. Une barre de recherche est disponible en haut pour trouver des utilisateurs par leur pseudo.</p>
        </details>

        <details>
            <summary>Comment gérer mes notifications ?</summary>
            <p>Cliquez sur la cloche en haut à droite de l'écran pour voir vos dernières notifications. Elles sont marquées comme lues automatiquement lorsque vous cliquez dessus.</p>
        </details>
    </section>

    <section class="contact-section">
        <h2>Besoin d'aide supplémentaire ?</h2>
        <p>Si vous ne trouvez pas de réponse à votre problème, vous pouvez contacter l'équipe support directement :</p>
        <p style="margin-top: 10px;">
            <i class="fa-solid fa-envelope"></i> 
            <a href="mailto:support@astuschool.com" style="font-weight: bold; color: #6a11cb;">astuschool@gmail.com</a>
        </p>
    </section>

    <button onclick="history.back()" class="btn-secondary" style="width: auto; margin-top: 20px;">Retour</button>
</section>

<?php include 'footer.php'; ?>