<?php
require_once __DIR__ . '/includes/init.php';
require_role('admin');
$conn = db();

if(isset($_POST['add_product'])){
    $name  = mysqli_real_escape_string($conn,$_POST['name']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];

    mysqli_query($conn,"INSERT INTO products(name,price,stock) VALUES('$name','$price','$stock')");
}

if(isset($_POST['update_product'])){
    $id    = (int) $_POST['id'];
    $name  = mysqli_real_escape_string($conn,$_POST['name']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];

    mysqli_query($conn,"UPDATE products SET name='$name', price='$price', stock='$stock' WHERE id='$id'");
}

if(isset($_GET['delete_product'])){
    $id = (int) $_GET['delete_product'];
    mysqli_query($conn,"DELETE FROM products WHERE id='$id'");
}

/* =========================
   SALES SYSTEM
========================= */
if(isset($_POST['add_sale'])){
    $customer = mysqli_real_escape_string($conn,$_POST['customer_name']);
    $product_id = (int) $_POST['product_id'];
    $quantity = (int) $_POST['quantity'];

    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$product_id"));

    if($p && $p['stock'] >= $quantity){
        $total = $p['price'] * $quantity;

        mysqli_query($conn,"
            INSERT INTO sales(customer_name, product_name, quantity, total, created_at)
            VALUES('$customer','".$p['name']."','$quantity','$total',NOW())
        ");

        mysqli_query($conn,"UPDATE products SET stock = stock - $quantity WHERE id=".$p['id']);
    }else{
        echo "<script>alert('Not enough stock!');</script>";
    }
}

if(isset($_GET['delete_sale'])){
    $id = (int) $_GET['delete_sale'];
    mysqli_query($conn,"DELETE FROM sales WHERE id='$id'");
}

/* =========================
   FETCH DATA
========================= */
$products = mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC");
$sales    = mysqli_query($conn,"SELECT * FROM sales ORDER BY id DESC");

/* =========================
   SALES CHART DATA
========================= */
$chartQ = mysqli_query($conn,"
    SELECT DATE(created_at) d, SUM(total) t
    FROM sales
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY d
");

$labels=[]; 
$data=[];
while($c=mysqli_fetch_assoc($chartQ)){
    $labels[] = date("D", strtotime($c['d']));
    $data[]   = $c['t'];
}

/* =========================
   BOOKINGS
========================= */
$upcomingBookings = mysqli_query($conn,"
    SELECT r.reservation_date, r.time_slot, r.status,
           u.name AS user_name, c.name AS court_name
    FROM reservations r
    INNER JOIN users u ON r.user_id = u.id
    LEFT JOIN courts c ON r.court = c.id
    WHERE r.reservation_date >= CURDATE()
    ORDER BY r.reservation_date ASC, r.time_slot ASC
    LIMIT 5
");

$recentBookings = mysqli_query($conn,"
    SELECT r.reservation_date, r.time_slot, r.status,
           u.name AS user_name, c.name AS court_name
    FROM reservations r
    INNER JOIN users u ON r.user_id = u.id
    LEFT JOIN courts c ON r.court = c.id
    ORDER BY r.reservation_date DESC, r.time_slot DESC
    LIMIT 5
");

render_header("Admin Dashboard");
?>

<div id="notifBox" style="position:fixed;top:20px;right:20px;background:#ef4444;color:#fff;padding:15px;border-radius:10px;display:none;z-index:999;">
🔔 Player session about to end!
</div>

<div id="notifDropdown" style="position:fixed;top:70px;right:20px;width:300px;background:#fff;border-radius:10px;display:none;z-index:999;box-shadow:0 5px 20px rgba(0,0,0,0.2);">
    <div style="padding:10px;font-weight:bold;border-bottom:1px solid #eee;">Notifications</div>
    <div id="notifList" style="max-height:250px;overflow:auto;"></div>
</div>

<audio id="notifSound">
<source src="https://www.soundjay.com/buttons/sounds/beep-01a.mp3">
</audio>

<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{font-family:Segoe UI;background:#eef2f7;margin:0}
.main{padding:25px}
.topbar{display:flex;justify-content:space-between;margin-bottom:20px}
.btn{padding:10px 15px;border:none;border-radius:10px;cursor:pointer}
.primary{background:#2563eb;color:#fff}
.success{background:#2563eb;color:#fff}
.card{background:#fff;padding:20px;border-radius:15px;margin-bottom:20px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px}
th{background:#2563eb;color:#fff}
.badge{padding:5px 10px;border-radius:20px;color:#fff;font-size:12px;}

.modal{
    display:none;
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,0.5);
    z-index:1000;
}
.modal-content{
    background:#fff;
    width:90%;
    max-width:900px;
    margin:5% auto;
    padding:20px;
    border-radius:10px;
    max-height:80vh;
    overflow-y:auto;
}
.close{
    float:right;
    font-size:22px;
    cursor:pointer;
}
</style>

<div class="topbar">
    <div>
        <button class="btn primary" onclick="openModal('productsModal')">Products</button>
        <button class="btn success" onclick="openModal('salesModal')">Sales</button>
    </div>

   <div style="position:relative;cursor:pointer;" onclick="toggleNotifDropdown()">
<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="#3b3b3b">
    <path d="M3 9.5a9 9 0 1 1 18 0v2.927c0 1.69.475 3.345 1.37 4.778a1.5 1.5 0 0 1-1.272 2.295h-4.625a4.5 4.5 0 0 1-8.946 0H2.902a1.5 1.5 0 0 1-1.272-2.295A9.01 9.01 0 0 0 3 12.43V9.5zm6.55 10a2.5 2.5 0 0 0 4.9 0h-4.9z"/>
</svg>

<span id="notifCount" style="position:absolute;top:-5px;right:-5px;background:red;color:#fff;font-size:14px;padding:3px 6px;border-radius:50%;display:none;">0</span>
</div>
</div>

<div class="card">
<h3>Weekly Sales</h3>
<canvas id="chart"></canvas>
</div>

<div class="card">
<h3>Upcoming Bookings</h3>
<table>
<tr><th>User</th><th>Date</th><th>Time</th><th>Court</th></tr>
<?php while($b=mysqli_fetch_assoc($upcomingBookings)): ?>
<tr>
<td><?= htmlspecialchars($b['user_name']) ?></td>
<td><?= $b['reservation_date'] ?></td>
<td><?= $b['time_slot'] ?></td>
<td><?= htmlspecialchars($b['court_name']) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<div class="card">
<h3>Recent Bookings</h3>
<table>
<tr><th>User</th><th>Date</th><th>Time</th><th>Court</th><th>Status</th></tr>
<?php while($b=mysqli_fetch_assoc($recentBookings)): ?>
<tr>
<td><?= htmlspecialchars($b['user_name']) ?></td>
<td><?= $b['reservation_date'] ?></td>
<td><?= $b['time_slot'] ?></td>
<td><?= htmlspecialchars($b['court_name']) ?></td>
<td><?= strtoupper($b['status']) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

</div>


<div id="productsModal" class="modal">
<div class="modal-content">
<span class="close" onclick="closeModal('productsModal')">&times;</span>

<h3>Products</h3>

<form method="POST">
<input type="text" name="name" placeholder="Product Name" required>
<input type="number" name="price" placeholder="Price" required>
<input type="number" name="stock" placeholder="Stock" required>
<button class="btn primary" name="add_product">Add Product</button>
</form>

<br>

<table>
<tr><th>Name of Product</th><th>Price</th><th>Stock</th><th>Action</th></tr>
<?php 
mysqli_data_seek($products,0);
while($p=mysqli_fetch_assoc($products)): ?>
<tr>
<td><?= $p['name'] ?></td>
<td><?= $p['price'] ?></td>
<td><?= $p['stock'] ?></td>
<td><a href="?delete_product=<?= $p['id'] ?>" class="btn" style="background:#ef4444;color:#fff;">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>

</div>
</div>


<div id="salesModal" class="modal">
<div class="modal-content">
<span class="close" onclick="closeModal('salesModal')">&times;</span>

<h3>Sales</h3>

<form method="POST">
<input type="text" name="customer_name" placeholder="Customer Name" required>

<select name="product_id" required>
<option value="">Select Product</option>
<?php 
mysqli_data_seek($products,0);
while($p=mysqli_fetch_assoc($products)): ?>
<option value="<?= $p['id'] ?>"><?= $p['name'] ?> (Stock: <?= $p['stock'] ?>)</option>
<?php endwhile; ?>
</select>

<input type="number" name="quantity" placeholder="Quantity" required>

<button class="btn success" name="add_sale">Add Sale</button>
</form>

<br>

<table>
<tr><th>Customer</th><th>Product</th><th>Qty</th><th>Total</th><th>Date</th></tr>
<?php 
mysqli_data_seek($sales,0);
while($s=mysqli_fetch_assoc($sales)): ?>
<tr>
<td><?= $s['customer_name'] ?></td>
<td><?= $s['product_name'] ?></td>
<td><?= $s['quantity'] ?></td>
<td><?= $s['total'] ?></td>
<td><?= $s['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</div>
</div>

<script>
/* CHART */
new Chart(document.getElementById('chart'),{
    type:'bar',
    data:{
        labels: <?= json_encode($labels) ?>,
        datasets:[{data: <?= json_encode($data) ?>}]
    }
});

/* MODALS */
function openModal(id){
    document.getElementById(id).style.display='block';
}
function closeModal(id){
    document.getElementById(id).style.display='none';
}
window.onclick=function(e){
    document.querySelectorAll('.modal').forEach(m=>{
        if(e.target===m) m.style.display='none';
    });
}

/* NOTIFICATIONS */
function toggleNotifDropdown(){
    let box=document.getElementById("notifDropdown");
    box.style.display=(box.style.display==="block")?"none":"block";
}

function checkAdminNotifications(){
    fetch('admin_check_time.php')
    .then(res=>res.json())
    .then(data=>{
        let notifBox=document.getElementById("notifBox");
        let notifCount=document.getElementById("notifCount");
        let notifList=document.getElementById("notifList");

        if(data.count>0){
            notifBox.style.display="block";
            notifCount.style.display="block";
            notifCount.innerText=data.count;

            notifList.innerHTML="";
            for(let i=0;i<data.count;i++){
                notifList.innerHTML+=`<div style="padding:10px;border-bottom:1px solid #eee;">
                ⏰ Session about to end
                </div>`;
            }

            document.getElementById("notifSound").play();
        }else{
            notifBox.style.display="none";
            notifCount.style.display="none";
        }
    });
}

setInterval(checkAdminNotifications,30000);
</script>

<?php render_footer(); ?>