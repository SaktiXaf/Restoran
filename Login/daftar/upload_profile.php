<?php
session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: daftar.php");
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
    die("Koneksi gagal: " . $conn->connect_error);
}

// Periksa apakah file diunggah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    $user_id = $_SESSION['user_id'];
    $file = $_FILES['profile_pic'];
    $upload_dir = __DIR__ . '/uploads/'; // Gunakan jalur absolut

    // Pastikan folder uploads ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true); // Buat folder jika belum ada
    }

    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];

    // Validasi tipe MIME file
    if (!in_array($file['type'], $allowed_types)) {
        die("Hanya file JPG atau PNG yang diperbolehkan! <a href='home.php'>Kembali</a>");
    }

    // Validasi ekstensi file
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_extension, ['jpg', 'jpeg', 'png'])) {
        die("Hanya file dengan ekstensi .jpg, .jpeg, atau .png yang diperbolehkan! <a href='home.php'>Kembali</a>");
    }

    // Pindahkan file ke folder uploads
    $file_name = $user_id . '_' . time() . '.' . $file_extension;
    $target_file = $upload_dir . $file_name;

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        // Simpan nama file ke database
        $sql = "UPDATE pengguna SET profile_pic = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $file_name, $user_id);

        if ($stmt->execute()) {
            // Redirect ke halaman home untuk memuat data terbaru
            header("Location: home.php");
            exit();
        } else {
            die("Gagal menyimpan ke database: " . $conn->error);
        }
    } else {
        die("Gagal mengunggah file! <a href='home.php'>Kembali</a>");
    }
}

$conn->close();
?>