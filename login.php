<?php
require_once __DIR__ . '/includes/init.php';

header('Location: index.php');
exit;
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Game On | Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">

    <div class="left">
        <img src="images/logo.png" class="logo">
        <h1>Game On</h1>
        <p>Level up your experience</p>
    </div>

    <div class="right">
        <div class="card">

            <h2>Welcome Back</h2>
            <p class="subtitle">Login to continue</p>

            <form method="POST">

                <div class="input-group">
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>

                <div class="input-group">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>

                <button class="btn">Sign In</button>

                <a href="register.php" class="link">Create Account</a>

            </form>

        </div>
    </div>

</div>

<script src="script.js"></script>
</body>
</html>