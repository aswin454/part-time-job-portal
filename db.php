<?php
$host = "localhost";
$user = "root";
$pass = "8000";
$dbname = "job_portal_db";
$port = 8000;

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
