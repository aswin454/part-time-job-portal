<?php
require_once 'db.php';

echo "<h2>Admins Table</h2>";
$result = $conn->query("SELECT * FROM admins");
if ($result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Company</th><th>Email</th><th>Password Hash</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>".$row["admin_id"]."</td><td>".$row["admin_name"]."</td><td>".$row["company_name"]."</td><td>".$row["email"]."</td><td>".substr($row["password"], 0, 10)."...</td></tr>";
    }
    echo "</table>";
} else {
    echo "No admins found.";
}

echo "<h2>Users Table</h2>";
$result = $conn->query("SELECT * FROM users");
if ($result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>".$row["user_id"]."</td><td>".$row["name"]."</td><td>".$row["email"]."</td><td>".$row["phone"]."</td></tr>";
    }
    echo "</table>";
} else {
    echo "No users found.";
}

echo "<br><br><a href='index.php'>Back to Home</a>";
?>
