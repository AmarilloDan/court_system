<?php
require_once __DIR__ . '/includes/init.php';
require_role('user');
$conn = db();

$userId = (int)$_SESSION['id'];
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: booking_history.php');
    exit;
}

$sql = "
    SELECT r.id, r.court, r.reservation_date, r.time_slot, r.status, r.player_name, r.created_at
    FROM reservations r
    WHERE r.id = $id AND r.user_id = $userId
    LIMIT 1
";
$res = mysqli_query($conn, $sql);
$booking = $res ? mysqli_fetch_assoc($res) : null;

if (!$booking) {
    header('Location: booking_history.php');
    exit;
}

render_header('Booking Details');
?>

<style>
body {
    background: #f4f6f9;
    font-family: Arial, sans-serif;
}

/* CONTAINER */
.details-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
}

/* CARD */
.details-card {
    background: #fff;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* HEADER */
.details-header {
    margin-bottom: 25px;
}
.details-header h2 {
    margin: 0;
}
.details-header p {
    color: #666;
    margin-top: 5px;
}

/* ROW */
.details-row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.details-label {
    font-weight: bold;
    color: #555;
}

.details-value {
    color: #222;
}

/* STATUS */
.status-pill {
    padding: 6px 12px;
    border-radius: 20px;
    color: white;
    font-size: 12px;
    font-weight: bold;
}

.status-reserved { background: #007bff; }
.status-active { background: #28a745; }
.status-completed { background: #6c757d; }
.status-cancelled { background: #dc3545; }

/* BACK BUTTON */
.back-btn {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    padding: 10px 15px;
    background: #333;
    color: #fff;
    border-radius: 6px;
}
.back-btn:hover {
    background: #555;
}
</style>

<div class="details-container">

    <div class="details-card">

        <div class="details-header">
            <h2>Booking Details</h2>
            <p>Here are the complete details of your reservation.</p>
        </div>

        <div class="details-row">
            <span class="details-label">Court</span>
            <span class="details-value">Court <?php echo htmlspecialchars($booking['court']); ?></span>
        </div>

        <div class="details-row">
            <span class="details-label">Date</span>
            <span class="details-value">
                <?php echo date("F d, Y", strtotime($booking['reservation_date'])); ?>
            </span>
        </div>

        <div class="details-row">
            <span class="details-label">Time Slot</span>
            <span class="details-value"><?php echo htmlspecialchars($booking['time_slot']); ?></span>
        </div>

        <div class="details-row">
            <span class="details-label">Status</span>
            <span class="details-value">
                <span class="status-pill status-<?php echo htmlspecialchars($booking['status']); ?>">
                    <?php echo strtoupper(htmlspecialchars($booking['status'])); ?>
                </span>
            </span>
        </div>

        <div class="details-row">
            <span class="details-label">Player / Group</span>
            <span class="details-value">
                <?php echo htmlspecialchars($booking['player_name'] ?: '—'); ?>
            </span>
        </div>

        <div class="details-row">
            <span class="details-label">Booked On</span>
            <span class="details-value">
                <?php echo date("F d, Y h:i A", strtotime($booking['created_at'])); ?>
            </span>
        </div>

        <a href="booking_history.php" class="back-btn">← Back to History</a>

    </div>

</div>

<?php render_footer(); ?>