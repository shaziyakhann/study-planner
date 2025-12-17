<?php
session_start();
include "config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $result = $conn->query(
        "SELECT * FROM users WHERE username='$u' AND password='$p'"
    );

    if ($result->num_rows == 1) {
        $_SESSION['user'] = $u;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | Study Planner</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">

<div class="login-container">
    <h2>🎓 Student Login</h2>
    <p>Access your personalized study planner</p>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php if ($error): ?>
        <p class="login-error"><?php echo $error; ?></p>
    <?php endif; ?>
</div>

</body>
</html>
