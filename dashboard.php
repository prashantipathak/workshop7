<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body { font-family: Arial; }
body.light { background:#fff; color:#000; }
body.dark { background:#111; color:#fff; }
.container {
    width:400px; margin:100px auto; padding:20px;
    box-shadow:0 0 10px rgba(0,0,0,0.3);
}
a { margin-right:10px; }
</style>
</head>

<body class="<?= $theme ?>">
<div class="container">
<h2>Welcome, <?= $_SESSION['student_id'] ?></h2>

<a href="preference.php">Change Theme</a>
<a href="logout.php">Logout</a>
</div>
</body>
</html>
