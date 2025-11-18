<?php include 'header.php';?>
<?php
$month = date('m');
$year = date('Y');

$firstDay = strtotime("$year-$month-01");
$daysInMonth = date('t', $firstDay);
$startWeek = date('N', $firstDay);

$db = new PDO("mysql:host=localhost;dbname=astuschool;charset=utf8", "root", "");

// Récupération des événements
$req = $db->query("SELECT * FROM events WHERE MONTH(event_date)='$month' AND YEAR(event_date)='$year'");
$events = $req->fetchAll(PDO::FETCH_ASSOC);
?>


<title>Calendrier</title>



<div>
<h2><?= date('F Y') ?></h2>

<div class="table">

    <!-- Noms des jours -->
    <div>Lundi</div><div>Mardi</div><div>Mercredi</div>
    <div>Jeudi</div><div>Vendredi</div><div>Samedi</div><div>Dimanche</div>

    <!-- Cases vides -->
    <?php for($i = 1; $i < $startWeek; $i++): ?>
        <div></div>
    <?php endfor; ?>

    <!-- Jours -->
    <?php for($d = 1; $d <= $daysInMonth; $d++): ?>
        <?php
        $date = "$year-$month-".str_pad($d, 2, "0", STR_PAD_LEFT);
        ?>
        <div class="day">
            <strong><?= $d ?></strong>

            <?php foreach($events as $ev): ?>
                <?php if ($ev['event_date'] == $date): ?>
                    <div class="event"><?= $ev['title'] ?></div>
                <?php endif; ?>
            <?php endforeach; ?>

            <form method="POST" action="save_event.php">
                <input type="hidden" name="date" value="<?= $date ?>">
                <input type="text" name="title" placeholder="Ajouter…" style="width:100%">
                <button type="submit">OK</button>
            </form>
        </div>
    <?php endfor; ?>

</div>
</div>

</body>
</html>

<?php include 'footer.php'; ?>