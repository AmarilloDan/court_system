<?php
require_once __DIR__ . '/includes/init.php';
require_login();
$conn = db();

$user_id = current_user_id();
$message = '';
$error = '';

/* UPDATE ADDRESS */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_address'])) {
    $address = trim($_POST['address']);

    mysqli_query($conn, "
        UPDATE users
        SET address = '" . mysqli_real_escape_string($conn, $address) . "'
        WHERE id = $user_id
    ");

    $message = "Address updated successfully!";
}

/* PHOTO UPLOAD */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_photo'])) {

    if (!isset($_FILES['profile_photo']) || $_FILES['profile_photo']['error'] !== 0) {
        $error = "Please select an image.";
    } else {

        $allowed = ['jpg','jpeg','png','gif','webp'];
        $file_name = $_FILES['profile_photo']['name'];
        $tmp_name  = $_FILES['profile_photo']['tmp_name'];
        $file_size = $_FILES['profile_photo']['size'];

        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $error = "Invalid file type.";
        } elseif ($file_size > 5 * 1024 * 1024) {
            $error = "Max size is 5MB.";
        } else {

            if (!is_dir('uploads')) mkdir('uploads',0777,true);

            $new_name = 'user_'.$user_id.'_'.time().'.'.$ext;
            $destination = 'uploads/'.$new_name;

            if (move_uploaded_file($tmp_name,$destination)) {

                mysqli_query($conn,"
                    UPDATE users
                    SET profile_photo='".mysqli_real_escape_string($conn,$destination)."'
                    WHERE id=$user_id
                ");

                $message = "Profile photo updated!";
            } else {
                $error = "Upload failed.";
            }
        }
    }
}

/* FETCH USER */
$user_q = mysqli_query($conn,"
    SELECT name,email,contact_number,address,profile_photo,created_at
    FROM users
    WHERE id = $user_id
");

$user = mysqli_fetch_assoc($user_q);

$profile_photo = (!empty($user['profile_photo']) && file_exists($user['profile_photo']))
    ? $user['profile_photo']
    : 'assets/images/default-user.png';
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<meta charset="UTF-8">

<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:linear-gradient(135deg,#e8f5e9,#f1f8e9);
}

.container{
    max-width:950px;
    margin:50px auto;
    background:#fff;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 15px 50px rgba(0,0,0,0.15);
}

.back-btn{
    display:inline-block;
    background:#0c63e4;
    color:#fff;
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
}
.back-btn:hover{background: #8E1E1D;}

.header{
    background:#87CEEB;
    color:#fff;
    text-align:center;
    padding:30px;
    position:relative; /* ✅ important for positioning */
}

/* ✅ POSITION BUTTON LEFT INSIDE HEADER */
.header .back-btn{
    position:absolute;
    left:20px;
    top:20px;
}

.content{
    display:grid;
    grid-template-columns:350px 1fr;
}

.left{
    padding:40px;
    text-align:center;
    border-right:1px solid #eee;
}

.left img{
    width:220px;
    height:220px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:25px;
}

.right{
    padding:40px;
}

.info-card{
    background:#fafafa;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
    border-left:5px solid #87CEEB;
}

textarea{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #ccc;
    margin-top:10px;
}

.btn{
    margin-top:10px;
    padding:10px;
    background:#0c63e4;
    color:#fff;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

.message{color:green;margin-bottom:10px;}
.error{color:red;margin-bottom:10px;}

</style>
</head>

<body>

<div class="container">

<div class="header">

   
    <a href="user_dashboard.php" class="back-btn">←</a>

    <h1>👤 My Profile</h1>
</div>

<div class="content">

<div class="left">
<img src="<?= htmlspecialchars($profile_photo) ?>">
<h2><?= htmlspecialchars($user['name']) ?></h2>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="profile_photo" required>
<button name="upload_photo" class="btn">Upload Photo</button>
</form>
</div>

<div class="right">

<?php if($message): ?><div class="message"><?= $message ?></div><?php endif; ?>
<?php if($error): ?><div class="error"><?= $error ?></div><?php endif; ?>

<div class="info-card">
<strong>Email:</strong><br>
<?= htmlspecialchars($user['email']) ?>
</div>

<div class="info-card">
<strong>Contact:</strong><br>
<?= htmlspecialchars($user['contact_number']) ?>
</div>

<div class="info-card">
<strong>Address:</strong>

<form method="POST">
<textarea name="address"><?= htmlspecialchars($user['address']) ?></textarea>
<button name="save_address" class="btn">Save Address</button>
</form>
</div>

<div class="info-card">
<strong>Member Since:</strong><br>
<?= date('F d, Y', strtotime($user['created_at'])) ?>
</div>

</div>

</div>
</div>

</body>
</html>