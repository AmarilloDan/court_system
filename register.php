<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/view.php';
$conn = db();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($name=='' || $email=='' || $contact=='' || $password=='') {
        $error = "All fields are required.";
    }
    elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    }
    else {
        $check = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {
            $error = "Email already exists.";
        } else {

            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $role = "user";

            mysqli_query($conn,"
                INSERT INTO users(name,email,contact_number,password,role)
                VALUES('$name','$email','$contact','$hashed','$role')
            ");

            header("Location: index.php");
            exit;
        }
    }
}

render_auth_header('Register | Game On', 'landing-bg');
?>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: url('images/logooo.png') no-repeat center center fixed;
    background-size: cover;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.auth-card {
    width: 100%;
    max-width: 400px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    text-align: center;
}

.auth-card h2 {
    margin-bottom: 40px;
    color: #333;
}

.auth-card input {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 14px;
    transition: 0.2s;
}

.auth-card input:focus {
    border-color: #4e73df;
    outline: none;
    box-shadow: 0 0 5px rgba(78,115,223,0.3);
}

.auth-card button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border: none;
    border-radius: 8px;
    background: #4e73df;
    color: white;
    font-size: 15px;
    cursor: pointer;
    transition: 0.2s;
}

.auth-card button:hover {
    background: #15c157;
}

.alert {
    background: #ffe0e0;
    color: #c0392b;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 14px;
}

.auth-link {
    margin-top: 10px;
    font-size: 19px;
}

.auth-link a {
    color: #4e73df;
    text-decoration: none;
}

.auth-link a:hover {
    text-decoration: underline;
}

/* RESPONSIVE */
@media (max-width: 500px) {
    .auth-card {
        margin: 15px;
        padding: 20px;
    }
}
</style>

<div class="auth-card">

<h2>🏸Create Account</h2>

<?php if($error): ?>
<div class="alert"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="contact" placeholder="Contact Number" required>

<input type="password" id="password" name="password" placeholder="Password" required>

<input type="password" id="confirm" name="confirm_password" placeholder="Confirm Password" required>

<button type="submit">Register</button>

</form>

<div class="auth-link">
    Already have an account? <a href="index.php">Sign In</a>
</div>

</div>

<?php render_auth_footer(); ?>

<script>
const pass = document.getElementById('password');
const confirmPass = document.getElementById('confirm');

confirmPass.addEventListener('input', () => {
    if(pass.value !== confirmPass.value){
        confirmPass.style.borderColor = "red";
    } else {
        confirmPass.style.borderColor = "#ddd";
    }
});
</script>