<?php
require_once __DIR__ . '/includes/init.php';
require_role('user');
$conn = db();

$user_id = current_user_id();

/* USER INFO */
$user_q = mysqli_query($conn, "SELECT name, contact_number FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($user_q);

/* TOTAL BOOKINGS */
$totalBookings = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total FROM booking_history WHERE user_id = $user_id
"))['total'] ?? 0;

/* UPCOMING BOOKINGS */
$upcoming = mysqli_query($conn,"
SELECT * FROM booking_history
WHERE user_id = $user_id
AND reservation_date >= CURDATE()
ORDER BY reservation_date ASC
LIMIT 3
");

/* RECENT BOOKINGS */
$recent = mysqli_query($conn,"
SELECT * FROM booking_history
WHERE user_id = $user_id
ORDER BY reservation_date DESC
LIMIT 5
");
?>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f7fb;
    margin: 0;
}

/* LAYOUT */
.wrapper { display: flex; }

/* SIDEBAR */
.sidebar {
    width: 230px;
    background: white;
    height: 100vh;
    padding: 20px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.05);
}

.sidebar h2 { color: #2e7d32; }

.sidebar .user-box {
    background: #e8f5e9;
    padding: 10px;
    border-radius: 10px;
    margin: 15px 0;
}

.sidebar a {
    display: block;
    padding: 10px;
    border-radius: 10px;
    text-decoration: none;
    color: #333;
    margin-bottom: 10px;
}

.sidebar a:hover { background: #e8f5e9; }

/* MAIN */
.main { flex: 1; padding: 25px; }

/* CARD */
.card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.stat {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    color: #2e7d32;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #4caf50;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    text-align: center;
}

tr:nth-child(even) { background: #f9f9f9; }

/* BADGES */
.badge {
    padding: 5px 10px;
    border-radius: 20px;
    color: white;
    font-size: 12px;
}

.completed { background: #4CAF50; }
.pending { background: #ff9800; }
.cancelled { background: #f44336; }

#clock { font-size: 14px; color: #777; }
</style>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>GAME ON</h2>

    <div class="user-box">
        <strong><?php echo htmlspecialchars($user['name']); ?></strong><br>
        USER
    </div>

    <a href="user_dashboard.php">🏠 Dashboard</a>
    <a href="booking_calendar.php">📅 Booking Calendar</a>
    <a href="booking_history.php">📊 Booking History</a>
    <a href="logout.php" style="color:red;">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- HEADER -->
<div class="card">
    <h2>👋 Welcome, <?php echo htmlspecialchars($user['name']); ?></h2>
    <p>📞 <?php echo htmlspecialchars($user['contact_number']); ?></p>
    <div id="clock"></div>
</div>

<!-- STATS -->
<div class="grid">
    <div class="card stat">
        📊 Total Bookings<br><?php echo $totalBookings; ?>
    </div>

    <div class="card stat">
        📅 Upcoming<br><?php echo mysqli_num_rows($upcoming); ?>
    </div>

    <div class="card stat">
        🟢 Active Courts
        <br><?php 
        echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM courts WHERE is_active=1"));
        ?>
    </div>
</div>

<!-- UPCOMING BOOKINGS -->
<div class="card">
    <h3>📅 Upcoming Bookings</h3>

    <table>
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Court</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($upcoming)): ?>
        <tr>
            <td><?php echo $row['reservation_date']; ?></td>
            <td><?php echo $row['time_slot']; ?></td>
            <td><?php echo $row['court']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- RECENT BOOKINGS -->
<div class="card">
    <h3>📊 Recent Booking History</h3>

    <table>
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Court</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($recent)): 
            $status = strtolower($row['status']);
        ?>
        <tr>
            <td><?php echo $row['reservation_date']; ?></td>
            <td><?php echo $row['time_slot']; ?></td>
            <td><?php echo $row['court']; ?></td>
            <td>
                <span class="badge <?php echo $status; ?>">
                    <?php echo strtoupper($row['status']); ?>
                </span>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="booking_history.php">➡ View Full History</a>
</div>

</div>
</div>

<script>
function updateClock(){
    document.getElementById('clock').innerHTML = new Date().toLocaleString();
}
setInterval(updateClock,1000);
updateClock();
</script>