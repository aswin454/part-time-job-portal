<?php
$host = "localhost";
$user = "root";
$pass = "8000";
$port = 8000;

// 1. Connect to MySQL server (no database selected yet)
$conn = new mysqli($host, $user, $pass, "", $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to MySQL server successfully.<br>";

// 2. Read only the SQL file content
$sql_file = 'database.sql';
if (!file_exists($sql_file)) {
    die("Error: database.sql file not found.");
}

$sql_content = file_get_contents($sql_file);

// 3. Execute the SQL commands
// multi_query is needed because the file contains multiple statements
if ($conn->multi_query($sql_content)) {
    echo "Database structure created successfully!<br>";
    
    // Cycle through results to clear buffer
    do {
        if ($res = $conn->store_result()) {
            $res->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    
} else {
    echo "Error creating database structure: " . $conn->error;
}

$conn->close();
?>
