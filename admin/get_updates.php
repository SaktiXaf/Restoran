<?php
session_start();
require_once '../is_admin.php';

if (!IS_ADMIN) {
    die("Unauthorized access");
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

// Get latest orders
$sql = "SELECT o.*, COUNT(oi.id) as total_items, u.email as user_email 
        FROM orders o 
        LEFT JOIN pengguna u ON o.user_id = u.id 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        GROUP BY o.id 
        ORDER BY o.order_date DESC";
$orders = $conn->query($sql);

// Get latest feedback
$sql = "SELECT * FROM saran_kritik ORDER BY created_at DESC";
$feedback = $conn->query($sql);

$response = [
    'orders' => [],
    'feedback' => []
];

// Format orders data
if ($orders && $orders->num_rows > 0) {
    while($order = $orders->fetch_assoc()) {
        $response['orders'][] = [
            'id' => $order['id'],
            'customer' => $order['user_email'] ? htmlspecialchars($order['user_email']) : 'Guest Order',
            'date' => date('Y-m-d H:i', strtotime($order['order_date'])),
            'items' => $order['total_items'],
            'amount' => number_format($order['total_amount'], 2),
            'status' => $order['status']
        ];
    }
}

// Format feedback data
if ($feedback && $feedback->num_rows > 0) {
    while($row = $feedback->fetch_assoc()) {
        $response['feedback'][] = [
            'id' => $row['id'],
            'name' => htmlspecialchars($row['nama']),
            'email' => htmlspecialchars($row['email']),
            'message' => htmlspecialchars($row['pesan']),
            'date' => date('Y-m-d H:i', strtotime($row['created_at']))
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>
