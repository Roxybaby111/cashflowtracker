<?php
session_start();
require_once "../config/db.php";
require_once "../classes/FlowManager.php";
require_once "../classes/flow.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // this will get my value form safely 
    $type   = $_POST['category'] ?? '';
    $description = $_POST['description'] ?? '';
    $amount      = $_POST['amount'] ?? 0;

    if ($type === '' || $description === '' || $amount <= 0) {
        header("Location: dashboard.php");
        exit;
    }

    
    // $type = ($category === 'Cash In') ?'income':'expense';

    // start up my flow object here
    $flow = new flow($_SESSION['user_id'], $type, $description, $amount);

    // it will save to mama_saheed database
    $flowManager = new FlowManager($pdo);
    $flowManager->addflow($flow);

    header("Location: dashboard.php");
    exit;
}
?>
