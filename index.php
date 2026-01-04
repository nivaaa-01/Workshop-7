<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Grade Portal</title>
<link rel="stylesheet" href="style.css">
<style>
/* Landing-page-specific styling */
.landing {
    width: 420px;
    margin: 120px auto;
    background: #ffffff;
    padding: 35px;
    text-align: center;
    border-radius: 14px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

.landing h1 {
    margin-bottom: 10px;
    color: #4a6cf7;
}

.landing p {
    color: #555;
    margin-bottom: 25px;
}

.landing a {
    display: block;
    padding: 12px;
    margin: 10px 0;
    background: #4a6cf7;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}

.landing a.register {
    background: #6c757d;
}

.landing a:hover {
    opacity: 0.9;
}
</style>
</head>
<body>

<div class="landing">
    <h1>Student Grade Portal</h1>
    <p>Workshop 7 – Authentication & Cookies</p>

    <a href="login.php">Login</a>
    <a href="register.php" class="register">Register</a>
</div>

</body>
</html>
