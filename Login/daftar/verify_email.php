<?php
// filepath: c:\xampp\htdocs\makanyuk\Login\daftar\verify_email.php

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

// Ambil email dari form
$email = $_POST['email'];

// Validasi input
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format");
}

// Periksa apakah email ada di database
$sql = "SELECT * FROM pengguna WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Email ditemukan, arahkan ke halaman reset password
    session_start();
    $_SESSION['email'] = $email; // Simpan email di session
    header("Location: reset_password.php");
    exit();
} else {
    // Email tidak ditemukan
    echo "Email not found in the database.";
}

$stmt->close();
$conn->close();
?>