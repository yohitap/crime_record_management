<?php
session_start();
require_once __DIR__ . '/../config/functions.php';

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Crime Record Management System</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-container">

<h1>Crime Record Management System</h1>
<p>Create a Civilian Account</p>

<?php if($flash){ ?>
<div class="alert">
<?= sanitize($flash['message']) ?>
</div>
<?php } ?>

<form action="../actions/register_action.php" method="POST">

<label>Full Name</label>
<input type="text" name="name" required placeholder="Enter Full Name">

<label>Email</label>
<input type="email" name="email" required placeholder="Enter Email">

<label>Password</label>
<input type="password" name="password" required placeholder="Create Password">

<label>Address</label>
<textarea name="address" rows="3" required placeholder="Enter Address"></textarea>

<label>Phone Number</label>
<input type="text" name="phone" required placeholder="Enter Phone Number">

<br><br>

<button class="btn btn-primary" type="submit">
Register
</button>

<a class="btn" href="login.php?type=civilian">
Already Registered? Login
</a>

</form>

<br>

<p style="text-align:center;">
"Together, citizens and law enforcement build a safer society."
</p>

</div>

</body>
</html>
