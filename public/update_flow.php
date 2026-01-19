<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id          = $_POST['id'] ?? null;
$type        = $_POST['type'] ?? '';
$description = $_POST['description'] ?? '';
$amount      = $_POST['amount'] ?? 0;

if (!$id || $type === '' || $description === '' || $amount <= 0) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("
    UPDATE flows 
    SET type = ?, title = ?, amount = ?
    WHERE id = ? AND user_id = ?
");

$stmt->execute([$type, $description, $amount, $id, $_SESSION['user_id']]);

header("Location: dashboard.php");
exit;
