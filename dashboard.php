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
<link rel="stylesheet" href="style.css">
<style>
body {
    background: <?= $theme == "dark" ? "#1e1e2f" : "#eef2f7" ?>;
    color: <?= $theme == "dark" ? "#ffffff" : "#000000" ?>;
}
</style>
</head>
<body>

<div class="card">
<h2>Welcome <?= htmlspecialchars($_SESSION['student_id']) ?></h2>
<p>Theme: <strong><?= strtoupper($theme) ?></strong></p>

<a href="preference.php">Change Theme</a><br><br>
<a href="logout.php">Logout</a>
</div>

</body>
</html>
