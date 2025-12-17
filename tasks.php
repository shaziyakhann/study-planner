<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<?php
include "config/db.php";

if (isset($_GET['done'])) {
    $id = $_GET['done'];
    $conn->query("UPDATE tasks SET status='Completed' WHERE task_id=$id");
}

$result = $conn->query("SELECT * FROM tasks ORDER BY deadline");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Tasks</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>📋 My Study Tasks</h2>

<div class="task-container">

<?php while ($row = $result->fetch_assoc()): ?>
    <div class="task-box <?= $row['status'] == 'Completed' ? 'done' : '' ?>">
        <h3><?= $row['subject'] ?></h3>
        <p><b>Deadline:</b> <?= $row['deadline'] ?></p>
        <p><b>Status:</b> <?= $row['status'] ?></p>

        <?php if ($row['status'] == 'Pending'): ?>
            <a class="btn" href="tasks.php?done=<?= $row['task_id'] ?>">Mark Completed</a>
        <?php else: ?>
            <span class="completed-text">✔ Completed</span>
        <?php endif; ?>
    </div>
<?php endwhile; ?>

</div>

<p><a href="index.php">⬅ Back to Home</a></p>

</body>
</html>
