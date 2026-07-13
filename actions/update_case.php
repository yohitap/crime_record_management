<?php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

requirePolice();

if($_SERVER["REQUEST_METHOD"]!="POST"){
    redirect("../pages/police_dashboard.php");
}

$action=$_POST['action'] ?? "";
$firId=intval($_POST['fir_id'] ?? 0);

if($firId<=0){
    setFlash("error","Invalid FIR.");
    redirect("../pages/police_dashboard.php");
}

$conn->begin_transaction();

try{

if($action=="close"){

    $stmt=$conn->prepare("
    UPDATE fir
    SET Status='Closed'
    WHERE FIR_ID=?
    ");
    $stmt->bind_param("i",$firId);
    $stmt->execute();
    $stmt->close();

    $stmt=$conn->prepare("
    UPDATE investigation
    SET Current_Stage='Case Closed',
        End_Date=CURDATE()
    WHERE FIR_ID=?
    ");
    $stmt->bind_param("i",$firId);
    $stmt->execute();
    $stmt->close();

    setFlash("success","Case closed successfully.");
}

elseif($action=="reopen"){

    $stmt=$conn->prepare("
    UPDATE fir
    SET Status='Under Investigation'
    WHERE FIR_ID=?
    ");
    $stmt->bind_param("i",$firId);
    $stmt->execute();
    $stmt->close();

    $stmt=$conn->prepare("
    UPDATE investigation
    SET Current_Stage='Reopened',
        End_Date=NULL
    WHERE FIR_ID=?
    ");
    $stmt->bind_param("i",$firId);
    $stmt->execute();
    $stmt->close();

    setFlash("success","Case reopened successfully.");
}

elseif($action=="update_investigation"){

    $stage=trim($_POST['stage'] ?? '');

    if($stage==""){
        throw new Exception("Stage required");
    }

    $stmt=$conn->prepare("
    UPDATE investigation
    SET Current_Stage=?
    WHERE FIR_ID=?
    ");
    $stmt->bind_param("si",$stage,$firId);
    $stmt->execute();
    $stmt->close();

    $stmt=$conn->prepare("
    UPDATE fir
    SET Status='Under Investigation'
    WHERE FIR_ID=?
      AND Status<>'Closed'
    ");
    $stmt->bind_param("i",$firId);
    $stmt->execute();
    $stmt->close();

    setFlash("success","Investigation updated.");
}

else{
    throw new Exception("Invalid action");
}

$conn->commit();

}catch(Exception $e){

$conn->rollback();
setFlash("error",$e->getMessage());

}

redirect("../pages/case_details.php?id=".$firId);

?>