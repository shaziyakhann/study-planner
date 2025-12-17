<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Personalized Study Planner</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="header">
    <h1>📘 Personalized Study Planner</h1>
    <p>Organize your studies, track progress, and achieve your goals efficiently.</p>
</div>

<nav class="navbar">
    <a href="index.php">Home</a>
    <a href="add_task.php">Add Task</a>
    <a href="tasks.php">View Tasks</a>
    <a href="progress.php">Progress</a>
    <a href="contact.php">Contact</a>
    <a href="logout.php">Logout</a>


</nav>

<div class="intro">
    <h2>Why use this Study Planner?</h2>
    <p>
        This portal helps students plan their daily study activities,
        monitor task completion, and analyze learning progress
        using interactive dashboards.
    </p>
</div>

<div class="feature-container">

    <div class="feature-box">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
        <h3>Add Study Tasks</h3>
        <p>Create and manage your study schedule easily.</p>
        <a href="add_task.php" class="btn">Add Task</a>
    </div>

    <div class="feature-box">
        <img src="https://cdn-icons-png.flaticon.com/512/2921/2921222.png">
        <h3>View & Update Tasks</h3>
        <p>Track deadlines and mark tasks as completed.</p>
        <a href="tasks.php" class="btn">View Tasks</a>
    </div>

    <div class="feature-box">
        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828911.png">
        <h3>Progress Analytics</h3>
        <p>Visualize your learning progress clearly.</p>
        <a href="progress.php" class="btn">View Progress</a>
    </div>
    <div class="feature-box">
    <img src="https://cdn-icons-png.flaticon.com/512/1077/1077114.png">
    <h3>User Profile</h3>
    <p>View personal study statistics and details.</p>
    <a href="profile.php" class="btn">View Profile</a>
</div>


</div>

</body>
</html>
