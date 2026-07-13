<?php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

requireCivilian();

$civilianId = $_SESSION['civilian_id'];
$civilianName = $_SESSION['civilian_name'];

$flash = getFlash();

/* Fetch FIRs */

$stmt = $conn->prepare("
SELECT

f.FIR_ID,
f.Type_of_Crime,
f.Status,
f.Date_Filed,

po.Name AS Officer_Name,

ps.Name AS Station_Name

FROM fir f

JOIN police_officer po
ON f.Officer_ID = po.Officer_ID

JOIN police_station ps
ON f.Station_ID = ps.Station_ID

WHERE f.C_ID = ?

ORDER BY f.Date_Filed DESC

");

$stmt->bind_param("i",$civilianId);

$stmt->execute();

$firs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt->close();

?>
<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Civilian Dashboard</title>

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container">

<h1>

Welcome,

<?php echo htmlspecialchars($civilianName); ?>

</h1>

<?php

if($flash){

echo

"<div class='alert'>"

.

htmlspecialchars($flash['message'])

.

"</div>";

}

?>

<div class="dashboard-buttons">

<a class="btn" href="file_fir.php">

File Complaint

</a>

<a class="btn" href="case_details.php">

Track Complaint

</a>

<a class="btn logout" href="../actions/logout.php">

Logout

</a>

</div>

<h2>

My Complaints

</h2>

<table>

<tr>

<th>FIR ID</th>

<th>Crime Type</th>

<th>Status</th>

<th>Officer</th>

<th>Station</th>

<th>Date Filed</th>

</tr>

<?php

foreach($firs as $fir){

?>

<tr>

<td>

<a href="case_details.php?id=<?php echo $fir['FIR_ID'];?>">

<?php echo $fir['FIR_ID'];?>

</a>

</td>

<td>

<?php echo htmlspecialchars($fir['Type_of_Crime']);?>

</td>

<td>

<?php echo htmlspecialchars($fir['Status']);?>

</td>

<td>

<?php echo htmlspecialchars($fir['Officer_Name']);?>

</td>

<td>

<?php echo htmlspecialchars($fir['Station_Name']);?>

</td>

<td>

<?php echo $fir['Date_Filed'];?>

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>