<?php
session_start();

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/view.php';
require_once __DIR__ . '/config/admin.php';
$conn = db();

/* ================= REDIRECT ================= */
if (isset($_SESSION['role'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php'));
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Please enter your email and password.";
    } else {

        /* ADMIN */
        if ($email === ADMIN_EMAIL && $password === ADMIN_PASSWORD) {
            $_SESSION['id'] = 0;
            $_SESSION['name'] = ADMIN_NAME;
            $_SESSION['role'] = 'admin';

            header('Location: admin_dashboard.php');
            exit();
        }

        $stmt = mysqli_prepare($conn, "SELECT id, name, role, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && $user = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $user['password'])) {

                $_SESSION['id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                header('Location: ' . ($user['role'] === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php'));
                exit();
            }
        }

        $error = "Incorrect email or password.";
    }
}

render_auth_header('Sign In | GameOn');
?>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: url(images/logooo.png);
    background-size: cover;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-card{
    width: 100%;
    max-width: 900px;
    background: #fff;
    padding: 40px 70px;
    border-radius: 15px;
    text-align: center;
}

.title{
    text-align:center;
    font-size:24px;
    font-weight:700;
    color:#4e73df;
}

.subtitle{
    text-align:center;
    font-size:15px;
    color:black;
    margin-top:5px;
    margin-bottom:20px;
}

.alert{
    background:#ffe6e6;
    color:#b00020;
    padding:10px;
    border-radius:8px;
    font-size:13px;
    margin-bottom:15px;
    text-align:center;
}

.group{
    margin-bottom:20px;
}
.group label{
    font-size:13px;
    color:#444;
}
.group input{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
}
.group input:focus{
    border-color:#16a34a;
}

.pass{
    position:relative;
}
.pass span{
    position:absolute;
    right:10px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    font-size:14px;
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#4e73df;
    color:white;
    font-weight:600;
    cursor:pointer;
    margin-top:10px;
}
.btn:hover{
    background:#16a34a;
}

.link-btn{
    display:block;
    text-align:center;
    margin-top:10px;
    padding:12px;
    border-radius:8px;
    border:1px solid #4e73df;
    color:#4e73df;
    text-decoration:none;
    font-weight:600;
}
.link-btn:hover{
    background:#16a34a;
    color:white;
}

.footer{
    text-align:center;
    font-size:12px;
    color:#888;
    margin-top:15px;
}
</style>

<div class="login-card">

    <div class="title">🏸Game On</div>
    <div class="subtitle">Court 7</div>

    <div class="footer">Management and Reservation System</div>

    <?php if (!empty($error)) : ?>
        <div class="alert">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <div class="group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="group pass">
            <label>Password</label>
            <input type="password" name="password" id="password" placeholder="Enter password" required>
        </div>

        <button class="btn" type="submit">Sign In</button>

        <a href="register.php" class="link-btn">
            Create New Account
        </a>

    </form>

</div>

<script>
function togglePass(){
    let p = document.getElementById("password");
    p.type = (p.type === "password") ? "text" : "password";
}
</script>

<?php render_auth_footer(); ?>