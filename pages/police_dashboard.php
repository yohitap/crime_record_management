<?php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

requirePolice();

$flash = getFlash();

$search = trim($_GET['search'] ?? '');
$crime = trim($_GET['crime_type'] ?? '');
$status = trim($_GET['status'] ?? '');
$station = trim($_GET['station'] ?? '');

/* Dashboard Statistics */
$stats = $conn->query("
SELECT
COUNT(*) AS total_fir,
SUM(Status='Open') AS open_cases,
SUM(Status='Closed') AS closed_cases,
SUM(Status='Under Investigation') AS under_cases
FROM fir
")->fetch_assoc();

/* Stations */
$stations = $conn->query("
SELECT Station_ID, Name
FROM police_station
ORDER BY Name
")->fetch_all(MYSQLI_ASSOC);

/* FIR Query */
$sql = "
SELECT
f.FIR_ID,
f.Type_of_Crime,
f.Status,
f.Date_Filed,

c.Name AS Complainant,

po.Name AS Officer_Name,
po.Badge_Number,

ps.Name AS Station_Name

FROM fir f

JOIN civilian c
ON f.C_ID=c.C_ID

JOIN police_officer po
ON f.Officer_ID=po.Officer_ID

JOIN police_station ps
ON f.Station_ID=ps.Station_ID

WHERE 1=1
";

$params=[];
$types="";

if($search!=""){
    $sql.=" AND (
        f.FIR_ID LIKE ?
        OR c.Name LIKE ?
        OR f.Type_of_Crime LIKE ?
    )";
    $s="%".$search."%";
    $params=array_merge($params,[$s,$s,$s]);
    $types.="sss";
}

if($crime!=""){
    $sql.=" AND f.Type_of_Crime=?";
    $params[]=$crime;
    $types.="s";
}

if($status!=""){
    $sql.=" AND f.Status=?";
    $params[]=$status;
    $types.="s";
}

if($station!=""){
    $sql.=" AND f.Station_ID=?";
    $params[]=$station;
    $types.="i";
}

$sql.=" ORDER BY f.Date_Filed DESC";

$stmt=$conn->prepare($sql);

if(count($params)>0){
    $stmt->bind_param($types,...$params);
}

$stmt->execute();

$firs=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Police Dashboard</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Police Dashboard</h1>

<p>
Welcome Officer
<strong><?php echo htmlspecialchars($_SESSION['officer_name']); ?></strong>
|
Station :
<?php echo htmlspecialchars($_SESSION['station_name']); ?>
</p>

<p>
<a href="../actions/logout.php">Logout</a>
</p>

<h2>Statistics</h2>

<ul>
<li>Total FIR : <?php echo $stats['total_fir']; ?></li>
<li>Open : <?php echo $stats['open_cases']; ?></li>
<li>Closed : <?php echo $stats['closed_cases']; ?></li>
<li>Under Investigation : <?php echo $stats['under_cases']; ?></li>
</ul>

<form method="GET">

<input type="text" name="search" placeholder="Search"
value="<?php echo htmlspecialchars($search); ?>">

<select name="crime_type">
<option value="">All Crimes</option>
<option>Theft</option>
<option>Robbery</option>
<option>Fraud</option>
<option>Assault</option>
<option>Cyber Crime</option>
<option>Murder</option>
<option>Others</option>
</select>

<select name="status">
<option value="">All Status</option>
<option>Open</option>
<option>Under Investigation</option>
<option>Closed</option>
</select>

<select name="station">
<option value="">All Stations</option>

<?php foreach($stations as $st){ ?>

<option value="<?php echo $st['Station_ID']; ?>">
<?php echo htmlspecialchars($st['Name']); ?>
</option>

<?php } ?>

</select>

<button type="submit">Filter</button>

</form>

<table border="1" cellpadding="8">

<tr>
<th>FIR ID</th>
<th>Crime</th>
<th>Complainant</th>
<th>Status</th>
<th>Officer</th>
<th>Station</th>
<th>Date</th>
</tr>

<?php foreach($firs as $fir){ ?>

<tr>

<td>
<a href="case_details.php?id=<?php echo $fir['FIR_ID']; ?>">
<?php echo $fir['FIR_ID']; ?>
</a>
</td>

<td><?php echo htmlspecialchars($fir['Type_of_Crime']); ?></td>

<td><?php echo htmlspecialchars($fir['Complainant']); ?></td>

<td><?php echo htmlspecialchars($fir['Status']); ?></td>

<td><?php echo htmlspecialchars($fir['Officer_Name']); ?></td>

<td><?php echo htmlspecialchars($fir['Station_Name']); ?></td>

<td><?php echo htmlspecialchars($fir['Date_Filed']); ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>
