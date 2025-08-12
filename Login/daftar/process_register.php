<?php
session_start(); // Mulai session

// Koneksi ke database
$servername = "localhost";
$username = "root";
$db_password = "";
$dbname = "maemyuk";

$conn = new mysqli($servername, $username, $db_password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Periksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $confirm_password = $conn->real_escape_string($_POST['confirm_password']);

    // Validasi password
    if ($password !== $confirm_password) {
        die("Passwords do not match! <a href='register.php'>Go back</a>");
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah email sudah ada
    $check_email = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($check_email);

    if ($result->num_rows > 0) {
        die("Email already exists! <a href='register.php'>Go back</a>");
    }

    // Query untuk memasukkan data ke database
    $sql = "INSERT INTO users (email, password) VALUES ('$email', '$hashed_password')";

    // Eksekusi query
    if ($conn->query($sql) === TRUE) {
        // Simpan pesan notifikasi ke session
        $_SESSION['success_message'] = "Registrasi berhasil! Silakan login.";
        // Redirect ke daftar.php
        header("Location: daftar.php");
        exit();
    } else {
        $error_message = "Error: " . $conn->error . " <a href='register.php'>Go back</a>";
        die($error_message);
    }
}

// Tutup koneksi
$conn->close();
?>