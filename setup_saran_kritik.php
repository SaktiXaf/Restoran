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

// First check if table exists
$checkTable = $conn->query("SHOW TABLES LIKE 'saran_kritik'");
if ($checkTable->num_rows == 0) {
    // Table doesn't exist, create it
    $sql = file_get_contents('add_saran_kritik_table.sql');
    
    if ($conn->multi_query($sql)) {
        do {
            // Consume results to prevent issues with next query
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->next_result());
        
        echo "Table saran_kritik created successfully<br>";
        
        // Verify the created_at column exists
        $checkColumn = $conn->query("SHOW COLUMNS FROM saran_kritik LIKE 'created_at'");
        if ($checkColumn->num_rows == 0) {
            // Add created_at column if it doesn't exist
            $addColumn = "ALTER TABLE saran_kritik ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
            if ($conn->query($addColumn)) {
                echo "Added created_at column successfully<br>";
            } else {
                echo "Error adding created_at column: " . $conn->error . "<br>";
            }
        }
    } else {
        echo "Error creating table: " . $conn->error;
    }
} else {
    echo "Table saran_kritik already exists<br>";
    
    // Still verify the created_at column
    $checkColumn = $conn->query("SHOW COLUMNS FROM saran_kritik LIKE 'created_at'");
    if ($checkColumn->num_rows == 0) {
        // Add created_at column if it doesn't exist
        $addColumn = "ALTER TABLE saran_kritik ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
        if ($conn->query($addColumn)) {
            echo "Added created_at column successfully<br>";
        } else {
            echo "Error adding created_at column: " . $conn->error . "<br>";
        }
    }
}

$conn->close();

// Redirect back to admin dashboard after 2 seconds
header("refresh:2;url=admin_dashboard.php");
?>
