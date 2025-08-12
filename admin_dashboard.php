<?php
session_start();
require_once 'is_admin.php';

// Redirect jika bukan admin
if (!IS_ADMIN) {
    header("Location: Login/daftar/daftar.php");
    exit();
}

// Koneksi database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maemyuk";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Database setup for categories
$sql = "CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!$conn->query($sql)) {
    die("Error creating categories table: " . $conn->error);
}

// Insert default categories if they don't exist
$sql = "INSERT IGNORE INTO categories (id, name) VALUES 
    (1, 'Appetizers'),
    (2, 'Main Course'),
    (3, 'Desserts'),
    (4, 'Beverages')";
if (!$conn->query($sql)) {
    die("Error inserting default categories: " . $conn->error);
}

// Add category_id column to menu_items if it doesn't exist
$sql = "SHOW COLUMNS FROM menu_items LIKE 'category_id'";
$result = $conn->query($sql);
if ($result->num_rows === 0) {
    // First add the column without the foreign key
    $sql = "ALTER TABLE menu_items ADD COLUMN category_id INT DEFAULT NULL";
    if (!$conn->query($sql)) {
        die("Error adding category_id column: " . $conn->error);
    }
    
    // Then add the foreign key constraint
    $sql = "ALTER TABLE menu_items ADD CONSTRAINT fk_category 
            FOREIGN KEY (category_id) REFERENCES categories(id)";
    if (!$conn->query($sql)) {
        die("Error adding foreign key constraint: " . $conn->error);
    }
}

// Handle file upload untuk promo
if (isset($_POST['upload_promo'])) {
    $promo_id = $_POST['promo_id'];
    $title = $_POST['promo_title'];
    $description = $_POST['promo_description'];
    
    $target_dir = "Login/daftar/assets/";
    $target_file = $target_dir . basename($_FILES["promo_image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    // Check if image file is actual image or fake image
    if(isset($_POST["submit"])) {
        $check = getimagesize($_FILES["promo_image"]["tmp_name"]);
        if($check !== false) {
            $uploadOk = 1;
        } else {
            $_SESSION['admin_error'] = "File is not an image.";
            $uploadOk = 0;
        }
    }

    // Check file size
    if ($_FILES["promo_image"]["size"] > 5000000) {
        $_SESSION['admin_error'] = "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        $_SESSION['admin_error'] = "Sorry, only JPG, JPEG & PNG files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["promo_image"]["tmp_name"], $target_file)) {            // Update database with new promo data
            $sql = "UPDATE promos SET title = ?, description = ?, image_path = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $title, $description, $target_file, $promo_id);
            
            if ($stmt->execute()) {
                $_SESSION['admin_success'] = "Promo image has been updated successfully.";
            } else {
                $_SESSION['admin_error'] = "Error updating database.";
            }
        } else {
            $_SESSION['admin_error'] = "Sorry, there was an error uploading your file.";
        }
    }
}

// Handle menu status updates
if (isset($_POST['toggle_menu_status'])) {
    $menu_id = $_POST['menu_id'];
    $new_status = $_POST['new_status'];
    
    $sql = "UPDATE menu_items SET active = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $new_status, $menu_id);
    
    if ($stmt->execute()) {
        $_SESSION['admin_success'] = "Menu status has been updated successfully.";
    } else {
        $_SESSION['admin_error'] = "Error updating menu status.";
    }
}

// Handle menu updates
if (isset($_POST['update_menu'])) {
    $menu_id = $_POST['menu_id'];
    $name = $_POST['menu_name'];
    $price = $_POST['menu_price'];
    $description = $_POST['menu_description'];
    $category_id = $_POST['menu_category'];

    if ($_FILES['menu_image']['size'] > 0) {
        $target_dir = "Login/daftar/assets/";
        $target_file = $target_dir . basename($_FILES["menu_image"]["name"]);
        
        if (move_uploaded_file($_FILES["menu_image"]["tmp_name"], $target_file)) {
            $image_url = basename($_FILES["menu_image"]["name"]);
            $sql = "UPDATE menu_items SET name = ?, price = ?, description = ?, image_path = ?, category_id = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sdssii", $name, $price, $description, $target_file, $category_id, $menu_id);
        }
    } else {
        $sql = "UPDATE menu_items SET name = ?, price = ?, description = ?, category_id = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdsii", $name, $price, $description, $category_id, $menu_id);
    }

    if ($stmt->execute()) {
        $_SESSION['admin_success'] = "Menu has been updated successfully.";
        // Broadcast menu update event
        $event = [
            'type' => 'menu_update',
            'timestamp' => time()
        ];
        file_put_contents('menu_update.txt', json_encode($event));
    } else {
        $_SESSION['admin_error'] = "Error updating menu.";
    }
}

