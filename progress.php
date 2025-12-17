<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<?php
include "config/db.php";

$total = $conn->query("SELECT COUNT(*) AS t FROM tasks")->fetch_assoc()['t'];
$done  = $conn->query("SELECT COUNT(*) AS d FROM tasks WHERE status='Completed'")->fetch_assoc()['d'];
$pending = $total - $done;

$percentage = ($total > 0) ? round(($done / $total) * 100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Progress Analytics</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="header">
    <h1>📊 Progress Analytics</h1>
    <p>Visual overview of your study performance</p>
</div>

<nav class="navbar">
    <a href="index.php">Home</a>
    <a href="add_task.php">Add Task</a>
    <a href="tasks.php">View Tasks</a>
    <a href="progress.php">Progress</a>
    <a href="profile.php">Profile</a>
    <a href="contact.php">Contact</a>
</nav>

<div class="stats-container">

    <div class="stat-box">
        <h3>Total Tasks</h3>
        <p><?= $total ?></p>
    </div>

    <div class="stat-box completed">
        <h3>Completed</h3>
        <p><?= $done ?></p>
    </div>

    <div class="stat-box pending">
        <h3>Pending</h3>
        <p><?= $pending ?></p>
    </div>

</div>

<div class="circle-container">
    <div class="circle" style="--percent: <?= $percentage ?>;">
        <span><?= $percentage ?>%</span>
    </div>
    <p>Completion Rate</p>
</div>

</body>
</html>
