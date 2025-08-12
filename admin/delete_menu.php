<?php
session_start();
require_once '../is_admin.php';

if (!IS_ADMIN) {
    header("Location: ../Login/daftar/daftar.php");
    exit();
}

if (isset($_GET['id'])) {
    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "maemyuk";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $id = (int)$_GET['id'];

    // Get image filename before deleting record
    $sql = "SELECT gambar FROM menu WHERE id = $id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $imagePath = "../uploads/" . $row['gambar'];
        
        // Delete the image file
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // Delete the menu record
    $sql = "DELETE FROM menu WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_message'] = "Menu berhasil dihapus!";
    } else {
        $_SESSION['error_message'] = "Error: " . $conn->error;
    }

    $conn->close();
}

header("Location: ../admin_dashboard.php");
exit();
?>
