<?php
require_once __DIR__ . '/includes/init.php';
require_login();
$conn = db();

$isAdmin = current_user_role() === 'admin';

$search = $_GET['search'] ?? '';
$where = '';

if (!empty($search)) {
    $safe = mysqli_real_escape_string($conn, $search);
    $where = "WHERE name LIKE '%$safe%'";
}

$query = "SELECT * FROM products $where ORDER BY id DESC";
$products = mysqli_query($conn, $query);

if (!$products) {
    die("Query Error: " . mysqli_error($conn));
}

render_header('Inventory');
?>

<style>
.container { padding:30px; }

.table {
    width:100%;
    border-collapse: collapse;
}

.table th, .table td {
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

.table tr:hover {
    background:#f1f1f1;
}

/* INPUT */
.inline-input {
    border:1px solid #ccc;
    border-radius:5px;
    padding:5px;
    width:90%;
}

/* STOCK COLORS */
.low { background:#ffe5e5; }
.ok { background:#e8f5e9; }

/* HEADER */
.header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

/* SEARCH */
.search-box input {
    padding:8px;
    border-radius:5px;
    border:1px solid #ccc;
}

.search-box input:focus {
    outline:none;
    border:1px solid #007bff;
}

/* BUTTON */
.btn.save {
    background:#4CAF50;
    color:white;
    border:none;
    padding:6px 10px;
    border-radius:5px;
    cursor:pointer;
}

.btn.save:hover {
    background:#45a049;
}
</style>

<div class="container">

<div class="header">
    <h2>Inventory Management</h2>

    <form method="get" class="search-box">
        <input type="text" name="search" placeholder="Search product..."
        value="<?php echo htmlspecialchars($search); ?>">
    </form>
</div>

<table class="table">

<tr>
<th>ID</th>
<th>Name</th>
<th>Stock</th>
<th>Price</th>
<?php if($isAdmin): ?><th>Action</th><?php endif; ?>
</tr>

<?php while($p = mysqli_fetch_assoc($products)): ?>

<tr>
<form method="post" action="update_product.php">

<td><?php echo $p['id']; ?></td>

<td>
<input type="text" name="name"
value="<?php echo htmlspecialchars($p['name']); ?>" class="inline-input">
</td>

<td class="<?php echo ($p['stock'] < 5) ? 'low' : 'ok'; ?>">
<input type="number" name="stock"
value="<?php echo $p['stock']; ?>" class="inline-input">
</td>

<td>
<input type="number" step="0.01" name="price"
value="<?php echo $p['price']; ?>" class="inline-input">
</td>

<?php if($isAdmin): ?>
<td>
<input type="hidden" name="id" value="<?php echo $p['id']; ?>">
<button type="submit" class="btn save">Save</button>
</td>
<?php endif; ?>

</form>
</tr>

<?php endwhile; ?>

</table>

</div>

<?php render_footer(); ?>