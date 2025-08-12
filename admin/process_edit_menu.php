<?php
require_once '../db_connect.php';
require_once '../is_admin.php';

// Ensure user is admin
if (!is_admin()) {
    header('Location: ../Login/daftar/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $menu_id = $_POST['menu_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    
    // Check if a new image was uploaded
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        // Validate file upload
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        if (!in_array($file_extension, $allowed_types)) {
            $_SESSION['error'] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            header('Location: ../admin_dashboard.php');
            exit();
        }
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Update with new image
            $sql = "UPDATE menu SET name = ?, description = ?, price = ?, category = ?, image = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdssi", $name, $description, $price, $category, $new_filename, $menu_id);
        } else {
            $_SESSION['error'] = "Sorry, there was an error uploading your file.";
            header('Location: ../admin_dashboard.php');
            exit();
        }
    } else {
        // Update without changing image
        $sql = "UPDATE menu SET name = ?, description = ?, price = ?, category = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdsi", $name, $description, $price, $category, $menu_id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Menu item updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating menu item: " . $conn->error;
    }
    
    $stmt->close();
    $conn->close();
    
    header('Location: ../admin_dashboard.php');
    exit();
}
?>
