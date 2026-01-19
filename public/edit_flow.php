<?php
session_start();
require_once "../config/db.php";
require_once "../classes/FlowManager.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php");
    exit;
}

// fetch flow
$stmt = $pdo->prepare("SELECT * FROM flows WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$flow = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$flow) {
    header("Location: dashboard.php");
    exit;
}
?>


<h2>Edit Flow</h2>

<form method="POST" action="update_flow.php">
    <input type="hidden" name="id" value="<?= $flow['id'] ?>">

    <label>Kind</label>
    <select name="type">
        <option value="income" <?= $flow['type'] === 'income' ? 'selected' : '' ?>>Cash In</option>
        <option value="expense" <?= $flow['type'] === 'expense' ? 'selected' : '' ?>>Drains</option>
    </select>

    <label>Label</label>
    <input type="text" name="description" value="<?= htmlspecialchars($flow['title']) ?>" required>

    <label>Amount</label>
    <input type="number" name="amount" value="<?= $flow['amount'] ?>" required>

    <button type="submit">Update</button>
</form>
