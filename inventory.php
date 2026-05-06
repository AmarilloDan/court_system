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

$products = mysqli_query($conn, "SELECT * FROM products $where ORDER BY id DESC");

if (!$products) {
    die("Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Inventory</title>
<style>
body { font-family: Arial; background:#f4f7fb; }
.container { padding:30px; }

.table { width:100%; border-collapse: collapse; }
.table th, .table td { padding:10px; border:1px solid #ddd; text-align:center; }

.low { background:#ffe5e5; }
.ok { background:#e8f5e9; }

input { padding:5px; }
button { padding:6px 10px; cursor:pointer; }

.add-box { margin-bottom:15px; }
</style>
</head>

<body>

<div class="container">

<h2>Inventory Management</h2>

<!-- SEARCH -->
<form method="get">
    <input type="text" name="search" placeholder="Search..."
    value="<?php echo htmlspecialchars($search); ?>">
</form>

<!-- ADD PRODUCT -->
<?php if($isAdmin): ?>
<div class="add-box">
<form method="post" action="add_product.php">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" name="stock" placeholder="Stock" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <button>Add Product</button>
</form>
</div>
<?php endif; ?>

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
<input name="name" value="<?php echo htmlspecialchars($p['name']); ?>">
</td>

<td class="<?php echo $p['stock'] < 5 ? 'low':'ok'; ?>">
<input type="number" name="stock" value="<?php echo $p['stock']; ?>">
</td>

<td>
<input type="number" step="0.01" name="price" value="<?php echo $p['price']; ?>">
</td>

<?php if($isAdmin): ?>
<td>
<input type="hidden" name="id" value="<?php echo $p['id']; ?>">
<button type="submit">Save</button>
<a href="delete_product.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Delete this?')">Delete</a>
</td>
<?php endif; ?>

</form>

</tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>