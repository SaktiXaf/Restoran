<?php
session_start();
require_once '../is_admin.php';

if (!IS_ADMIN) {
    header("Location: ../Login/daftar/daftar.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maemyuk";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $conn->real_escape_string($_POST['nama']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $harga = (float)$_POST['harga'];
    $kategori = $conn->real_escape_string($_POST['kategori']);

    // Handle file upload
    $targetDir = "../uploads/";
    $fileName = basename($_FILES["gambar"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

    // Allow certain file formats
    $allowTypes = array('jpg', 'jpeg', 'png', 'gif');
    if (in_array(strtolower($fileType), $allowTypes)) {
        // Upload file to server
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFilePath)) {
            // Insert menu data into database
            $savedFileName = time() . "_" . $fileName;
            $sql = "INSERT INTO menu (nama, deskripsi, harga, gambar, kategori) 
                    VALUES ('$nama', '$deskripsi', $harga, '$savedFileName', '$kategori')";
            
            if ($conn->query($sql) === TRUE) {
                $_SESSION['success_message'] = "Menu berhasil ditambahkan!";
            } else {
                $_SESSION['error_message'] = "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            $_SESSION['error_message'] = "Maaf, terjadi error saat mengupload file.";
        }
    } else {
        $_SESSION['error_message'] = "Maaf, hanya file JPG, JPEG, PNG & GIF yang diperbolehkan.";
    }

    header("Location: ../admin_dashboard.php");
    exit();
}

$conn->close();
?>
