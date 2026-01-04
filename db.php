<?php
$host = "localhost";
$user = "np03cy4s250015";
$pass = "JRMBToNwYz";
$dbname = "np03cy4s250015";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