// Handle menu deletion
if (isset($_POST['delete_menu'])) {
    $menu_id = $_POST['menu_id'];
    $sql = "UPDATE menu_items SET active = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $menu_id);
    
    if ($stmt->execute()) {
        $_SESSION['admin_success'] = "Menu has been deleted successfully.";
    } else {
        $_SESSION['admin_error'] = "Error deleting menu.";
    }
}

// Handle promo deletion
if (isset($_POST['delete_promo'])) {
    $promo_id = $_POST['promo_id'];
    $sql = "DELETE FROM promos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $promo_id);
    
    if ($stmt->execute()) {
        $_SESSION['admin_success'] = "Promo has been deleted successfully.";
    } else {
        $_SESSION['admin_error'] = "Error deleting promo.";
    }
}

// Handle order status updates
if (isset($_POST['order_status']) && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['order_status'];
    
    $sql = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $order_id);
    
    if ($stmt->execute()) {
        $_SESSION['admin_success'] = "Order status updated successfully.";
    } else {
        $_SESSION['admin_error'] = "Error updating order status.";
    }
}

// Get all promos
$sql = "SELECT * FROM promos WHERE active = 1 ORDER BY id DESC";
$promos = $conn->query($sql);

// Get all menu items
$sql = "SELECT m.*, COALESCE(c.name, 'Uncategorized') as category_name 
        FROM menu_items m 
        LEFT JOIN categories c ON m.category_id = c.id 
        WHERE m.active = 1 
        ORDER BY m.id DESC";
$menu_items = $conn->query($sql);

// Get all orders with items count
$sql = "SELECT o.*, COUNT(oi.id) as total_items, u.email as user_email 
        FROM orders o 
        LEFT JOIN pengguna u ON o.user_id = u.id 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        GROUP BY o.id 
        ORDER BY o.order_date DESC";
$orders = $conn->query($sql);

