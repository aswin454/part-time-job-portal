<?php
require_once 'db.php';

if ($conn) {
    echo "<h1>Database Connection Successful!</h1>";
    echo "<p>Host: $host</p>";
    echo "<p>User: $user</p>";
    echo "<p>Port: $port</p>";
    echo "<p>Database: $dbname</p>";
} else {
    echo "<h1>Connection Failed</h1>";
    echo "<p>" . $conn->connect_error . "</p>";
}
?>
