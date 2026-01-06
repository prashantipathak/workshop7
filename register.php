<?php
include "db.php";
$theme = $_COOKIE['theme'] ?? "light";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = $_POST['password'];

    $hashed = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $conn->prepare(
        "INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $student_id, $name, $hashed);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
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
button { background:#4CAF50; color:white; border:none; }
</style>
</head>

<body class="<?= $theme ?>">
<div class="container">
<h2>Student Registration</h2>

<form method="POST">
    Student ID:
    <input type="text" name="student_id" required>

    Name:
    <input type="text" name="name" required>

    Password:
    <input type="password" name="password" required>

    <button type="submit">Register</button>
</form>

<a href="login.php">Go to Login</a>
</div>
</body>
</html>
