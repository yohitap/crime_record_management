<?php
session_start();
require_once __DIR__ . '/../config/functions.php';

$flash = getFlash();
$type = $_GET['type'] ?? 'civilian';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Crime Record Management System</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-container">

<h1>Crime Record Management System</h1>
<p>Government of India</p>

<?php if($flash){ ?>
<div class="alert">
<?= sanitize($flash['message']) ?>
</div>
<?php } ?>

<div style="margin-bottom:20px;">
<a class="btn" href="?type=civilian">Civilian Login</a>
<a class="btn" href="?type=police">Police Login</a>
</div>

<form action="../actions/login_action.php" method="POST">

<input type="hidden" name="login_type" value="<?= $type ?>">

<?php if($type=="civilian"){ ?>

<label>Email</label>
<input
type="email"
name="email"
placeholder="Enter Email"
required>

<label>Password</label>
<input
type="password"
name="password"
placeholder="Enter Password"
required>

<?php } else { ?>

<label>Officer Name</label>
<input
type="text"
name="officer_name"
placeholder="Enter Officer Name"
required>

<label>Badge Number</label>
<input
type="text"
name="badge_number"
placeholder="Enter Badge Number"
required>

<?php } ?>

<br><br>

<button class="btn btn-primary" type="submit">
Login
</button>

<?php if($type=="civilian"){ ?>
<a class="btn" href="register.php">
New User? Register
</a>
<?php } ?>

</form>

<br>

<p style="text-align:center;">
"Justice delayed is justice denied."
</p>

</div>

</body>
</html>
