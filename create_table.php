<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maemyuk";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read and execute the SQL file
$sql = file_get_contents('add_saran_kritik_table.sql');

if ($conn->multi_query($sql)) {
    echo "Table saran_kritik created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
