<?php
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . "/projectknot/config/db.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/projectknot/classes/FlowManager.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$search = $_GET['search'] ?? '';

$flowManager = new FlowManager($pdo);
$flows = $flowManager->getFlows($_SESSION['user_id'], $search);
$summary = $flowManager->getSummary($_SESSION['user_id'],);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flow In and Drains</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/beautify.css">
</head>
<body>

<div id="header">
    <span id="title">Cash in and Drains</span>
    <a href="auth/logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div id="dashboard">
    <div class="determine" id="cashin"><i class="fa-solid fa-suitcase"></i>
        <div>Cash In: ₦<?= number_format($summary['cash_in'], 2) ?></div>
    </div>
    <div class="determine" id="Drains"><i class="fa-regular fa-face-sad-cry"></i>
        <div>Drains: ₦<?= number_format($summary['drains'], 2) ?></div>
    </div>
    <div class="determine" id="Estimate"><i class="fa-solid fa-arrow-up-from-water-pump"></i>
        <div>Estimate: ₦<?= number_format($summary['balance'], 2) ?></div>
    </div>
</div>

<div id="clicks">
    <button class="button" id="New_Flows"><i class="fa-solid fa-plus"></i>New flows</button>
</div>

<form method="GET" id="searchbox">
    <input type="text" name="search" placeholder="Search by label..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>

<table id="fillme">
    <thead>
        <tr>
            <th>Id</th>
            <th>Kind</th>
            <th>Label</th>
            <th>Amount</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($flows as $flow): ?>
        <tr>
            <td><?= $flow['id'] ?></td>
            <td>
                <span class="<?= $flow['type'] === 'income' ? 'receive' : 'spend' ?>">
                    <?= $flow['type'] === 'income' ? 'Cash In' : 'Drains' ?>
                </span>
            </td>
            <td><?= htmlspecialchars($flow['title']) ?></td>
            <td>₦<?= number_format($flow['amount'], 2) ?></td>
            <td class="deleteediticon">
                <a href="edit_flow.php?id=<?= $flow['id'] ?>" class="deditbtn">Edit</a>

                <a href="delete_flow.php?id=<?= $flow['id'] ?>" class="deletebtn">Delete</a>
                
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- this is what makes my pop up come out  -->
<div id="addflowquestions">
    <div id="newname">New Flows</div>
    <form method="POST" action="add_flow.php">
        <div class="options">
            <label for="picks">Kind:</label>
            <select name="category" id="picks">
                <option value="income">Cash In</option>
                <option value="expense">Drains</option>
            </select>
        </div>
        <div class="options">
            <label for="flowin_description">Label:</label>
            <input type="text" name="description" id="flowin_description" required>
        </div>
        <div class="options">
            <label for="flowin_amount">Amount:</label>
            <input type="number" name="amount" id="flowin_amount" required>
        </div>
        <div class="controlpanel">
            <button type="submit" class="button">Add</button>
            <button type="button" class="button-minus" id="cancelflow">Cancel</button>
        </div>
    </form>
</div>

<script>
document.getElementById('New_Flows').addEventListener('click', function(){
    document.getElementById('addflowquestions').style.display = 'block';
});
document.getElementById('cancelflow').addEventListener('click', function(){
    document.getElementById('addflowquestions').style.display = 'none';
});
</script>


</body>
</html>

