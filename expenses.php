<?php
require_once __DIR__ . '/includes/init.php';
require_role('admin');
$conn = db();

if($_SERVER['REQUEST_METHOD']=='POST'){
    $item = $_POST['item'];
    $amount = $_POST['amount'];

    mysqli_query($conn,"
    INSERT INTO expenses(item,amount,created_at)
    VALUES('$item','$amount',NOW())
    ");

    header("Location: admin_dashboard.php");
}
?>

<h2>Expenses</h2>

<form method="post">
<input type="text" name="item" placeholder="Expense Item" required>
<input type="number" step="0.01" name="amount" placeholder="Amount" required>
<button>Add Expense</button>
</form>