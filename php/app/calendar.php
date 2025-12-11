<?php require_once 'header.php';
require_once '../pdo.php';
$month = date('m');
$year = date('Y');

$firstDay = strtotime("$year-$month-01");
$daysInMonth = date('t', $firstDay);
$startWeek = date('N', $firstDay);

$db = new Mypdo();
$pdo = $db->getBddLink();

$req = $pdo->query("SELECT * FROM as_events_calendrier WHERE MONTH(date)='$month' AND YEAR(date)='$year'");
$events = $req->fetchAll(PDO::FETCH_ASSOC);
    
    ?>

Emploi du temps
Organisez vos cours et groupes de révision



<div class="panel">
    <div class="calendar-gestion">
        <div class="add-panel" ><h3>Ajouter Cours</h3></div>
        <div class="group-button"><h3>Creer Groupe</h3></div>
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
</div>
<script src="../../javascript/calendar.js"></script>
</body>
</html>

<?php include 'footer.php'; ?>
