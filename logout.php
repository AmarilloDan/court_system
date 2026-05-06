<?php
require_once __DIR__ . '/includes/init.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Logout Confirmation | Game On</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: url('images/logooo.png') no-repeat center center fixed;
    background-size: cover;
}

.modal-overlay {
    position: fixed;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 999;
}

.modal {
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    width: 400px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

.modal h2 {
    margin-bottom: 15px;
}

.modal p {
    margin-bottom: 25px;
    color: #555;
}

.modal button {
    padding: 12px 20px;
    margin: 5px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-yes {
    background-color: #28a745;
    color: #fff;
}

.btn-no {
    background-color: #dc3545;
    color: #fff;
}

.btn-yes:hover {
    background-color: #218838;
}

.btn-no:hover {
    background-color: #c82333;
}
</style>
</head>

<body>

<div class="modal-overlay">
    <div class="modal">
        <h2>Confirm Logout</h2>
        <p>Are you sure you want to log out?</p>

        <button class="btn-yes" id="yesLogout">Yes, log out</button>
        <button class="btn-no" id="noLogout">Cancel</button>
    </div>
</div>

<script>
const yesBtn = document.getElementById('yesLogout');
const noBtn = document.getElementById('noLogout');

yesBtn.addEventListener('click', () => {
    window.location.href = 'logout_action.php';
});

noBtn.addEventListener('click', () => {
    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        window.location.href = 'admin_dashboard.php';
    <?php else: ?>
        window.location.href = 'user_dashboard.php';
    <?php endif; ?>
});
</script>

</body>
</html>