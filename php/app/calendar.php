<?php 
require_once '../pdo.php';
require_once 'header.php';
$db = new Mypdo();

if (isset($_POST['add_event'])) {
    $db->addCalendarEvent($_SESSION["user_id"],$_POST['titre'], $_POST['date'], $_POST['heure_debut'], $_POST['heure_fin']);
    header("Location: calendar.php?success=1");
    exit;
}

if (isset($_POST['add_group_event'])) {
    $userIds = explode(',', $_POST['user_ids']);

    foreach ($userIds as $userId) {
        $db->addCalendarEvent(
            $userId,
            $_POST['titre'],
            $_POST['date'],
            $_POST['heure_debut'],
            $_POST['heure_fin']
        );
    }

    header("Location: calendar.php?group_success=1");
    exit;
}




/* pour le fonctionement des evenements */


$month = date('m');
$year = date('Y');

$firstDay = strtotime("$year-$month-01");
$daysInMonth = date('t', $firstDay);
$startWeek = date('N', $firstDay);

$events = $db->getCalendarEvents($_SESSION["user_id"]);
    ?>

<div class="text-header">
    <h1>Emploi du Temps</h1>
    <p>Organisez vos cours et groupes de révision</p>
</div>


<div class="actions-card">
    <div class="add-panel" id="openModal"><h3>Ajouter Cours</h3></div>
    <div class="group-button"><h3>Creer Groupe</h3></div>
</div>

<div class="panel">
    <div class="modal" id="modal">
        <div class="modal-content">
            <h3>Ajouter un évenement</h3>
            <form method="post" action="">
                <input type="text" name="titre" placeholder="Nom de l'événement" required>
                <input type="date" name="date" required>
                <input type="time" name="heure_debut" required>
                <input type="time" name="heure_fin" required>
                <button type="submit" name="add_event">Ajouter</button>
            </form>
        </div>
    </div>

    <div class="modal" id="modalGroup">
        <div class="modal-content">
            <h3>Créer un événement de groupe</h3>
            <form method="post" action="">
                <section class="search-bar-container">
                    <input type="text" id="user-search-input" placeholder="Rechercher un utilisateur pour discuter...">
                    <div id="search-results-container">
                    </div>
                </section> 

                <input type="text" name="titre" placeholder="Nom de l'événement" required>
                <input type="date" name="date" required>
                <input type="time" name="heure_debut" required>
                <input type="time" name="heure_fin" required>

                <div id="selected-users"></div>
                <input type="hidden" name="user_ids" id="user-ids-input">               
                <button type="submit" name="add_group_event">Ajouter</button>
            </form>
        </div>
    </div>

    <div class="calendar-header">
        <button id="prev-month">←</button>
        <h2 id="month-year"></h2>
        <button id="next-month">→</button>
    </div>

    <div class="calendar-weekdays">
        <div>L</div><div>M</div><div>M</div><div>J</div><div>V</div><div>S</div><div>D</div>
    </div>

    <div class="calendar-days" id="calendar-days"></div>

    <div class="planning-panel">
        <h3>Événements du jour</h3>
        <div id="events-container"></div>
    </div>
    
    <div id="groups-container"></div>

</div>
<script>
  const events = <?= json_encode($events) ?>;
  const currentUserId = <?= $_SESSION['user_id'] ?>;
   const currentUserName = "<?= addslashes($_SESSION['username']) ?>";
</script>
<script src="../../javascript/calendar.js"></script>

</body>
</html>

<?php include 'footer.php'; ?>
