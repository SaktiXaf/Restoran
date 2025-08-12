<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maemyuk";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to add new columns if they don't exist
$sql = "
    ALTER TABLE pengguna 
    ADD COLUMN IF NOT EXISTS name VARCHAR(100) NULL,
    ADD COLUMN IF NOT EXISTS alamat TEXT NULL,
    ADD COLUMN IF NOT EXISTS profile_pic VARCHAR(255) NULL DEFAULT 'daftar/assets/provile.png'
";

if ($conn->multi_query($sql)) {
    echo "Fields added successfully";
} else {
    echo "Error adding fields: " . $conn->error;
}

$conn->close();
?>
