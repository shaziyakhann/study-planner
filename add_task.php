<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<?php
include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject  = $_POST["subject"];
    $deadline = $_POST["deadline"];

    $sql = "INSERT INTO tasks (subject, deadline) 
            VALUES ('$subject', '$deadline')";

    if ($conn->query($sql)) {
        echo "✅ Task Added Successfully";
    } else {
        echo "❌ Error Adding Task";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Study Task</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>📝 Add Study Task</h2>

<form method="post">
    <input type="text" name="subject" placeholder="Subject Name" required>
    <input type="date" name="deadline" required>
    <button type="submit">Add Task</button>
</form>

<p><a href="index.php">⬅ Back to Home</a></p>

</body>
</html>
