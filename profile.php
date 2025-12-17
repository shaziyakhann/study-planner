<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<?php
include "config/db.php";

$totalResult = $conn->query("SELECT COUNT(*) AS total FROM tasks");
$doneResult  = $conn->query("SELECT COUNT(*) AS done FROM tasks WHERE status='Completed'");

$total = $totalResult->fetch_assoc()['total'];
$done  = $doneResult->fetch_assoc()['done'];

$percentage = ($total > 0) ? round(($done / $total) * 100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile - Study Planner</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="header">
    <h1>👤 User Profile</h1>
    <p>Personal study overview</p>
</div>


<nav class="navbar">
    <a href="index.php">Home</a>
    <a href="add_task.php">Add Task</a>
    <a href="tasks.php">View Tasks</a>
    <a href="progress.php">Progress</a>
    <a href="profile.php">Profile</a>
    <a href="contact.php">Contact</a>
</nav>

<div class="profile-container">

    <div class="profile-card">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="User">
        <h2>Student Name</h2>
        <p><b>Course:</b> B.Tech / B.Sc / MCA</p>
        <p><b>Department:</b> Computer Science</p>
        <p><b>Email:</b> student@example.com</p>
    </div>

    <div class="profile-stats">
        <h3>📊 Study Statistics</h3>
        <p>Total Tasks: <b><?php echo $total; ?></b></p>
        <p>Completed Tasks: <b><?php echo $done; ?></b></p>
        <p>Completion Rate: <b><?php echo $percentage; ?>%</b></p>

        <div class="progress-bar">
            <div class="progress-fill" style="width: <?php echo $percentage; ?>%;">
                <?php echo $percentage; ?>%
            </div>
        </div>
    </div>

</div>

</body>
</html>
