<?php
require_once __DIR__ . '/includes/init.php';
require_login();
$conn = db();

$user_id = current_user_id();

/* =========================
   SAVE DOWNPAYMENT
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['amount'])) {

    $reservation_id = (int) $_POST['reservation_id'];
    $amount = (float) $_POST['amount'];
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $reference = mysqli_real_escape_string($conn, $_POST['reference'] ?? '');

    $proofPath = '';

    if (!empty($_FILES['proof']['name'])) {
        $uploadDir = "uploads/payments/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['proof']['name']);
        $target = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['proof']['tmp_name'], $target)) {
            $proofPath = $target;
        }
    }

    mysqli_query($conn, "
        INSERT INTO payments (reservation_id, user_id, amount, method, reference, proof, status)
        VALUES ($reservation_id, $user_id, $amount, '$method', '$reference', '$proofPath', 'pending')
    ");
}

/* =========================
   USER INFO
========================= */
$user_q = mysqli_query($conn, "
    SELECT id, name, email, address, contact_number, profile_photo, created_at
    FROM users
    WHERE id = $user_id
");
$user = mysqli_fetch_assoc($user_q);

$profile_photo = !empty($user['profile_photo']) && file_exists($user['profile_photo'])
    ? $user['profile_photo']
    : 'assets/images/default-user.png';

/* =========================
   TOTAL BOOKINGS
========================= */
$total_q = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM reservations
    WHERE user_id = $user_id
");
$total = mysqli_fetch_assoc($total_q)['total'] ?? 0;

/* =========================
   UPCOMING BOOKINGS
========================= */
$upcoming = mysqli_query($conn, "
    SELECT 
        r.id,
        r.reservation_date,
        r.time_slot,
        r.status,
        c.name AS court_name,
        COALESCE(p.status, 'unpaid') AS payment_status
    FROM reservations r
    LEFT JOIN courts c ON r.court = c.id
    LEFT JOIN (
        SELECT reservation_id, status
        FROM payments
        ORDER BY id DESC
    ) p ON p.reservation_id = r.id
    WHERE r.user_id = $user_id
    AND r.reservation_date >= CURDATE()
    ORDER BY r.reservation_date ASC, r.time_slot ASC
    LIMIT 5
");

/* =========================
   RECENT BOOKINGS
========================= */
$recent = mysqli_query($conn, "
    SELECT r.reservation_date, r.time_slot, r.status, c.name AS court_name
    FROM reservations r
    LEFT JOIN courts c ON r.court = c.id
    WHERE r.user_id = $user_id
    ORDER BY r.reservation_date DESC, r.time_slot DESC
    LIMIT 5
");

/* =========================
   COURT COUNT
========================= */
$courts = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM courts
    WHERE is_active = 1
");
$court_count = mysqli_fetch_assoc($courts)['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<meta charset="UTF-8">

<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Segoe UI',sans-serif;background:linear-gradient(135deg,#e8f5e9,#f5f7fa);}
.wrapper{display:flex;}

.sidebar{
    width:260px;
    min-height:100vh;
    background:#fff;
    padding:25px;
    box-shadow:0 0 20px rgba(0,0,0,0.08);
}

.logo{
    text-align:center;
    margin-bottom:20px;
}

.logo img{
    width:150px;        
    height:auto;
    display:inline-block;
    background:none;
    border:none;
    object-fit:contain;
}

.user-box{
    text-align:center;
    padding:20px;
    background:#87CEEB;
    color:#fff;
    border-radius:20px;
    margin-bottom:30px;
}

.user-box img{
    width:110px;
    height:110px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:10px;
}

.sidebar a{
    display:block;
    padding:15px;
    margin:10px 0;
    text-decoration:none;
    color:#333;
    border-radius:12px;
}

.sidebar a:hover{
    background:#0c63e4;
    color:#fff;
}

.main{flex:1;padding:30px;}

.card{
    background:#fff;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 8px 30px rgba(0,0,0,0.08);
}

.grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-bottom:25px;
}

.stat{text-align:center;font-weight:bold;}
.stat .number{font-size:40px;margin-top:10px;}

table{width:100%;border-collapse:collapse;}
th{background:#87CEEB;color:#fff;padding:15px;}
td{padding:12px;text-align:center;border-bottom:1px solid #eee;}

.badge{
    padding:6px 14px;
    border-radius:20px;
    color:#fff;
    font-size:12px;
    font-weight:bold;
}

.pending{background:#ff9800;}
.reserved{background:#03a9f4;}
.completed{background:#4caf50;}

.modal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
}

.modal-content{
    position:absolute;
    top:80px;
    right:40px;
    width:350px;
    background:#fff;
    padding:20px;
    border-radius:15px;
}
</style>
</head>

<body>
<div class="wrapper">

<div class="sidebar">

    <div class="logo">
        <img src="images/yeah.png" alt="Court 7 Logo">
    </div>

    <a href="profile.php">👤 My Profile</a>
    <a href="user_dashboard.php">🏠 Dashboard</a>
    <a href="booking_calendar.php">📅 Booking Calendar</a>
    <a href="booking_history.php">📊 Booking History</a>
    <a href="logout.php" style="color:red;">🚪 Logout</a>
</div>

<div class="main">

<div class="card" style="display:flex;justify-content:space-between;align-items:center;">
<h2>Welcome, <?= htmlspecialchars($user['name']); ?> 👋</h2>
<button onclick="openModal()">💳 Downpayment</button>
</div>

<div class="card">
<h2>📅 Upcoming Bookings</h2>

<table>
<tr><th>Date</th><th>Time</th><th>Court</th><th>Status</th><th>Payment</th></tr>

<?php while($row = mysqli_fetch_assoc($upcoming)): ?>
<tr>
<td><?= $row['reservation_date']; ?></td>
<td><?= $row['time_slot']; ?></td>
<td><?= $row['court_name']; ?></td>

<td>
<span class="badge <?= strtolower($row['status']); ?>">
<?= ucfirst($row['status']); ?>
</span>
</td>

<td>
<?php if($row['payment_status'] == 'pending'): ?>
    <span class="badge pending">Pending</span>

<?php elseif($row['payment_status'] == 'approved'): ?>
    <span class="badge completed">Paid</span>

<?php else: ?>
    <button class="payBtn" data-id="<?= $row['id']; ?>">Pay</button>
<?php endif; ?>
</td>

</tr>
<?php endwhile; ?>
</table>
</div>

<div class="modal" id="modal">
<div class="modal-content">

<h3>Downpayment</h3>

<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="reservation_id" id="res_id">

<input type="number" name="amount" required><br><br>

<select name="method">
<option value="GCash">GCash</option>
<option value="Cash">Cash</option>
</select><br><br>

<input type="text" name="reference" placeholder="Reference"><br><br>
<input type="file" name="proof"><br><br>

<button>Submit</button>
</form>

<button onclick="closeModal()">X</button>

</div>
</div>

</div>
</div>

<script>
const modal = document.getElementById("modal");
const resInput = document.getElementById("res_id");

function openModal(){ modal.style.display='block'; }
function closeModal(){ modal.style.display='none'; }

document.querySelectorAll(".payBtn").forEach(btn=>{
    btn.onclick=()=>{
        modal.style.display='block';
        resInput.value = btn.dataset.id;
    }
});
</script>

</body>
</html>