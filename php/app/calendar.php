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
    $group = $db->addGroup($_POST["titre"],$_POST["desc"],$_SESSION["user_id"]);
    $userIds = explode(',', $_POST['user_ids']);
    $db->addCalendarEvent(
        $_SESSION["user_id"],
        $_POST['titre'],
        $_POST['date'],
        $_POST['heure_debut'],
        $_POST['heure_fin'],
        $group["group_id"]
    );    
    foreach ($userIds as $userId) {
        if($userId != $_SESSION["user_id"]){
            $db -> addNotification ($_SESSION["user_id"], $userId, "php/app/calendar.php?page=calendar&id=".$group["group_id"], "souhaite vous ajouter dans un groupe");
            $db->addGroupMember($userId,$group["group_id"],0);
        }
        else{
            $db->addGroupMember($userId,$group["group_id"],1);
        } }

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

<?php
if(isset($_GET["id"])){
    $st = $db -> getBddLink()-> prepare("SELECT * FROM as_group_member WHERE group_id=? AND user_id = ?");
    $int = intval($_GET["id"]);
    $st -> bindparam(1,$int);
    $st -> bindparam(2,$_SESSION["user_id"]);    
    $st ->execute();
    $gr = $st->fetch();
    if($gr["accepted"]==0){
        $st = $db -> getBddLink()-> prepare("SELECT * FROM as_study_group WHERE group_id=?");
        $int = intval($_GET["id"]);
        $st -> bindparam(1,$int);
        $st ->execute();
        $gr = $st->fetch();
        $st = $db -> getBddLink()-> prepare("SELECT * FROM as_events_calendrier WHERE group_id=?");
        $int = intval($_GET["id"]);
        $st -> bindparam(1,$int);
        $st ->execute();
        $evt = $st->fetch();
        echo "<div class='actions-card'><h3>Voulez-vous rejoindre le groupe ".$gr["group_name"]."?</h3><form method='POST'><input type=text name='choice' value='oui' class='invisible'/><button name='y'>Oui</button></form><form method='POST'><input type=text name='choice' value='non' class='invisible'/><button name='n'>Non</button></form></div>";
        if(!empty($_POST)){
        if($_POST['choice']=="oui"){
            $st = $db -> getBddLink()-> prepare("UPDATE as_group_member SET accepted = 1 WHERE group_id = ? AND user_id = ?");
            $int = intval($_GET["id"]);
            $st -> bindparam(1,$int);
            $st -> bindparam(2,$_SESSION["user_id"]);
            $st ->execute();
            $db->addCalendarEvent(
            $_SESSION["user_id"],
            $evt['titre'],
            $evt['date'],
            $evt['heure_debut'],
            $evt['heure_fin'],
            $evt["group_id"]);
            header("Location: calendar.php?group_success=1");
            
        }else{
            $st = $db -> getBddLink()-> prepare("UPDATE as_group_member SET accepted = -1 WHERE group_id = ? AND user_id = ?");
            $int = intval($_GET["id"]);
            $st -> bindparam(1,$int);
            $st -> bindparam(2,$_SESSION["user_id"]);
            $st ->execute();
            header("Location: calendar.php?group_success=1");
        }
        }
    }

}
?>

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

                <input type="text" name="titre" placeholder="Nom de l'événement *" required>
                <textarea maxlength="255" name="desc" placeholder="Description de l'événement (255 caractères max)" required></textarea>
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
<?php 
if(isset($_SESSION['new_account']) && $_SESSION['new_account'] == true){
    echo '<script src="../../javascript/calendarTuto.js" defer></script>';
}
?>
</body>
</html>

<?php include 'footer.php'; ?>
