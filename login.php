<?php
session_start();
include "db.php";
$theme = $_COOKIE['theme'] ?? "light";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT password FROM students WHERE student_id=?"
    );
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['student_id'] = $student_id;
            header("Location: dashboard.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body { font-family: Arial; }
body.light { background:#fff; color:#000; }
body.dark { background:#111; color:#fff; }
.container {
    width:350px; margin:100px auto; padding:20px;
    box-shadow:0 0 10px rgba(0,0,0,0.3);
}
input, button {
    width:100%; padding:8px; margin-top:10px;
}
button { background:#2196F3; color:white; border:none; }
</style>
</head>

<body class="<?= $theme ?>">
<div class="container">
<h2>Student Login</h2>

<form method="POST">
    Student ID:
    <input type="text" name="student_id" required>

    Password:
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<a href="register.php">Register</a>
</div>
</body>
</html>
