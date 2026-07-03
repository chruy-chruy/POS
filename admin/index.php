<?php
$page = 'login';
$headerTitle = 'Login';
include "../db_conn.php";

session_start();

if (isset($_SESSION['id'])) {
    header("Location:/pos/pos");
    exit();
}

/* =======================
   SETTINGS
======================= */

// logo
$settings = mysqli_query($conn, "SELECT * FROM settings WHERE id = 1");
$setting = mysqli_fetch_assoc($settings);
$logo = !empty($setting['image']) ? $setting['image'] : 'default.png';

// company name
$settings2 = mysqli_query($conn, "SELECT * FROM settings WHERE id = 3");
$setting2 = mysqli_fetch_assoc($settings2);
$name = !empty($setting2['details']) ? $setting2['details'] : 'Your Company';

// colors
$primaryColor = '#3EB489';
$secondaryColor = '#35393d';

$getColors = mysqli_query($conn, "
    SELECT name, details 
    FROM settings 
    WHERE name IN ('Primary Color','Secondary Color')
");

while ($color = mysqli_fetch_assoc($getColors)) {
    if ($color['name'] == 'Primary Color') {
        $primaryColor = $color['details'];
    }
    if ($color['name'] == 'Secondary Color') {
        $secondaryColor = $color['details'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">

<title><?php echo $name; ?></title>

<style>
body{
    min-height:100vh;
    margin:0;
    display:flex;
    align-items:center;
    justify-content:center;
    background: linear-gradient(135deg, <?php echo $primaryColor; ?>22, #ffffff);
    font-family: system-ui, sans-serif;
}

.login-card{
    width:100%;
    max-width:420px;
    padding:30px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    background:#fff;
}

.login-logo{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:12px;
    border:2px solid <?php echo $primaryColor; ?>;
}

.login-input{
    border-radius:10px;
    padding:12px;
}

.login-btn{
    background: <?php echo $primaryColor; ?>;
    border:none;
    border-radius:10px;
    padding:10px;
    font-weight:600;
}

.login-btn:hover{
    opacity:0.9;
}

.title{
    font-weight:700;
    margin-top:10px;
}

.subtitle{
    font-size:14px;
    color:#666;
}

/* 🌈 Animated Gradient Background */
.animated-bg {
    min-height: 100vh;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(-45deg, 
        <?php echo $primaryColor; ?>, 
        #ffffff, 
        <?php echo $secondaryColor; ?>, 
        #e9f5ff
    );
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
}

/* Animation Keyframes */
@keyframes gradientBG {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

.animated-bg::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255,255,255,0.35);
    backdrop-filter: blur(2px);
    z-index: 0;
}

.login-card {
    position: relative;
    z-index: 1;
}
/* 🌫️ Background Logo Watermark */
.bg-logo {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 0;
    opacity: 0.08; /* adjust visibility */
    animation: floatLogo 6s ease-in-out infinite;
    pointer-events: none;
}

.bg-logo img {
    width: 400px;
    max-width: 80vw;
    height: auto;
}

/* Floating animation */
@keyframes floatLogo {
    0% {
        transform: translate(-50%, -50%) scale(1);
    }
    50% {
        transform: translate(-50%, -52%) scale(1.05);
    }
    100% {
        transform: translate(-50%, -50%) scale(1);
    }
}

.login-card {
    position: relative;
    z-index: 2;
}
.toggle-password{
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #777;
}

.toggle-password:hover{
    color: #3EB489;
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="animated-bg">
<div class="bg-logo">
    <img src="../uploads/<?php echo $logo; ?>" alt="logo">
</div>
<div class="login-card text-center">

    <!-- Logo -->
    <img src="../uploads/<?php echo $logo; ?>" class="login-logo mb-3">

    <!-- Title -->
    <h4 class="title"><?php echo $name; ?></h4>
    <div class="subtitle mb-3">Sign in to continue</div>

    <!-- Error -->
    <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger py-2">
            <?php echo $_GET['error']; ?>
        </div>
    <?php } ?>

    <!-- Form -->
    <form action="../check_login.php" method="POST">

        <input type="text" name="username" class="form-control login-input mb-3"
               placeholder="Username">

        <div class="mb-3 position-relative">
    <input type="password" name="password" id="password"
           class="form-control login-input"
           placeholder="Password">

    <!-- Eye icon -->
    <span class="toggle-password" onclick="togglePassword()">
        <i id="eyeIcon" class="fa-solid fa-eye"></i>
    </span>
</div>
        <button type="submit" class="btn login-btn w-100 text-white">
            Login
        </button>

    </form>

    <div class="mt-3 text-muted" style="font-size:13px;">
        © <?php echo $name; ?> System
    </div>

</div>
<script>
function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        password.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>
</body>
</html>