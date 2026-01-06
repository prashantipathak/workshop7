<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    setcookie("theme", $_POST['theme'], time()+86400*30);
    header("Location: dashboard.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
<title>Theme Preference</title>
<style>
body { font-family: Arial; }
body.light { background:#fff; color:#000; }
body.dark { background:#111; color:#fff; }
.container {
    width:350px; margin:100px auto; padding:20px;
    box-shadow:0 0 10px rgba(0,0,0,0.3);
}
select, button {
    width:100%; padding:8px; margin-top:10px;
}
</style>
</head>

<body class="<?= $theme ?>">
<div class="container">
<h2>Select Theme</h2>

<form method="POST">
    <select name="theme">
        <option value="light">Light Mode</option>
        <option value="dark">Dark Mode</option>
    </select>
    <button type="submit">Save</button>
</form>
</div>
</body>
</html>