// Get feedback/suggestions
$sql = "SELECT * FROM saran_kritik ORDER BY created_at DESC";
$feedback = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Maemyuk</title>
    <script src="admin/dashboard_updates.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

        :root {
            --primary-color: #7C3AED;
            --primary-light: #A78BFA;
            --primary-dark: #6D28D9;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
        }

        .modal-content {
            position: relative;
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .close {
            position: absolute;
            right: 20px;
            top: 10px;
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        .modal-title {
            font-size: 1.5rem;
            color: var(--text-primary);
            margin-bottom: 15px;
        }

        .modal-description {
            color: var(--text-secondary);
            line-height: 1.5;
            margin-bottom: 15px;
        }
            --surface-color: #ffffff;
            --text-primary: #1F2937;
            --text-secondary: #4B5563;
            --background-start: #F3F4F6;
            --background-end: #E5E7EB;
            --shadow-color: rgba(124, 58, 237, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, var(--background-start) 0%, var(--background-end) 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .dashboard {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: var(--surface-color);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px var(--shadow-color);
            margin-bottom: 20px;
        }

        .header h1 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .content-section {
            background: var(--surface-color);
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 6px var(--shadow-color);
            margin-bottom: 20px;
        }

        .section-title {
            color: var(--text-primary);
            margin-bottom: 20px;
            font-size: 1.5rem;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .item-card {
            background: var(--surface-color);
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 15px;
            transition: all 0.3s ease;
        }

        .item-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px var(--shadow-color);
        }

        .item-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: var(--text-primary);
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .btn {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px var(--shadow-color);
        }

        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Menu Status Styles */
        .menu-status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9em;
            font-weight: 500;
            cursor: pointer;
        }
        .status-active {
            background: #D1FAE5;
            color: #065F46;
        }
        .status-inactive {
            background: #FEE2E2;
            color: #991B1B;
        }

        /* Order Status Styles */
        .order-status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9em;
            font-weight: 500;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23000000%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.4-12.8z%22%2F%3E%3C%2Fsvg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 8px;
            padding-right: 24px;
        }
        
        .order-status option {
            font-weight: 500;
            padding: 8px;
        }
        
        .status-pending, select.status-pending, .status-pending option:checked {
            background-color: #FEF3C7;
            color: #92400E;
        }
        
        .status-paid, select.status-paid, .status-paid option:checked {
            background-color: #DBEAFE;
            color: #1E40AF;
        }
        
        .status-processing, select.status-processing, .status-processing option:checked {
            background-color: #E0E7FF;
            color: #3730A3;
        }
        
        .status-completed, select.status-completed, .status-completed option:checked {
            background-color: #D1FAE5;
            color: #065F46;
        }
        
        .status-cancelled, select.status-cancelled, .status-cancelled option:checked {
            background-color: #FEE2E2;
            color: #991B1B;
        }
        
        /* Style for dropdown when focused */
        .order-status:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(124, 58, 237, 0.2);
        }

        /* Filter and Sort Styles */
        .filter-controls {
            background: #f9fafb;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .filter-controls .form-control {
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 14px;
            width: 100%;
        }

        .sort-icon {
            font-size: 12px;
            margin-left: 4px;
            opacity: 0.5;
            cursor: pointer;
        }

        th[data-sort] {
            cursor: pointer;
        }

        th[data-sort]:hover .sort-icon {
            opacity: 1;
        }

        th[data-sort].asc .sort-icon {
            opacity: 1;
            content: "↑";
        }

        th[data-sort].desc .sort-icon {
            opacity: 1;
            content: "↓";
        }

        @media (max-width: 768px) {
            .filter-controls > div {
                flex-direction: column;
            }
            .filter-controls .form-group {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .content-section {
                padding: 15px;
            }
        }

        /* Additional styles for menu management */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .dashboard-header {
            background: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 1px solid rgba(253, 222, 85, 0.1);
        }

        .dashboard-title {
            color: #FDDE55;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .menu-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .menu-form {
            display: grid;
            gap: 20px;
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            color: #000;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 10px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #FDDE55;
            box-shadow: 0 0 10px rgba(253, 222, 85, 0.2);
        }

        .submit-btn {
            background: linear-gradient(145deg, #000000, #1a1a1a);
            color: #FDDE55;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(253, 222, 85, 0.3);
        }

        .submit-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(253, 222, 85, 0.2), transparent);
            transition: 0.5s;
        }

        .submit-btn:hover::after {
            left: 100%;
        }

        .menu-list {
            margin-top: 40px;
        }

        .menu-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        .menu-table th,
        .menu-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            color: #000;
        }

        .menu-table th {
            background: #000;
            color: #FDDE55;
            font-weight: 600;
        }

        .menu-table tr:hover {
            background: rgba(253, 222, 85, 0.05);
        }

        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .edit-btn {
            background: #FDDE55;
            color: #000;
        }

        .delete-btn {
            background: #ff4444;
            color: white;
        }

        .success-message {
            background: rgba(0, 255, 0, 0.1);
            color: #00ff00;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .error-message {
            background: rgba(255, 0, 0, 0.1);
            color: #ff0000;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        /* Feedback Table Styles */
        #feedbackTable td {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        #feedbackTable td:nth-child(3) {
            max-width: 500px;
            white-space: normal;
            line-height: 1.4;
        }
        
        @media (max-width: 768px) {
            #feedbackTable td {
                max-width: 150px;
            }
            #feedbackTable td:nth-child(3) {
                max-width: 200px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="header">
            <h1>Maemyuk Admin Dashboard</h1>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_email']); ?></p>
        </div>

        <?php if (isset($_SESSION['admin_success'])): ?>
            <div class="alert alert-success">
                <?php 
                    echo $_SESSION['admin_success'];
                    unset($_SESSION['admin_success']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['admin_error'])): ?>
            <div class="alert alert-error">
                <?php 
                    echo $_SESSION['admin_error'];
                    unset($_SESSION['admin_error']);
                ?>
            </div>
        <?php endif; ?>

        <div class="content-section">
            <h2 class="section-title">Manage Promos</h2>
            <div class="grid">
                <?php if ($promos && $promos->num_rows > 0): ?>                    <?php while($promo = $promos->fetch_assoc()): ?>
                        <div class="item-card">
                            <img src="<?php echo htmlspecialchars($promo['image_path']); ?>" 
                                alt="Promo" 
                                class="item-image" 
                                onclick="showPromoDetails('<?php echo htmlspecialchars(addslashes($promo['title'])); ?>', '<?php echo htmlspecialchars(addslashes($promo['description'])); ?>')"
                                style="cursor: pointer;">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="promo_id" value="<?php echo $promo['id']; ?>">
                                <div class="form-group">
                                    <label>Title:</label>
                                    <input type="text" name="promo_title" value="<?php echo htmlspecialchars($promo['title']); ?>" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Description:</label>
                                    <textarea name="promo_description" class="form-control" required><?php echo htmlspecialchars($promo['description']); ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Update Image:</label>
                                    <input type="file" name="promo_image" class="form-control" required>
                                </div>
                                <button type="submit" name="upload_promo" class="btn">Update Promo</button>
                            </form>
                            <form action="" method="POST" style="margin-top: 10px;">
                                <input type="hidden" name="promo_id" value="<?php echo $promo['id']; ?>">
                                <button type="submit" name="delete_promo" class="btn" style="background: #dc2626;" onclick="return confirm('Are you sure you want to delete this promo?');">Delete Promo</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No promos found.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="content-section">
            <h2 class="section-title">Manage Menu</h2>
            <div class="grid">
                <?php if ($menu_items && $menu_items->num_rows > 0): ?>
                    <?php while($menu = $menu_items->fetch_assoc()): ?>
                        <div class="item-card">                            <img src="<?php echo htmlspecialchars($menu['image_path']); ?>" alt="Menu Item" class="item-image">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="menu_id" value="<?php echo $menu['id']; ?>">
                                <div class="form-group">
                                    <label>Name:</label>
                                    <input type="text" name="menu_name" value="<?php echo htmlspecialchars($menu['name']); ?>" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Category:</label>
                                    <select name="menu_category" class="form-control" required>
                                        <option value="1" <?php echo $menu['category_id'] == 1 ? 'selected' : ''; ?>>Appetizers</option>
                                        <option value="2" <?php echo $menu['category_id'] == 2 ? 'selected' : ''; ?>>Main Course</option>
                                        <option value="3" <?php echo $menu['category_id'] == 3 ? 'selected' : ''; ?>>Desserts</option>
                                        <option value="4" <?php echo $menu['category_id'] == 4 ? 'selected' : ''; ?>>Beverages</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Price:</label>
                                    <input type="number" name="menu_price" value="<?php echo htmlspecialchars($menu['price']); ?>" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Description:</label>
                                    <textarea name="menu_description" class="form-control" required><?php echo htmlspecialchars($menu['description']); ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Update Image:</label>
                                    <input type="file" name="menu_image" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Status:</label>
                                    <select name="new_status" class="form-control" onchange="this.form.toggle_menu_status.click()">
                                        <option value="1" <?php echo $menu['active'] == 1 ? 'selected' : ''; ?>>Active</option>
                                        <option value="0" <?php echo $menu['active'] == 0 ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                    <button type="submit" name="toggle_menu_status" style="display: none;"></button>
                                </div>
                                <button type="submit" name="update_menu" class="btn">Update Menu</button>
                            </form>
                            <form action="" method="POST" style="margin-top: 10px;">
                                <input type="hidden" name="menu_id" value="<?php echo $menu['id']; ?>">
                                <button type="submit" name="delete_menu" class="btn" style="background: #dc2626;" onclick="return confirm('Are you sure you want to delete this menu item?');">Delete Menu</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No menu items found.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="content-section">
            <h2 class="section-title">Add New Promo</h2>
            <form action="admin/process_content_update.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Title:</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" class="form-control" required></textarea>
                </div>
                <div class="form-group">
                    <label>Image:</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" name="add_promo" class="btn">Add New Promo</button>
            </form>
        </div>

        <div class="content-section">
            <h2 class="section-title">Add New Menu Item</h2>
            <form action="admin/process_content_update.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" class="form-control" required></textarea>
                </div>
                <div class="form-group">
                    <label>Price:</label>
                    <input type="number" name="price" step="0.01" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Category:</label>                    
                    <select name="category_id" class="form-control" required>
                        <option value="1">Appetizers</option>
                        <option value="2">Main Course</option>
                        <option value="3">Desserts</option>
                        <option value="4">Beverages</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Image:</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" name="add_menu" class="btn">Add New Menu Item</button>
            </form>
        </div>        
        <div class="content-section">
            <h2 class="section-title">Delete Menu Items & Promos</h2>
            
            <div class="content-section" style="background: #f9fafb; box-shadow: none;">
                <h3 class="section-title" style="font-size: 1.2rem;">Menu Items to Delete</h3>
                <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
                    <?php 
                    $delete_menu_items = $conn->query("SELECT m.*, COALESCE(c.name, 'Uncategorized') as category_name 
                            FROM menu_items m 
                            LEFT JOIN categories c ON m.category_id = c.id 
                            WHERE m.active = 1 
                            ORDER BY m.id DESC");
                    if ($delete_menu_items && $delete_menu_items->num_rows > 0):
                        while($menu = $delete_menu_items->fetch_assoc()): 
                        ?>
                            <div class="item-card" style="padding: 10px;">
                                <img src="<?php echo htmlspecialchars($menu['image_path']); ?>" alt="Menu Item" style="width: 100%; height: 100px; object-fit: cover; border-radius: 4px;">
                                <div style="margin-top: 8px;">
                                    <strong><?php echo htmlspecialchars($menu['name']); ?></strong>
                                    <br>
                                    <small>Category: <?php echo htmlspecialchars($menu['category_name']); ?></small>
                                    <br>
                                    <small>Price: Rp<?php echo number_format($menu['price'], 2); ?></small>
                                </div>
                                <form action="" method="POST" style="margin-top: 8px;">
                                    <input type="hidden" name="menu_id" value="<?php echo $menu['id']; ?>">
                                    <button type="submit" name="delete_menu" class="btn" style="width: 100%; background: #dc2626;" onclick="return confirm('Are you sure you want to delete this menu item?');">Delete</button>
                                </form>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No menu items found.</p>
                    <?php endif; ?>
                </div>
            </div>            <div class="content-section" style="background: #f9fafb; box-shadow: none;">
                <h3 class="section-title" style="font-size: 1.2rem;">Promos to Delete</h3>
                <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
                    <?php 
                    $delete_promos = $conn->query("SELECT * FROM promos WHERE active = 1 ORDER BY id DESC");
                    if ($delete_promos && $delete_promos->num_rows > 0):
                        while($promo = $delete_promos->fetch_assoc()): 
                        ?>
                            <div class="item-card" style="padding: 10px;">
                                <img src="<?php echo htmlspecialchars($promo['image_path']); ?>" alt="Promo" style="width: 100%; height: 100px; object-fit: cover; border-radius: 4px;">
                                <div style="margin-top: 8px;">
                                    <strong><?php echo htmlspecialchars($promo['title']); ?></strong>
                                    <br>
                                    <small><?php echo htmlspecialchars(substr($promo['description'], 0, 50)) . '...'; ?></small>
                                </div>
                                <form action="" method="POST" style="margin-top: 8px;">
                                    <input type="hidden" name="promo_id" value="<?php echo $promo['id']; ?>">
                                    <button type="submit" name="delete_promo" class="btn" style="width: 100%; background: #dc2626;" onclick="return confirm('Are you sure you want to delete this promo?');">Delete</button>
                                </form>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No promos found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="content-section">
            <h2 class="section-title">Manage Orders</h2>
            <div class="filter-controls" style="margin-bottom: 20px;">
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <div class="form-group" style="min-width: 200px;">
                        <select id="statusFilter" class="form-control">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group" style="min-width: 200px;">
                        <input type="date" id="dateFilter" class="form-control" placeholder="Filter by date">
                    </div>
                    <div class="form-group" style="min-width: 200px;">
                        <input type="text" id="searchFilter" class="form-control" placeholder="Search orders...">
                    </div>
                </div>
            </div>

            <div class="orders-list">
                <table class="menu-table" id="ordersTable">
                    <thead>
                        <tr>
                            <th data-sort="id">Order ID <span class="sort-icon">↕</span></th>
                            <th data-sort="customer">Customer <span class="sort-icon">↕</span></th>
                            <th data-sort="date">Date <span class="sort-icon">↕</span></th>
                            <th data-sort="items">Items <span class="sort-icon">↕</span></th>
                            <th data-sort="amount">Total Amount <span class="sort-icon">↕</span></th>
                            <th data-sort="status">Status <span class="sort-icon">↕</span></th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($orders && $orders->num_rows > 0): ?>
                            <?php while($order = $orders->fetch_assoc()): ?>
                                <tr>
                                    <td data-order-id="<?php echo $order['id']; ?>">#<?php echo $order['id']; ?></td>
                                    <td data-customer="<?php echo $order['user_email'] ? htmlspecialchars($order['user_email']) : 'Guest Order'; ?>">
                                        <?php echo $order['user_email'] ? htmlspecialchars($order['user_email']) : 'Guest Order'; ?>
                                    </td>
                                    <td data-date="<?php echo $order['order_date']; ?>">
                                        <?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?>
                                    </td>
                                    <td data-items="<?php echo $order['total_items']; ?>"><?php echo $order['total_items']; ?> items</td>
                                    <td data-amount="<?php echo $order['total_amount']; ?>">Rp<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td data-status="<?php echo $order['status']; ?>">
                                        <form action="" method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <select name="order_status" onchange="this.form.submit()" 
                                                    class="form-control order-status status-<?php echo strtolower($order['status']); ?>" 
                                                    style="padding: 5px 10px; border-radius: 4px; cursor: pointer; font-weight: 500; border: none; width: auto;">
                                                <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="paid" <?php echo $order['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                                <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <button class="btn" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">View Details</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">No orders found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="content-section">
            <h2 class="section-title">Kritik & Saran</h2>
            <div class="table-responsive">
                <table class="menu-table" id="feedbackTable">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($feedback && $feedback->num_rows > 0): ?>
                            <?php while($item = $feedback->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($item['email']); ?></td>
                                    <td><?php echo htmlspecialchars($item['pesan']); ?></td>
                                    <td><?php echo date('Y-m-d H:i', strtotime($item['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">Belum ada kritik & saran.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="promoModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closePromoModal()">&times;</span>
            <h2 id="modalTitle" class="modal-title"></h2>
            <p id="modalDescription" class="modal-description"></p>
        </div>
    </div>

    <div id="orderDetailsModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 1000; overflow-y: auto; padding: 20px;">
        <div class="modal-content" style="position: relative; background: white; margin: auto; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); max-width: 80%; width: auto; top: 50%; transform: translateY(-50%);">
            <span class="close" onclick="closeOrderModal()" style="position: absolute; right: 15px; top: 10px; font-size: 24px; cursor: pointer; color: #000;">&times;</span>
            <h2 class="modal-title" style="margin-top: 0; margin-bottom: 20px; color: #000;">Order Details</h2>
            <div id="orderDetailsContent" style="max-height: 70vh; overflow-y: auto;"></div>
        </div>
    </div>

    <script>
        // Real-time updates functionality
        function updateDashboard() {
            fetch('admin/get_updates.php')
                .then(response => response.json())
                .then(data => {
                    // Update orders table
                    const ordersTable = document.getElementById('ordersTable').getElementsByTagName('tbody')[0];
                    if (data.orders.length > 0) {
                        let ordersHtml = '';
                        data.orders.forEach(order => {
                            ordersHtml += `
                                <tr>
                                    <td data-order-id="${order.id}">#${order.id}</td>
                                    <td data-customer="${order.customer}">${order.customer}</td>
                                    <td data-date="${order.date}">${order.date}</td>
                                    <td data-items="${order.items}">${order.items} items</td>
                                    <td data-amount="${order.amount}">Rp ${order.amount}</td>
                                    <td data-status="${order.status}">
                                        <form action="" method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="${order.id}">
                                            <select name="order_status" onchange="updateOrderStatus(this)" 
                                                    class="form-control order-status status-${order.status.toLowerCase()}" 
                                                    style="padding: 5px 10px; border-radius: 4px; cursor: pointer; font-weight: 500; border: none; width: auto;">
                                                <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Pending</option>
                                                <option value="paid" ${order.status === 'paid' ? 'selected' : ''}>Paid</option>
                                                <option value="processing" ${order.status === 'processing' ? 'selected' : ''}>Processing</option>
                                                <option value="completed" ${order.status === 'completed' ? 'selected' : ''}>Completed</option>
                                                <option value="cancelled" ${order.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <button class="btn" onclick="viewOrderDetails(${order.id})">View Details</button>
                                    </td>
                                </tr>
                            `;
                        });
                        ordersTable.innerHTML = ordersHtml;
                    }

                    // Update feedback table
                    const feedbackTable = document.getElementById('feedbackTable').getElementsByTagName('tbody')[0];
                    if (data.feedback.length > 0) {
                        let feedbackHtml = '';
                        data.feedback.forEach(item => {
                            feedbackHtml += `
                                <tr>
                                    <td>${item.date}</td>
                                    <td>${item.name}</td>
                                    <td>${item.email}</td>
                                    <td>${item.message}</td>
                                </tr>
                            `;
                        });
                        feedbackTable.innerHTML = feedbackHtml;
                    }
                })
                .catch(error => console.error('Error updating dashboard:', error));
        }

        let isUpdating = false;

        function updateOrderStatus(selectElement) {
            isUpdating = true;
            const form = selectElement.closest('form');
            const orderId = form.querySelector('input[name="order_id"]').value;
            const newStatus = selectElement.value;
            
            // Update select element appearance immediately
            selectElement.className = `form-control order-status status-${newStatus.toLowerCase()}`;
            
            // Submit the form
            const formData = new FormData();
            formData.append('order_id', orderId);
            formData.append('order_status', newStatus);
            
            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                isUpdating = false;
                // Refresh the dashboard after status update
                updateDashboard();
            })
            .catch(error => {
                console.error('Error updating order status:', error);
                isUpdating = false;
            });
        }

        // Update dashboard every 5 seconds
        setInterval(() => {
            if (!isUpdating) {
                updateDashboard();
            }
        }, 5000);

        // Initial update
        updateDashboard();

        const modal = document.getElementById("promoModal");
        const modalTitle = document.getElementById("modalTitle");
        const modalDescription = document.getElementById("modalDescription");

        function showPromoDetails(title, description) {
            modalTitle.textContent = title;
            modalDescription.textContent = description;
            modal.style.display = "block";
        }

        function closePromoModal() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                closePromoModal();
            }
        }

        function editMenu(id) {
            // Implementasi edit menu
            window.location.href = `admin/edit_menu.php?id=${id}`;
        }

        function deleteMenu(id) {
            if (confirm('Apakah Anda yakin ingin menghapus menu ini?')) {
                window.location.href = `admin/delete_menu.php?id=${id}`;
            }
        }

        function viewOrderDetails(orderId) {
            // Fetch order details via AJAX and display in modal
            const xhr = new XMLHttpRequest();
            xhr.open("GET", `admin/get_order_details.php?order_id=${orderId}`, true);
            xhr.onload = function() {
                if (this.status == 200) {
                    document.getElementById("orderDetailsContent").innerHTML = this.responseText;
                    document.getElementById("orderDetailsModal").style.display = "block";
                }
            }
            xhr.send();
        }

        function closeOrderModal() {
            document.getElementById("orderDetailsModal").style.display = "none";
        }

        // Close order modal when clicking outside of it
        window.onclick = function(event) {
            if (event.target == document.getElementById("orderDetailsModal")) {
                closeOrderModal();
            }
        }

        // Filtering and Sorting functionality
        document.addEventListener('DOMContentLoaded', function() {
            const table = document.getElementById('ordersTable');
            const statusFilter = document.getElementById('statusFilter');
            const dateFilter = document.getElementById('dateFilter');
            const searchFilter = document.getElementById('searchFilter');
            let currentSort = { column: null, direction: 'asc' };

            // Filter function
            function filterTable() {
                const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
                const status = statusFilter.value.toLowerCase();
                const date = dateFilter.value;
                const search = searchFilter.value.toLowerCase();

                for (const row of rows) {
                    if (row.cells.length === 1) continue; // Skip "No orders found" row

                    const statusCell = row.querySelector('[data-status]');
                    const dateCell = row.querySelector('[data-date]');
                    const orderId = row.querySelector('[data-order-id]').textContent;
                    const customer = row.querySelector('[data-customer]').getAttribute('data-customer');
                    
                    const statusMatch = !status || statusCell.getAttribute('data-status') === status;
                    const dateMatch = !date || dateCell.getAttribute('data-date').includes(date);
                    const searchMatch = !search || 
                                      orderId.toLowerCase().includes(search) || 
                                      customer.toLowerCase().includes(search);

                    row.style.display = statusMatch && dateMatch && searchMatch ? '' : 'none';
                }

                updateNoOrdersMessage();
            }

            // Update "No orders found" message
            function updateNoOrdersMessage() {
                const tbody = table.getElementsByTagName('tbody')[0];
                const rows = tbody.getElementsByTagName('tr');
                let visibleRows = 0;
                
                for (const row of rows) {
                    if (row.style.display !== 'none') visibleRows++;
                }

                // Remove existing "no orders" message if it exists
                const existingMessage = tbody.querySelector('.no-orders-message');
                if (existingMessage) existingMessage.remove();

                if (visibleRows === 0) {
                    const messageRow = document.createElement('tr');
                    messageRow.className = 'no-orders-message';
                    messageRow.innerHTML = '<td colspan="7" style="text-align: center;">No orders found matching the filters</td>';
                    tbody.appendChild(messageRow);
                }
            }

            // Sorting function
            function sortTable(column) {
                const tbody = table.getElementsByTagName('tbody')[0];
                const rows = Array.from(tbody.getElementsByTagName('tr'));
                
                // Update sort direction
                if (currentSort.column === column) {
                    currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
                } else {
                    currentSort.column = column;
                    currentSort.direction = 'asc';
                }

                // Update sort icons
                const headers = table.getElementsByTagName('th');
                for (const header of headers) {
                    if (header.getAttribute('data-sort')) {
                        const icon = header.querySelector('.sort-icon');
                        if (header.getAttribute('data-sort') === column) {
                            icon.textContent = currentSort.direction === 'asc' ? '↑' : '↓';
                            header.className = currentSort.direction;
                        } else {
                            icon.textContent = '↕';
                            header.className = '';
                        }
                    }
                }

                // Sort rows
                rows.sort((a, b) => {
                    if (a.cells.length === 1) return 1; // Keep "No orders found" row at bottom
                    if (b.cells.length === 1) return -1;

                    let aValue = a.querySelector(`[data-${column}]`).getAttribute(`data-${column}`);
                    let bValue = b.querySelector(`[data-${column}]`).getAttribute(`data-${column}`);

                    // Convert to appropriate type for sorting
                    if (column === 'amount' || column === 'items' || column === 'id') {
                        aValue = parseFloat(aValue);
                        bValue = parseFloat(bValue);
                    } else if (column === 'date') {
                        aValue = new Date(aValue);
                        bValue = new Date(bValue);
                    }

                    if (currentSort.direction === 'asc') {
                        return aValue > bValue ? 1 : -1;
                    } else {
                        return aValue < bValue ? 1 : -1;
                    }
                });

                // Re-append sorted rows
                while (tbody.firstChild) tbody.removeChild(tbody.firstChild);
                rows.forEach(row => tbody.appendChild(row));
            }

            // Add event listeners
            statusFilter.addEventListener('change', filterTable);
            dateFilter.addEventListener('input', filterTable);
            searchFilter.addEventListener('input', filterTable);

            // Add click handlers for sorting
            const headers = table.getElementsByTagName('th');
            for (const header of headers) {
                const sortColumn = header.getAttribute('data-sort');
                if (sortColumn) {
                    header.addEventListener('click', () => sortTable(sortColumn));
                }
            }
        });
    </script>
</body>
</html>
