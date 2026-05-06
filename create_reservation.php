<?php
require_once __DIR__ . '/includes/init.php';
require_role('user');
$conn = db();

$userId = (int)$_SESSION['id'];
$error = '';
$success = '';

$court = isset($_GET['court']) ? (int)$_GET['court'] : 0;
$slot  = isset($_GET['slot']) ? $_GET['slot'] : '';
$date  = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$courtsRes = mysqli_query($conn, "SELECT id, name, hourly_rate FROM courts WHERE is_active = 1 ORDER BY id ASC");
$courts = [];

while ($c = mysqli_fetch_assoc($courtsRes)) {
    $courts[] = $c;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $court = (int)($_POST['court'] ?? 0);
    $slot  = trim($_POST['slot'] ?? '');
    $date  = trim($_POST['date'] ?? '');
    $playerName = trim($_POST['player_name'] ?? '');

    if ($court <= 0 || $slot === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $error = 'Invalid input.';
    } else {

        /* =========================
           DOUBLE BOOKING CHECK
        ========================= */
        $check = mysqli_prepare($conn, "
            SELECT id FROM reservations
            WHERE court = ? AND reservation_date = ? AND time_slot = ?
            LIMIT 1
        ");

        mysqli_stmt_bind_param($check, 'iss', $court, $date, $slot);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "⚠️ This slot is already reserved!";
        } else {

            /* =========================
               INSERT RESERVATION
            ========================= */
            $stmt = mysqli_prepare($conn, "
                INSERT INTO reservations (user_id, court, reservation_date, time_slot, status, player_name)
                VALUES (?, ?, ?, ?, 'reserved', ?)
            ");

            mysqli_stmt_bind_param($stmt, 'iisss', $userId, $court, $date, $slot, $playerName);

            if (mysqli_stmt_execute($stmt)) {

                $reservationId = mysqli_insert_id($conn);

                /* LOG */
                $activity = "User #$userId created reservation #$reservationId";
                $logStmt = mysqli_prepare($conn, "INSERT INTO system_logs (activity) VALUES (?)");
                mysqli_stmt_bind_param($logStmt, 's', $activity);
                mysqli_stmt_execute($logStmt);

                $success = "✅ Booking successful!";
            } else {

                /* DATABASE UNIQUE PROTECTION */
                if (mysqli_errno($conn) == 1062) {
                    $error = "⚠️ Slot already taken (real-time conflict)";
                } else {
                    $error = "Failed to create reservation.";
                }
            }
        }
    }
}

render_header('Confirm Reservation');
?>

<div class="auth-card" style="margin: 0; max-width: 720px;">
<h1 class="auth-title">Confirm Your Booking</h1>

<?php if ($error): ?>
<div class="alert alert-error"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
<div class="alert alert-success">
<?= $success ?>
<a href="user_dashboard.php" class="btn btn-primary btn-full">Back</a>
</div>
<?php else: ?>

<form method="post">

<select name="court" required>
<?php foreach ($courts as $c): ?>
<option value="<?= $c['id'] ?>" <?= $court==$c['id']?'selected':'' ?>>
<?= $c['name'] ?>
</option>
<?php endforeach; ?>
</select>

<input type="date" name="date" value="<?= $date ?>" required>

<input type="text" name="slot" value="<?= $slot ?>" readonly>

<input type="text" name="player_name" placeholder="Optional">

<button type="submit">Confirm Booking</button>

</form>

<?php endif; ?>

</div>

<?php render_footer(); ?>