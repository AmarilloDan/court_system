<?php
require_once __DIR__ . '/includes/init.php';
require_role('user');
$conn = db();

$selectedDate = $_GET['date'] ?? date('Y-m-d');

$times = [
    "08:00-09:00 am","09:00-10:00 am","10:00-11:00 am",
    "11:00-12:00 pm","12:00-01:00 pm","01:00-02:00 pm",
    "02:00-03:00 pm","03:00-04:00 pm","04:00-05:00 pm",
    "05:00-06:00 pm","06:00-07:00 pm","07:00-08:00 pm","08:00-09:00 pm"
];

/* =========================
   LOAD COURTS
========================= */
$courtsRes = mysqli_query($conn, "SELECT * FROM courts WHERE is_active = 1");
$courts = [];

while ($court = mysqli_fetch_assoc($courtsRes)) {
    $courts[] = $court;
}

/* =========================
   LOAD ALL RESERVATIONS (OPTIMIZED)
========================= */
$reservations = [];

$resQuery = mysqli_query($conn, "
    SELECT court, time_slot, user_id
    FROM reservations
    WHERE reservation_date = '$selectedDate'
");

while ($r = mysqli_fetch_assoc($resQuery)) {
    $key = $r['court'] . '|' . trim($r['time_slot']);
    $reservations[$key] = $r;
}

render_header('');
?>

<div class="calendar-wrapper">

<div class="calendar-header">
    <h2>🏸 Court Booking Calendar</h2>

    <div class="date-box">
        <input type="date"
            value="<?= htmlspecialchars($selectedDate); ?>"
            onchange="window.location='?date='+this.value">
        <div class="clock" id="clock"></div>
    </div>
</div>

<div class="table-container">
<table class="calendar-table">
<thead>
<tr>
    <th>Time</th>
    <th colspan="<?= count($courts); ?>">Courts</th>
    <th>Vacant</th>
</tr>
</thead>

<tbody>
<?php foreach($times as $slot): ?>
<tr>
<td class="time-col"><?= $slot; ?></td>

<?php
$vacant = 0;

foreach($courts as $court):

$courtId = (int)$court['id'];
$key = $courtId . '|' . trim($slot);

if(isset($reservations[$key])):
$data = $reservations[$key];
?>

<?php if($data['user_id'] == $_SESSION['id']): ?>
<td class="playing">YOUR BOOKING</td>
<?php else: ?>
<td class="reserved">RESERVED</td>
<?php endif; ?>

<?php else: $vacant++; ?>

<td class="available">
<a class="book-btn"
href="create_reservation.php?court=<?= $courtId ?>&slot=<?= urlencode($slot) ?>&date=<?= urlencode($selectedDate) ?>">
BOOK
</a>
</td>

<?php endif; endforeach; ?>

<td class="vacant">
<?= $vacant; ?> / <?= count($courts); ?>
</td>

</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>

<script>
function updateClock(){
    document.getElementById('clock').innerHTML =
        new Date().toLocaleString();
}
setInterval(updateClock, 1000);
updateClock();
</script>

<?php render_footer(); ?>