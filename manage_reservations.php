<?php
require_once __DIR__ . '/includes/init.php';
require_role('admin');
$conn = db();

/* =========================
   DELETE RESERVATION
========================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM reservations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_reservations.php?deleted=1");
    exit();
}

/* =========================
   UPDATE STATUS
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status_update'])) {

    $id = (int) $_POST['reservation_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn, "
        UPDATE reservations 
        SET status = '$status'
        WHERE id = $id
    ");

    header("Location: manage_reservations.php?updated=1");
    exit();
}

/* =========================
   SEARCH
========================= */
$search = $_GET['search'] ?? '';
$where = '';

if (!empty($search)) {
    $safe = mysqli_real_escape_string($conn, $search);

    $where = "
        WHERE
            u.name LIKE '%$safe%' OR
            u.email LIKE '%$safe%' OR
            u.contact_number LIKE '%$safe%' OR
            u.address LIKE '%$safe%' OR
            r.court LIKE '%$safe%' OR
            r.status LIKE '%$safe%'
    ";
}

/* =========================
   FETCH RESERVATIONS
========================= */
$sql = "
    SELECT
        r.*,
        u.id AS user_id,
        u.name,
        u.email,
        u.contact_number,
        u.address,
        u.profile_photo
    FROM reservations r
    INNER JOIN users u ON r.user_id = u.id
    $where
    ORDER BY r.reservation_date DESC, r.time_slot DESC
";

$reservations = mysqli_query($conn, $sql);

render_header('Manage Reservations');
?>

<style>
/* 🔥 YOUR ORIGINAL CSS (UNCHANGED) */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f7fb;
}
.container{ padding:30px; }
.card{
    background:#fff;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}
h2{ margin-bottom:20px; }
.search-box input{
    width:50%;
    padding:12px;
    border-radius:10px;
    border:1px solid #ddd;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th{
    background:#4e73df;
    color:#fff;
    padding:12px;
}
td{
    padding:12px;
    border-bottom:1px solid #eee;
}
.user-cell{
    display:flex;
    align-items:center;
    gap:10px;
}
.user-cell img{
    width:50px;
    height:50px;
    border-radius:50%;
    object-fit:cover;
}
.btn{
    padding:8px 14px;
    border:none;
    border-radius:8px;
    color:#fff;
    cursor:pointer;
}
.btn-view{ background:#36b9cc; }
.btn-delete{ background:#e74a3b; }

/* MODAL */
.modal{
    display:none;
    position:fixed;
    z-index:999;
    left:0; top:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.6);
}
.modal-content{
    background:#fff;
    margin:5% auto;
    padding:25px;
    width:400px;
    border-radius:15px;
    text-align:center;
    position:relative;
}
.modal-img{
    width:100px;
    height:100px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:10px;
}
.close{
    position:absolute;
    right:15px;
    top:10px;
    font-size:22px;
    cursor:pointer;
}
</style>

<div class="container">
<div class="card">

<h2>Reservation Management</h2>

<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
</form>

<?php if(isset($_GET['deleted'])): ?>
<p style="color:green;">Deleted successfully</p>
<?php endif; ?>

<?php if(isset($_GET['updated'])): ?>
<p style="color:green;">Status updated successfully</p>
<?php endif; ?>

<table>
<tr>
<th>User</th>
<th>Contact</th>
<th>Address</th>
<th>Court</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php while($r = mysqli_fetch_assoc($reservations)): ?>

<?php
$photo = (!empty($r['profile_photo']) && file_exists($r['profile_photo']))
    ? $r['profile_photo']
    : 'assets/images/default-user.png';
?>

<tr>
<td>
<div class="user-cell">
<img src="<?= htmlspecialchars($photo) ?>">
<div>
<strong><?= htmlspecialchars($r['name']) ?></strong><br>
<small><?= htmlspecialchars($r['email']) ?></small>
</div>
</div>
</td>

<td><?= htmlspecialchars($r['contact_number']) ?></td>
<td><?= htmlspecialchars($r['address']) ?></td>
<td><?= htmlspecialchars($r['court']) ?></td>
<td><?= htmlspecialchars($r['reservation_date']) ?></td>
<td><?= htmlspecialchars($r['time_slot']) ?></td>

<td>
<form method="POST">
<input type="hidden" name="reservation_id" value="<?= $r['id'] ?>">

<select name="status" onchange="this.form.submit()">
<option value="cancelled" <?= $r['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
<option value="reserved" <?= $r['status']=='reserved'?'selected':'' ?>>Reserved</option>
<option value="completed" <?= $r['status']=='completed'?'selected':'' ?>>Completed</option>
</select>

<input type="hidden" name="status_update" value="1">
</form>
</td>

<td>
<button class="btn btn-view view-btn"
data-name="<?= htmlspecialchars($r['name']) ?>"
data-email="<?= htmlspecialchars($r['email']) ?>"
data-contact="<?= htmlspecialchars($r['contact_number']) ?>"
data-address="<?= htmlspecialchars($r['address']) ?>"
data-photo="<?= htmlspecialchars($photo) ?>">
View
</button>

<a href="?delete=<?= $r['id'] ?>" class="btn btn-delete"
onclick="return confirm('Delete this?')">
Delete
</a>
</td>
</tr>

<?php endwhile; ?>
</table>

</div>
</div>

<div id="profileModal" class="modal">
<div class="modal-content">
<span class="close">&times;</span>
<img id="modalPhoto" class="modal-img">
<h3 id="modalName"></h3>
<p id="modalEmail"></p>
<p><b>Contact:</b> <span id="modalContact"></span></p>
<p><b>Address:</b> <span id="modalAddress"></span></p>
</div>
</div>

<script>
const modal = document.getElementById("profileModal");
const closeBtn = document.querySelector(".close");

document.querySelectorAll(".view-btn").forEach(btn => {
btn.addEventListener("click", function(){
document.getElementById("modalName").innerText = this.dataset.name;
document.getElementById("modalEmail").innerText = this.dataset.email;
document.getElementById("modalContact").innerText = this.dataset.contact;
document.getElementById("modalAddress").innerText = this.dataset.address;
document.getElementById("modalPhoto").src = this.dataset.photo;
modal.style.display = "block";
});
});

closeBtn.onclick = () => modal.style.display = "none";
window.onclick = (e) => { if (e.target == modal) modal.style.display = "none"; };
</script>

<?php render_footer(); ?>