<?php
require_once __DIR__ . '/includes/init.php';
require_role('admin');
$conn = db();

$startDate = $_GET['start'] ?? date('Y-m-01');
$endDate   = $_GET['end'] ?? date('Y-m-t');

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
    $startDate = date('Y-m-01');
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
    $endDate = date('Y-m-t');
}

$safeStart = mysqli_real_escape_string($conn, $startDate);
$safeEnd   = mysqli_real_escape_string($conn, $endDate);

$payments = mysqli_query($conn, "
    SELECT p.*, u.name, r.reservation_date, r.time_slot
    FROM payments p
    JOIN users u ON p.user_id = u.id
    JOIN reservations r ON p.reservation_id = r.id
    WHERE p.payment_date BETWEEN '$safeStart' AND '$safeEnd'
    ORDER BY p.payment_date DESC
");

$summarySql = "
    SELECT
        COUNT(*) AS total_reservations,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_reservations,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_reservations
    FROM reservations
    WHERE reservation_date BETWEEN '$safeStart' AND '$safeEnd'
";
$summary = mysqli_fetch_assoc(mysqli_query($conn, $summarySql));

$revenueSql = "
    SELECT SUM(amount) AS total_revenue
    FROM payments
    WHERE payment_date BETWEEN '$safeStart' AND '$safeEnd'
";
$revenue = mysqli_fetch_assoc(mysqli_query($conn, $revenueSql));

$topPlayers = mysqli_query($conn, "
    SELECT u.name, COUNT(*) AS sessions
    FROM reservations r
    JOIN users u ON r.user_id = u.id
    WHERE r.reservation_date BETWEEN '$safeStart' AND '$safeEnd'
    GROUP BY r.user_id
    ORDER BY sessions DESC
    LIMIT 5
");

$utilization = mysqli_query($conn, "
    SELECT court, COUNT(*) AS sessions
    FROM reservations
    WHERE reservation_date BETWEEN '$safeStart' AND '$safeEnd'
    GROUP BY court
");

render_header('Reports & Analytics');
?>

<style>
.dashboard-container {
    max-width: 1100px;
    margin: auto;
    padding: 20px;
}

.dashboard-header h2 {
    color: #0c63e4;
}
.dashboard-header p {
    color: #555;
    margin-bottom: 20px;
}

.filters-row {
    display: flex;
    gap: 15px;
    align-items: flex-end;
    margin-bottom: 20px;
}
.form-group-inline {
    display: flex;
    flex-direction: column;
}
input[type="date"] {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

.btn {
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
}
.btn-primary {
    background: linear-gradient(90deg, #0c63e4, #0c63e4);
    color: white;
}

.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 20px;
}
.dashboard-card {
    background: #e8f5e9;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
}
.card-icon {
    font-size: 30px;
}
.card-metric {
    font-size: 28px;
    font-weight: bold;
    color: #0c63e4;
}
.card-label {
    color: #555;
}

.dashboard-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.dashboard-panel {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.activity-list {
    list-style: none;
    padding: 0;
}
.activity-list li {
    background: #e8f5e9;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 8px;
}
.activity-time {
    float: right;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}
.data-table th {
    background: #0c63e4;
    color: white;
    padding: 10px;
}
.data-table td {
    padding: 10px;
    text-align: center;
}
.data-table tr:nth-child(even) {
    background: #f9f9f9;
}

.empty-state {
    text-align: center;
    color: #999;
}
</style>

<div class="dashboard-container">

    <div class="dashboard-header">
        <h2>Reports & Analytics</h2>
        <p>High-level overview of bookings, players, and revenue.</p>
    </div>

    <form method="get" class="filters-row">
        <div class="form-group-inline">
            <label>Start date</label>
            <input type="date" name="start" value="<?php echo htmlspecialchars($startDate); ?>">
        </div>

        <div class="form-group-inline">
            <label>End date</label>
            <input type="date" name="end" value="<?php echo htmlspecialchars($endDate); ?>">
        </div>

        <button class="btn btn-primary">Apply</button>
    </form>

    <div class="dashboard-cards">
        <div class="dashboard-card">
            <div class="card-icon">📦</div>
            <div class="card-metric"><?php echo (int)$summary['total_reservations']; ?></div>
            <div class="card-label">Total Reservations</div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">✅</div>
            <div class="card-metric"><?php echo (int)$summary['completed_reservations']; ?></div>
            <div class="card-label">Completed</div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">❌</div>
            <div class="card-metric"><?php echo (int)$summary['cancelled_reservations']; ?></div>
            <div class="card-label">Cancelled</div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">💰</div>
            <div class="card-metric">₱<?php echo number_format((float)$revenue['total_revenue'], 2); ?></div>
            <div class="card-label">Total Revenue</div>
        </div>
    </div>

    <div class="dashboard-layout">

        <div class="dashboard-panel">
            <h3>Top Players (by sessions)</h3>
            <ul class="activity-list">
                <?php if(mysqli_num_rows($topPlayers) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($topPlayers)): ?>
                        <li>
                            <?php echo htmlspecialchars($row['name']); ?>
                            <span class="activity-time"><?php echo $row['sessions']; ?> sessions</span>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li class="empty-state">No data</li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="dashboard-panel">
            <h3>Court Utilization</h3>
            <table class="data-table">
                <tr>
                    <th>Court</th>
                    <th>Sessions</th>
                </tr>

                <?php if(mysqli_num_rows($utilization) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($utilization)): ?>
                        <tr>
                            <td>Court <?php echo htmlspecialchars($row['court']); ?></td>
                            <td><?php echo $row['sessions']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="2">No data</td></tr>
                <?php endif; ?>
            </table>
        </div>
        <div class="dashboard-panel" style="margin-top:20px;">
<h2>Downpayments</h2>

<table class="data-table">
<tr>
<th>User</th>
<th>Date</th>
<th>Time</th>
<th>Amount</th>
<th>Method</th>
<th>Reference</th>
<th>Proof</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($payments)): ?>
<tr>
<td><?= htmlspecialchars($row['name']); ?></td>
<td><?= $row['reservation_date']; ?></td>
<td><?= $row['time_slot']; ?></td>
<td>₱<?= number_format($row['amount'],2); ?></td>
<td><?= $row['method']; ?></td>
<td><?= $row['reference']; ?></td>
<td>
<?php if($row['proof']): ?>
<a href="<?= $row['proof']; ?>" target="_blank">View</a>
<?php endif; ?>
</td>
<td><?= strtoupper($row['status']); ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

    </div>

</div>

<?php render_footer(); ?>