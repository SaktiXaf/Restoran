<?php
session_start();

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

// Periksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; // Jangan escape password

    // Cek apakah email ada di admin
    $sql_admin = "SELECT * FROM admin WHERE email = '$email'";
    $result_admin = $conn->query($sql_admin);
    if ($result_admin && $result_admin->num_rows > 0) {
        $admin = $result_admin->fetch_assoc();        

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            header("Location: ../../admin_dashboard.php");
            exit();
        } else {
            // Debug jika password_verify gagal
            $_SESSION['error'] = "Password admin salah.";
            header("Location: daftar.php");
            exit();
        }
    }

    // Cek apakah email ada di database
    $sql = "SELECT * FROM pengguna WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Ambil data pengguna
        $user = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Login berhasil, simpan data ke session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];

            // Arahkan ke home.php
            header("Location: ../../catalog-menu.php"); // Pindah ke halaman catalog-menu.php di luar folder Login/daftar
            exit();
        } else {
            // Password salah
            $_SESSION['error'] = "Email atau password Anda salah.";
            header("Location: daftar.php");
            exit();
        }
    } else {
        // Email tidak ditemukan
        $_SESSION['error'] = "Email atau password Anda salah.";
        header("Location: daftar.php");
        exit();
    }
}

// Tutup koneksi
$conn->close();
?>