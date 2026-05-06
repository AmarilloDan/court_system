<?php
require_once __DIR__ . '/includes/init.php';
require_role('user');
$conn = db();

$userId = $_SESSION['id'];
$month = $_GET['month'] ?? date('Y-m');
$courtFilter = $_GET['court'] ?? '';

$extra = '';
if (!empty($courtFilter)) {
    $extra .= " AND r.court = '" . intval($courtFilter) . "' ";
}

$sql = "
SELECT 
    r.reservation_date,
    r.time_slot,
    c.name AS court_name,
    r.status
FROM reservations r
LEFT JOIN courts c ON r.court = c.id
WHERE r.user_id = $userId
AND r.reservation_date LIKE '$month%'
$extra
ORDER BY r.reservation_date DESC, r.time_slot DESC
";

$res = mysqli_query($conn, $sql);

render_header('Booking History');
?>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f7fa;
}
.container {
    max-width: 1000px;
    margin: auto;
    padding: 20px;
}
.card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th {
    background: skyblue;
    color: white;
    padding: 10px;
}
td {
    padding: 10px;
    text-align: center;
}
tr:nth-child(even) {
    background: #f2f2f2;
}
.badge {
    padding: 6px 12px;
    border-radius: 20px;
    color: white;
    font-size: 12px;
}
.completed { background: skyblue; }
.pending, .reserved { background: #ff9800; }
.cancelled { background: #f44336; }

input, select, button {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
}
button {
    background: skyblue;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover {
    background: #4CAF50;
}
</style>

<div class="container">

<div class="card">
    <h2>📅 Booking History</h2>
    <p>View your reservations</p>
</div>

<div class="card">
    <form method="get">
        <label>Month:</label>
        <input type="month" name="month" value="<?= htmlspecialchars($month); ?>">

        <label>Court:</label>
        <select name="court">
            <option value="">All</option>
            <?php
            $courtList = mysqli_query($conn, "SELECT id, name FROM courts");
            while($c = mysqli_fetch_assoc($courtList)):
            ?>
                <option value="<?= $c['id'] ?>" <?= ($courtFilter == $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Filter</button>
    </form>
</div>

<div class="card">
    <h3>📊 Booking Report (<?= htmlspecialchars($month); ?>)</h3>

    <table>
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Court</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($res)): 
            $status = strtolower($row['status']);
        ?>
        <tr>
            <td><?= date("F d, Y", strtotime($row['reservation_date'])); ?></td>
            <td><?= htmlspecialchars($row['time_slot']); ?></td>
            <td><?= htmlspecialchars($row['court_name']); ?></td>
            <td>
                <span class="badge <?= $status ?>">
                    <?= strtoupper($row['status']); ?>
                </span>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

</div>

<?php render_footer(); ?>