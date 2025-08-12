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

if (!isset($_GET['order_id'])) {
    die("No order ID provided");
}

$order_id = (int)$_GET['order_id'];

// Get order details
$sql = "SELECT o.*
        FROM orders o
        WHERE o.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found");
}

// Get order items
$sql = "SELECT oi.*, m.name as menu_name
        FROM order_items oi
        LEFT JOIN menu_items m ON oi.menu_id = m.id
        WHERE oi.order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result();
?>

<div class="order-details">    <h3>Order #<?php echo $order['id']; ?></h3>
    <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['pay_email']); ?></p>
    <p><strong>Date:</strong> <?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?></p>
    <p><strong>Status:</strong> 
        <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.9em; font-weight: 500;
            <?php
            switch($order['status']) {
                case 'pending':
                    echo 'background: #FEF3C7; color: #92400E;';
                    break;
                case 'paid':
                    echo 'background: #DBEAFE; color: #1E40AF;';
                    break;
                case 'processing':
                    echo 'background: #E0E7FF; color: #3730A3;';
                    break;
                case 'completed':
                    echo 'background: #D1FAE5; color: #065F46;';
                    break;
                case 'cancelled':
                    echo 'background: #FEE2E2; color: #991B1B;';
                    break;
            }
            ?>">
            <?php echo ucfirst($order['status']); ?>
        </span>
    </p>
    <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method'] ?? ''); ?></p>
    <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['delivery_address'] ?? ''); ?></p>
    
    <h4>Items</h4>
    <table class="menu-table" style="width: 100%; margin-top: 10px;">
        <thead>
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while($item = $items->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['menu_name']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>Rp<?php echo number_format($item['price'], 2); ?></td>
                    <td>Rp<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
            <?php endwhile; ?>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                <td><strong>Rp<?php echo number_format($order['total_amount'], 2); ?></strong></td>
            </tr>
        </tbody>
    </table>
</div>
