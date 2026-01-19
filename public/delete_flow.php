<?php
session_start();
require_once "../config/db.php";
require_once "../classes/FlowManager.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $flowManager = new FlowManager($pdo);
    $flowManager->deleteflow($id);
}

header("Location: dashboard.php");
exit;

