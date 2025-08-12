<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maemyuk";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch menu items from database
$menu_items = [];
$categories = ['Appetizers', 'Main Course', 'Desserts', 'Beverages'];

foreach ($categories as $category) {
    $sql = "SELECT * FROM menu_items WHERE category_id = (SELECT id FROM categories WHERE name = ?) AND active = 1 ORDER BY name";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $menu_items[$category] = [];
    while ($row = $result->fetch_assoc()) {
        $menu_items[$category][] = $row;
    }
    $stmt->close();
}

// Return menu items as JSON
header('Content-Type: application/json');
echo json_encode($menu_items);
?>
