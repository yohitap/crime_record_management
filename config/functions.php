<?php
/* Common helper functions */

function redirect($url){
    header("Location: ".$url);
    exit();
}

function setFlash($type,$message){
    $_SESSION['flash']=[
        "type"=>$type,
        "message"=>$message
    ];
}

function getFlash(){
    if(isset($_SESSION['flash'])){
        $msg=$_SESSION['flash'];
        unset($_SESSION['flash']);
        return $msg;
    }
    return null;
}

function sanitize($text){
    return htmlspecialchars((string)$text,ENT_QUOTES,'UTF-8');
}

function requireCivilian(){
    if(!isset($_SESSION['civilian_id'])){
        setFlash("error","Please login as Civilian.");
        redirect("../pages/login.php?type=civilian");
    }
}

function requirePolice(){
    if(!isset($_SESSION['officer_id'])){
        setFlash("error","Please login as Police Officer.");
        redirect("../pages/login.php?type=police");
    }
}

function statusBadgeClass($status){
    switch($status){
        case "Open":
            return "badge-open";
        case "Closed":
            return "badge-closed";
        case "Under Investigation":
            return "badge-investigation";
        default:
            return "badge-default";
    }
}
?>