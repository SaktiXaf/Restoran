<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: forgot_password.php");
    exit();
}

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

// Validasi password baru
$password_length = strlen($_POST['new_password']);
if ($password_length < 8 || $password_length > 8) {
    $_SESSION['reset_error'] = "Password harus tepat 8 karakter";
    header("Location: reset_password.php");
    exit();
}

// Ambil data dari form
$email = $_SESSION['email'];
$current_password = $_POST['current_password'];
$new_password = $_POST['new_password'];

// Periksa apakah email ada di database
$sql = "SELECT password FROM pengguna WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $hashed_password = $row['password'];

    // Verifikasi password lama
    if (password_verify($current_password, $hashed_password)) {
        // Hash password baru
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update password di database
        $update_sql = "UPDATE pengguna SET password = ? WHERE email = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ss", $new_hashed_password, $email);        if ($update_stmt->execute()) {
            // Reset berhasil, redirect ke halaman login dengan pesan sukses
            unset($_SESSION['email']); // Hapus email dari session
            header("Location: daftar.php?reset=success");
            exit();
        } else {
            $_SESSION['reset_error'] = "Gagal mengupdate password. Silakan coba lagi.";
            header("Location: reset_password.php");
            exit();
        }

        $update_stmt->close();    } else {
        // Password lama salah
        $_SESSION['reset_error'] = "Password saat ini tidak sesuai";
        header("Location: reset_password.php");
        exit();
    }
} else {
    $_SESSION['reset_error'] = "Email tidak ditemukan";
    header("Location: reset_password.php");
    exit();
}

$stmt->close();
$conn->close();
?>