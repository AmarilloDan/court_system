<?php
require_once __DIR__ . '/includes/init.php';
require_login();
$conn = db();

$user_id = current_user_id();

$query = mysqli_query($conn, "
    SELECT reservation_date, time_slot 
    FROM reservations 
    WHERE user_id = $user_id 
    AND reservation_date = CURDATE()
    AND status = 'reserved'
    ORDER BY id DESC LIMIT 1
");

$data = mysqli_fetch_assoc($query);

if(!$data){
    echo json_encode(['status'=>'none']);
    exit;
}

$timeSlot = explode('-', $data['time_slot']);
$endTime = trim($timeSlot[1]);

$endDateTime = strtotime($data['reservation_date'] . ' ' . $endTime);
$now = time();

$diff = ($endDateTime - $now) / 60; // minutes

if($diff <= 20 && $diff > 0){
    echo json_encode(['status'=>'warning']);
} elseif($diff <= 0){
    echo json_encode(['status'=>'timeout']);
} else {
    echo json_encode(['status'=>'ok']);
}