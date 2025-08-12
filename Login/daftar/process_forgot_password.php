<?php
// filepath: c:\xampp\htdocs\makanyuk\Login\daftar\process_forgot_password.php

// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maemyuk";

$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ambil data dari form
$email = $_POST['email'];
$new_password = $_POST['new_password'];

// Validasi input
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format");
}

// Hash password baru
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Periksa apakah email ada di database
$sql = "SELECT * FROM pengguna WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Email ditemukan, update password
    $update_sql = "UPDATE pengguna SET password = ? WHERE email = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ss", $hashed_password, $email);

    if ($update_stmt->execute()) {
        echo "Password has been reset successfully.";
    } else {
        echo "Error updating password: " . $conn->error;
    }

    $update_stmt->close();
} else {
    // Email tidak ditemukan
    echo "Email not found in the database.";
}

$stmt->close();
$conn->close();
?>