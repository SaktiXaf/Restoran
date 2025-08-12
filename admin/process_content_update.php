<?php
require_once('../is_admin.php'); // ini sudah include session_start()
require_once('../db_connect.php');

// Pastikan yang mengakses adalah admin
if (!isAdmin()) {
    header('Location: ../Login/daftar/daftar.php');
    exit();
}

// Handle penambahan promo baru
if (isset($_POST['add_promo'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    
    if (isset($_FILES["image"])) {
        $uploadResult = uploadImage($_FILES["image"]);
        if ($uploadResult["success"]) {
            $sql = "INSERT INTO promos (title, description, image_path) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $title, $description, $uploadResult["path"]);
            
            if ($stmt->execute()) {
                $_SESSION['admin_success'] = "Promo berhasil ditambahkan!";
            } else {
                $_SESSION['admin_error'] = "Error menambahkan promo: " . $stmt->error;
            }
        } else {
            $_SESSION['admin_error'] = $uploadResult["message"];
        }
    }
}

// Handle penambahan menu baru
if (isset($_POST['add_menu'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    
    if (isset($_FILES["image"])) {
        $uploadResult = uploadImage($_FILES["image"]);
        if ($uploadResult["success"]) {
            $sql = "INSERT INTO menu_items (name, description, price, category, image_path) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdss", $name, $description, $price, $category, $uploadResult["path"]);
            
            if ($stmt->execute()) {
                $_SESSION['admin_success'] = "Menu berhasil ditambahkan!";
            } else {
                $_SESSION['admin_error'] = "Error menambahkan menu: " . $stmt->error;
            }
        } else {
            $_SESSION['admin_error'] = $uploadResult["message"];
        }
    }
}

// Fungsi untuk handle upload gambar
function uploadImage($file, $targetDir = '../uploads/') {
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileName = basename($file["name"]);
    $timestamp = time();
    $targetFile = $targetDir . $timestamp . '_' . $fileName; // Tambahkan timestamp untuk menghindari nama file yang sama
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    
    // Cek apakah file benar-benar gambar
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return ["success" => false, "message" => "File bukan gambar."];
    }
    
    // Cek ukuran file (max 5MB)
    if ($file["size"] > 5000000) {
        return ["success" => false, "message" => "Ukuran file terlalu besar (max 5MB)."];
    }
    
    // Izinkan format tertentu
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        return ["success" => false, "message" => "Hanya file JPG, JPEG & PNG yang diizinkan."];
    }
    
    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        // Return path relatif ke root website
        $relativePath = str_replace('../', '', $targetFile);
        return ["success" => true, "path" => $relativePath];
    } else {
        return ["success" => false, "message" => "Gagal mengupload file."];
    }
}

// Handle penghapusan promo
if (isset($_POST['delete_promo'])) {
    $id = intval($_POST['id']);
    $sql = "UPDATE promos SET active = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['admin_success'] = "Promo berhasil dinonaktifkan!";
    } else {
        $_SESSION['admin_error'] = "Error menonaktifkan promo: " . $stmt->error;
    }
}

// Handle penghapusan menu
if (isset($_POST['delete_menu'])) {
    $id = intval($_POST['id']);
    $sql = "UPDATE menu_items SET active = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['admin_success'] = "Menu berhasil dinonaktifkan!";
    } else {
        $_SESSION['admin_error'] = "Error menonaktifkan menu: " . $stmt->error;
    }
}

// Kembali ke halaman admin
header('Location: ../admin_dashboard.php');
exit();
// Start handling promo updates

// Handle promo updates
if (isset($_POST['update_promo'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $active = isset($_POST['active']) ? 1 : 0;
    
    if ($_FILES["image"]["name"]) {
        $uploadResult = uploadImage($_FILES["image"]);
        if ($uploadResult["success"]) {
            $image_path = $uploadResult["path"];
            $sql = "INSERT INTO promos (title, description, image_path, active) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $title, $description, $image_path, $active);
            
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Promo added successfully!";
            } else {
                $_SESSION['error_message'] = "Error adding promo.";
            }
        } else {
            $_SESSION['error_message'] = $uploadResult["message"];
        }
    }
}

// Handle menu item updates
if (isset($_POST['update_menu'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $active = isset($_POST['active']) ? 1 : 0;
    
    if ($_FILES["image"]["name"]) {
        $uploadResult = uploadImage($_FILES["image"]);
        if ($uploadResult["success"]) {
            $image_path = $uploadResult["path"];
            $sql = "INSERT INTO menu_items (name, description, price, category, image_path, active) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdssi", $name, $description, $price, $category, $image_path, $active);
            
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Menu item added successfully!";
            } else {
                $_SESSION['error_message'] = "Error adding menu item.";
            }
        } else {
            $_SESSION['error_message'] = $uploadResult["message"];
        }
    }
}

// Delete functionality
if (isset($_POST['delete_promo'])) {
    $id = intval($_POST['id']);
    $sql = "UPDATE promos SET active = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Promo deactivated successfully!";
    } else {
        $_SESSION['error_message'] = "Error deactivating promo.";
    }
}

if (isset($_POST['delete_menu_item'])) {
    $id = intval($_POST['id']);
    $sql = "UPDATE menu_items SET active = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Menu item deactivated successfully!";
    } else {
        $_SESSION['error_message'] = "Error deactivating menu item.";
    }
}

header('Location: ../admin_dashboard.php');
exit();
?>
