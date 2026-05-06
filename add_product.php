<?php
require_once __DIR__ . '/includes/init.php';
require_login();
$conn = db();

if (current_user_role() !== 'admin') {
    die("Unauthorized");
}

$name = $_POST['name'];
$stock = $_POST['stock'];
$price = $_POST['price'];

$stmt = mysqli_prepare($conn, "INSERT INTO products (name, stock, price) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sid", $name, $stock, $price);
mysqli_stmt_execute($stmt);

header("Location: inventory.php");
exit;