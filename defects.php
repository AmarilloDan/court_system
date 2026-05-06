<?php
require_once __DIR__ . '/includes/init.php';
require_role('admin');
$conn = db();

$products = mysqli_query($conn,"SELECT * FROM products");

if($_SERVER['REQUEST_METHOD']=='POST'){
    $pid = $_POST['product_id'];
    $qty = $_POST['qty'];
    $reason = $_POST['reason'];

    mysqli_query($conn,"
    INSERT INTO defects(product_id,quantity,reason,created_at)
    VALUES('$pid','$qty','$reason',NOW())
    ");

    mysqli_query($conn,"UPDATE products SET stock = stock - $qty WHERE id=$pid");

    header("Location: admin_dashboard.php");
}
?>

<h2>Defective Products</h2>

<form method="post">
<select name="product_id">
<?php while($p=mysqli_fetch_assoc($products)): ?>
<option value="<?php echo $p['id']; ?>"><?php echo $p['name']; ?></option>
<?php endwhile; ?>
</select>

<input type="number" name="qty" placeholder="Quantity" required>
<input type="text" name="reason" placeholder="Reason" required>
<button>Submit</button>
</form>