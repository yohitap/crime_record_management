<?php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    redirect("/pages/login.php");
}

$loginType = $_POST['login_type'] ?? "";

/* ======================================================
   CIVILIAN LOGIN
====================================================== */

if ($loginType == "civilian") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        setFlash("error", "Please enter Email and Password.");
        redirect("/pages/login.php?type=civilian");
    }

    $stmt = $conn->prepare("
        SELECT *
        FROM civilian
        WHERE Email=?
        AND Password=?
    ");

    $stmt->bind_param("ss", $email, $password);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        $_SESSION['civilian_id'] = $row['C_ID'];
        $_SESSION['civilian_name'] = $row['Name'];
        $_SESSION['civilian_email'] = $row['Email'];

        unset(
            $_SESSION['officer_id'],
            $_SESSION['officer_name']
        );

        $stmt->close();

        redirect("/pages/civilian_dashboard.php");
    }

    $stmt->close();

    setFlash("error","Invalid Email or Password.");
    redirect("/pages/login.php?type=civilian");
}

/* ======================================================
   POLICE LOGIN
====================================================== */

if ($loginType == "police") {

    $name = trim($_POST['officer_name']);
    $badge = trim($_POST['badge_number']);

    if (empty($name) || empty($badge)) {

        setFlash("error","Enter Name and Badge Number.");

        redirect("/pages/login.php?type=police");
    }

    $stmt = $conn->prepare("
        SELECT
            po.*,
            ps.Name AS Station_Name
        FROM police_officer po
        JOIN police_station ps
        ON po.Station_ID = ps.Station_ID
        WHERE
        po.Name=?
        AND po.Badge_Number=?
    ");

    $stmt->bind_param("ss",$name,$badge);

    $stmt->execute();

    $result=$stmt->get_result();

    if($row=$result->fetch_assoc()){

        $_SESSION['officer_id']=$row['Officer_ID'];
        $_SESSION['officer_name']=$row['Name'];
        $_SESSION['badge_number']=$row['Badge_Number'];
        $_SESSION['station_id']=$row['Station_ID'];
        $_SESSION['station_name']=$row['Station_Name'];

        unset(
            $_SESSION['civilian_id'],
            $_SESSION['civilian_name'],
            $_SESSION['civilian_email']
        );

        $stmt->close();

        redirect("/pages/police_dashboard.php");
    }

    $stmt->close();

    setFlash("error","Invalid Officer Credentials.");

    redirect("/pages/login.php?type=police");
}

setFlash("error","Invalid Login Request.");

redirect("/pages/login.php");