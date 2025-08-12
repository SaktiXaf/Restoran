<?php
// Koneksi ke database
require_once('db_connect.php');

// Data admin yang akan ditambahkan
$admin_email = "admin@gmail.com"; // Ganti dengan email yang Anda inginkan
$admin_password = "admin123"; // Ganti dengan password yang Anda inginkan
$admin_name = "Administrator";

// Hash password
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// Cek apakah email sudah ada
$check_sql = "SELECT * FROM admin WHERE email = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("s", $admin_email);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    echo "Admin dengan email tersebut sudah ada!";
} else {
    // Tambahkan admin baru
    $sql = "INSERT INTO admin (email, password, name) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $admin_email, $hashed_password, $admin_name);

    if ($stmt->execute()) {
        echo "Admin berhasil ditambahkan!<br>";
        echo "Email: " . $admin_email . "<br>";
        echo "Password: " . $admin_password . "<br>";
        echo "Silakan login menggunakan kredensial ini.";
    } else {
        echo "Error: " . $stmt->error;
    }
}

$conn->close();
?>
