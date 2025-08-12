<?php
$conn = new mysqli('localhost', 'root', '', 'maemyuk');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER TABLE orders MODIFY user_id INT NULL";

if ($conn->query($sql)) {
    echo "Orders table modified successfully\n";
} else {
    echo "Error modifying orders table: " . $conn->error . "\n";
}

$conn->close();
?>
