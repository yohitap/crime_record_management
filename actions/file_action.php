<?php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

requireCivilian();

if($_SERVER["REQUEST_METHOD"]!="POST"){
    redirect("/pages/file_fir.php");
}

$cid = $_SESSION['civilian_id'];

$type = trim($_POST['crime_type'] ?? "");
$description = trim($_POST['description'] ?? "");
$evidenceType = trim($_POST['evidence_type'] ?? "General");
$evidenceDesc = trim($_POST['evidence_description'] ?? "");
$foundAt = trim($_POST['found_at'] ?? "");
$filePath = trim($_POST['storage_path'] ?? "");

if($type=="" || $description==""){
    setFlash("error","Please fill all required fields.");
    redirect("/pages/file_fir.php");
}

/* Generate IDs */
function nextId($conn,$table,$column,$start){
    $r=$conn->query("SELECT IFNULL(MAX($column),$start)+1 AS id FROM $table");
    return (int)$r->fetch_assoc()['id'];
}

$firId = nextId($conn,"fir","FIR_ID",300);
$invId = nextId($conn,"investigation","Inv_ID",400);
$evidenceId = nextId($conn,"evidence","Evidence_ID",500);
$fileId = nextId($conn,"files","File_ID",600);

/* Simple assignment */
$station=$conn->query("SELECT Station_ID FROM police_station ORDER BY Station_ID LIMIT 1")->fetch_assoc();
$officer=$conn->query("SELECT Officer_ID FROM police_officer ORDER BY Officer_ID LIMIT 1")->fetch_assoc();

$stationId=$station['Station_ID'];
$officerId=$officer['Officer_ID'];

$conn->begin_transaction();

try{

$stmt=$conn->prepare("
INSERT INTO fir
(FIR_ID,Date_Filed,Type_of_Crime,Status,C_ID,Station_ID,Officer_ID,Description)
VALUES(?,CURDATE(),?,'Open',?,?,?,?)
");
$stmt->bind_param("isiiis",$firId,$type,$cid,$stationId,$officerId,$description);
$stmt->execute();
$stmt->close();

$stmt=$conn->prepare("
INSERT INTO investigation
(Inv_ID,Current_Stage,Start_Date,End_Date,FIR_ID,Officer_ID)
VALUES(?, 'Initial Review', CURDATE(), NULL, ?, ?)
");
$stmt->bind_param("iii",$invId,$firId,$officerId);
$stmt->execute();
$stmt->close();

$stmt=$conn->prepare("
INSERT INTO evidence
(Evidence_ID,Type,Description,Found_At,Inv_ID)
VALUES(?,?,?,?,?)
");
$stmt->bind_param("isssi",$evidenceId,$evidenceType,$evidenceDesc,$foundAt,$invId);
$stmt->execute();
$stmt->close();

if($filePath!=""){
    $stmt=$conn->prepare("
    INSERT INTO files
    (File_ID,Storage_Path,Access_Level,Timestamp,Inv_ID)
    VALUES(?,?,'Confidential',NOW(),?)
    ");
    $stmt->bind_param("isi",$fileId,$filePath,$invId);
    $stmt->execute();
    $stmt->close();
}

$conn->commit();

setFlash("success","Complaint filed successfully. FIR ID : ".$firId);

redirect("/pages/civilian_dashboard.php");

}catch(Exception $e){

$conn->rollback();

setFlash("error","Unable to file complaint.");

redirect("/pages/file_fir.php");

}
?>