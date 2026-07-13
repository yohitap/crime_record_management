<?php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

/* Prevent direct access */

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    redirect("/pages/register.php");
}

/* Receive form data */

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);
$address = trim($_POST['address']);
$phone = trim($_POST['phone']);

/* Validation */

if (
    empty($name) ||
    empty($email) ||
    empty($password) ||
    empty($address) ||
    empty($phone)
) {
    setFlash("error", "Please fill all fields.");
    redirect("/pages/register.php");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlash("error", "Invalid Email Address.");
    redirect("/pages/register.php");
}

/* Check if email already exists */

$stmt = $conn->prepare("
SELECT C_ID
FROM civilian
WHERE Email = ?
");

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $stmt->close();

    setFlash("error", "Email already registered.");

    redirect("/pages/register.php");
}

$stmt->close();

/* Generate next C_ID */

$result = $conn->query("
SELECT IFNULL(MAX(C_ID),100)+1 AS NextID
FROM civilian
");

$row = $result->fetch_assoc();

$newCID = $row['NextID'];

/* Insert new civilian */

$stmt = $conn->prepare("
INSERT INTO civilian
(
C_ID,
Name,
Email,
Password,
Address,
Phone
)
VALUES
(
?,
?,
?,
?,
?,
?
)
");

$stmt->bind_param(
"isssss",
$newCID,
$name,
$email,
$password,
$address,
$phone
);

if ($stmt->execute()) {

    $stmt->close();

    setFlash(
    "success",
    "Registration Successful. Please Login."
    );

    redirect("/pages/login.php?type=civilian");

}

$stmt->close();

setFlash(
"error",
"Registration Failed."
);

redirect("/pages/register.php");
?>