<?php
require_once __DIR__ . '/includes/init.php';
require_role('admin');
$conn = db();

$bookings = mysqli_query($conn, "
SELECT 
    b.*,
    u.name,
    u.email,
    u.contact_number
FROM booking_history b
JOIN users u ON b.user_id = u.id
ORDER BY b.reservation_date DESC
");
?>

<h2>All Bookings</h2>

<table border="1" width="100%" cellpadding="10">
<tr>
    <th>User</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Date</th>
    <th>Time</th>
    <th>Court</th>
    <th>Status</th>
</tr>

<?php while($b=mysqli_fetch_assoc($bookings)): ?>
<tr>
    <td><?= $b['name'] ?></td>
    <td><?= $b['email'] ?></td>
    <td><?= $b['contact_number'] ?></td>
    <td><?= $b['reservation_date'] ?></td>
    <td><?= $b['time_slot'] ?></td>
    <td><?= $b['court'] ?></td>
    <td><?= $b['status'] ?></td>
</tr>
<?php endwhile; ?>

</table>