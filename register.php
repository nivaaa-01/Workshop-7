<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $full_name  = $_POST['full_name'];
    $password   = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare(
        "INSERT INTO students (student_id, full_name, password_hash)
         VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $student_id, $full_name, $password);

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
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
<h2>Create Account</h2>

<form method="POST">
    <input name="student_id" placeholder="Student ID" required>
    <input name="full_name" placeholder="Full Name" required>
    <input type="password" name="password" placeholder="Password" required>
    <button>Create</button>
</form>

<p><a href="login.php">Back to Login</a></p>
</div>

</body>
</html>
