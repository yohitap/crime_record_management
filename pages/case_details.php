<?php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

$isPolice = isset($_SESSION['officer_id']);
$isCivilian = isset($_SESSION['civilian_id']);

if(!$isPolice && !$isCivilian){
    redirect("login.php");
}

$firId = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("
SELECT
f.*,
c.Name AS Civilian_Name,
c.Email,
c.Phone,
c.Address,
po.Name AS Officer_Name,
po.Badge_Number,
po.Officer_Rank,
ps.Name AS Station_Name,
ps.Location
FROM fir f
JOIN civilian c ON f.C_ID=c.C_ID
JOIN police_officer po ON f.Officer_ID=po.Officer_ID
JOIN police_station ps ON f.Station_ID=ps.Station_ID
WHERE f.FIR_ID=?
");
$stmt->bind_param("i",$firId);
$stmt->execute();
$case=$stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$case){
    die("Case not found.");
}

$stmt=$conn->prepare("
SELECT *
FROM investigation
WHERE FIR_ID=?
");
$stmt->bind_param("i",$firId);
$stmt->execute();
$investigation=$stmt->get_result()->fetch_assoc();
$stmt->close();

$evidence=[];
$files=[];

if($investigation){

$invId=$investigation['Inv_ID'];

$stmt=$conn->prepare("SELECT * FROM evidence WHERE Inv_ID=?");
$stmt->bind_param("i",$invId);
$stmt->execute();
$evidence=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$stmt=$conn->prepare("SELECT * FROM files WHERE Inv_ID=?");
$stmt->bind_param("i",$invId);
$stmt->execute();
$files=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Case Details</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

<h1>Case Details</h1>

<h2>FIR Information</h2>

<table border="1" cellpadding="8">
<tr><th>FIR ID</th><td><?= $case['FIR_ID'] ?></td></tr>
<tr><th>Crime Type</th><td><?= htmlspecialchars($case['Type_of_Crime']) ?></td></tr>
<tr><th>Description</th><td><?= nl2br(htmlspecialchars($case['Description'])) ?></td></tr>
<tr><th>Status</th><td><?= htmlspecialchars($case['Status']) ?></td></tr>
<tr><th>Date Filed</th><td><?= $case['Date_Filed'] ?></td></tr>
</table>

<h2>Complainant</h2>

<table border="1" cellpadding="8">
<tr><th>Name</th><td><?= htmlspecialchars($case['Civilian_Name']) ?></td></tr>
<tr><th>Email</th><td><?= htmlspecialchars($case['Email']) ?></td></tr>
<tr><th>Phone</th><td><?= htmlspecialchars($case['Phone']) ?></td></tr>
<tr><th>Address</th><td><?= htmlspecialchars($case['Address']) ?></td></tr>
</table>

<h2>Assigned Officer</h2>

<table border="1" cellpadding="8">
<tr><th>Name</th><td><?= htmlspecialchars($case['Officer_Name']) ?></td></tr>
<tr><th>Badge</th><td><?= htmlspecialchars($case['Badge_Number']) ?></td></tr>
<tr><th>Rank</th><td><?= htmlspecialchars($case['Officer_Rank']) ?></td></tr>
<tr><th>Station</th><td><?= htmlspecialchars($case['Station_Name']) ?></td></tr>
<tr><th>Location</th><td><?= htmlspecialchars($case['Location']) ?></td></tr>
</table>

<h2>Investigation</h2>

<?php if($investigation){ ?>

<table border="1" cellpadding="8">
<tr><th>Current Stage</th><td><?= htmlspecialchars($investigation['Current_Stage']) ?></td></tr>
<tr><th>Start Date</th><td><?= $investigation['Start_Date'] ?></td></tr>
<tr><th>End Date</th><td><?= $investigation['End_Date'] ?: "Not Closed" ?></td></tr>
</table>

<?php } else { ?>

<p>No investigation record.</p>

<?php } ?>

<h2>Evidence</h2>

<table border="1" cellpadding="8">
<tr>
<th>ID</th>
<th>Type</th>
<th>Description</th>
<th>Found At</th>
</tr>

<?php foreach($evidence as $e){ ?>

<tr>
<td><?= $e['Evidence_ID'] ?></td>
<td><?= htmlspecialchars($e['Type']) ?></td>
<td><?= htmlspecialchars($e['Description']) ?></td>
<td><?= htmlspecialchars($e['Found_At']) ?></td>
</tr>

<?php } ?>

</table>

<h2>Files</h2>

<table border="1" cellpadding="8">

<tr>
<th>ID</th>
<th>Storage Path</th>
<th>Access Level</th>
<th>Timestamp</th>
</tr>

<?php foreach($files as $f){ ?>

<tr>
<td><?= $f['File_ID'] ?></td>
<td><?= htmlspecialchars($f['Storage_Path']) ?></td>
<td><?= htmlspecialchars($f['Access_Level']) ?></td>
<td><?= $f['Timestamp'] ?></td>
</tr>

<?php } ?>

</table>

<?php if($isPolice){ ?>

<br>

<form action="../actions/update_case.php" method="POST">

<input type="hidden" name="fir_id" value="<?= $case['FIR_ID'] ?>">

<?php if($case['Status']=="Closed"){ ?>

<input type="hidden" name="action" value="reopen">

<button type="submit">Reopen Case</button>

<?php } else { ?>

<input type="hidden" name="action" value="close">

<button type="submit">Close Case</button>

<?php } ?>

</form>

<?php } ?>

<br>

<a href="<?= $isPolice?'police_dashboard.php':'civilian_dashboard.php' ?>">Back</a>

</div>

</body>
</html>
