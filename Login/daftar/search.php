<!-- filepath: c:\xampp\htdocs\makanyuk\Login\daftar\search.php -->
<?php
// Mulai session
session_start();

// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maemyuk";

$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ambil query dari search bar
$query = isset($_GET['query']) ? $conn->real_escape_string($_GET['query']) : '';

// Query untuk mencari menu makanan dan minuman berdasarkan nama atau deskripsi
$sql = "SELECT m.*, c.name as category_name 
        FROM menu_items m 
        LEFT JOIN categories c ON m.category_id = c.id 
        WHERE m.active = 1 AND (m.name LIKE ? OR m.description LIKE ?)";

$searchTerm = "%$query%";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian</title>    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">    
    <script>
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID').format(angka);
        }

        function updateQuantity(menuId, change) {
            const input = document.getElementById('quantity_' + menuId);
            const basePrice = parseInt(document.getElementById('base_price_' + menuId).value);
            let value = parseInt(input.value) + change;
            
            // Ensure value is between 1 and 99
            value = Math.max(1, Math.min(99, value));
            input.value = value;
            
            // Update total price and hidden fields
            const total = basePrice * value;
            updateTotalDisplay(menuId, total);
        }        function updateTotalDisplay(menuId, total) {
            // Update the visible total price display
            document.getElementById('total_' + menuId).innerHTML = 
                'Total: Rp ' + formatRupiah(total);
            
            // Update the hidden total_amount field that will be sent to payment page
            // Store the raw number without formatting
            document.getElementById('total_amount_' + menuId).value = total.toString();
        }

        function validateQuantity(input, menuId) {
            let value = parseInt(input.value);
            if (isNaN(value) || value < 1) value = 1;
            if (value > 99) value = 99;
            input.value = value;

            const basePrice = parseInt(document.getElementById('base_price_' + menuId).value);
            const total = basePrice * value;
            updateTotalDisplay(menuId, total);
        }
    </script>
    <style>
        body {
            background: url('../../pattern.jpg') center/cover no-repeat fixed;
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 40px auto 0 auto;
            background: #fff url('assets/bck.ctg.jpg') center/cover no-repeat;
            border-radius: 20px;
            box-shadow: 0 6px 32px rgba(0,0,0,0.10);
            padding: 38px 38px 32px 38px;
        }        @media (max-width: 1000px) {
            .container {
                max-width: 95vw;
                padding: 25px 20px;
            }
        }
        @media (max-width: 768px) {
            .container {
                max-width: 100vw;
                padding: 20px 15px;
            }
            .menu-card {
                flex-direction: row;
                padding: 15px;
            }
            .menu-image {
                width: 100px;
                height: 100px;
                margin-right: 15px;
            }
            .menu-name {
                font-size: 1.1em;
            }
            .menu-description {
                font-size: 0.9em;
            }
        }
        @media (max-width: 600px) {
            .container {
                border-radius: 0;
                box-shadow: none;
                padding: 10px;
            }
            .menu-card {
                border-radius: 10px;
                margin-bottom: 15px;
            }
            .menu-image {
                width: 80px;
                height: 80px;
                margin-right: 12px;
            }
                width: 48px;
                height: 48px;
                margin: 0 0 6px 0;
            }
            h1 {
                font-size: 1.1em;
            }
            .order-now-button {
                font-size: 0.98em;
                padding: 8px 0;
            }
        }
        @media (max-width: 400px) {
            .container {
                padding: 2px 0 2px 0;
            }
            .restaurant-card {
                padding: 4px 1vw;
            }
            h1 {
                font-size: 0.98em;
            }
            .order-now-button {
                font-size: 12px;
                padding: 6px 0;
            }
        }
        @media (max-width: 350px) {
            .container {
                padding: 1px 0 1px 0;
            }
            .restaurant-card {
                padding: 2px 0;
            }
            h1 {
                font-size: 0.85em;
            }
            .order-now-button {
                font-size: 11px;
                padding: 4px 0;
            }
        }
        h1 {
            text-align: center;
            color: #FDDE55;
            margin-bottom: 10px;
            font-size: 1.5em;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .search-query {
            text-align: center;
            color: #fff;
            font-size: 1em;
            margin-bottom: 18px;
        }
        .search-results {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }        .menu-card {
            display: flex;
            align-items: center;
            background: #ffffff;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .menu-image {
            width: 120px;
            height: 120px;
            margin-right: 25px;
            flex-shrink: 0;
        }
        .menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
        }
        .menu-info {
            flex: 1;
        }
        .menu-category {
            font-size: 0.9em;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .menu-name {
            font-size: 1.3em;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }
        .menu-description {
            font-size: 1em;
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        .menu-price {
            font-size: 1.2em;
            font-weight: 600;
            color: #FDDE55;
            margin-bottom: 15px;
        }        .order-btn {
            padding: 10px 25px;
            background: linear-gradient(90deg, #FDDE55 0%, #000000 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .order-btn:hover {
            background: linear-gradient(90deg, #000000 0%, #FDDE55 100%);
            transform: scale(1.05);
        }        .order-btn i {
            margin-right: 8px;
        }
        .total-price {
            font-size: 1.2em;
            font-weight: 600;
            color: #333;
            margin: 15px 0;
            padding: 10px;
            background: #f8f8f8;
            border-radius: 8px;
            text-align: right;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            gap: 10px;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f8f8f8;
            padding: 5px;
            border-radius: 8px;
        }
        
        .qty-btn {
            background: #FDDE55;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .qty-btn:hover {
            background: #000;
            color: #FDDE55;
        }
        
        .quantity-selector input {
            width: 50px;
            height: 32px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1em;
            background: white;
        }
        
        .quantity-selector input:focus {
            outline: none;
            border-color: #FDDE55;
        }
        
        .quantity-selector label {
            font-weight: 500;
            color: #666;
        }
          .order-controls {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .back-button {
            display: block;
            text-align: center;
            margin: 20px auto;
            padding: 12px 30px;
            background: linear-gradient(90deg, #000000 0%, #FDDE55 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .back-button:hover {
            background: linear-gradient(90deg, #FDDE55 0%, #000000 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hasil Pencarian</h1>
        <div class="search-query">
            <?php if ($query): ?>
                Menampilkan hasil untuk: <strong>"<?php echo htmlspecialchars($query); ?>"</strong>
            <?php else: ?>
                Silakan masukkan kata kunci pencarian.
            <?php endif; ?>
        </div>        <div class="search-results">            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="menu-card" data-menu-id="<?php echo $row['id']; ?>">
                        <div class="menu-image">
                            <img src="../../<?php echo htmlspecialchars($row['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['name']); ?>">
                        </div>
                        <div class="menu-info">
                            <div class="menu-category"><?php echo htmlspecialchars($row['category_name']); ?></div>
                            <div class="menu-name"><?php echo htmlspecialchars($row['name']); ?></div>
                            <div class="menu-description"><?php echo htmlspecialchars($row['description']); ?></div>
                            <div class="menu-price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></div>
                            
                            <?php if (!isset($_SESSION['user_id'])): ?>
                                <div style="background: #FFF3CD; color: #856404; padding: 15px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #FFEEBA;">
                                    Silakan <a href="login.php" style="color: #533f03; text-decoration: underline;">login</a> terlebih dahulu untuk melakukan pemesanan
                                </div>
                            <?php else: ?>
                                <form action="../payment_methods.php" method="POST" style="width: 100%;" class="order-form">
                                    <input type="hidden" name="confirm_order" value="1">
                                    <input type="hidden" name="menu_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="menu_name" value="<?php echo htmlspecialchars($row['name']); ?>">
                                    <input type="hidden" name="item_price" value="<?php echo $row['price']; ?>">
                                    <input type="hidden" id="base_price_<?php echo $row['id']; ?>" value="<?php echo $row['price']; ?>">
                                    <input type="hidden" id="total_amount_<?php echo $row['id']; ?>" name="total_amount" value="<?php echo $row['price']; ?>">
                                    <input type="hidden" name="payEmail" value="<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>">
                                    <input type="hidden" name="delivery_address" value="Akan diisi di halaman pembayaran">
                                    
                                    <div class="quantity-selector">
                                        <label for="quantity_<?php echo $row['id']; ?>">Jumlah:</label>
                                        <div class="quantity-controls">
                                            <button type="button" class="qty-btn minus" onclick="updateQuantity(<?php echo $row['id']; ?>, -1)">-</button>
                                            <input type="number" id="quantity_<?php echo $row['id']; ?>" name="quantity" value="1" min="1" max="99" 
                                                   onchange="validateQuantity(this, <?php echo $row['id']; ?>)">
                                            <button type="button" class="qty-btn plus" onclick="updateQuantity(<?php echo $row['id']; ?>, 1)">+</button>
                                        </div>
                                    </div>
                                    <div id="total_<?php echo $row['id']; ?>" class="total-price">
                                        Total: Rp <?php echo number_format($row['price'], 0, ',', '.'); ?>
                                    </div>
                                    
                                    <button type="submit" class="order-btn">
                                        <i class="fas fa-shopping-cart"></i>Pesan Sekarang
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-search"></i> Tidak ada hasil untuk pencarian "<?php echo htmlspecialchars($query); ?>"
                </div>
            <?php endif; ?>
        </div>
        <a href="../../catalog-menu.php" class="back-button">Kembali ke Menu</a>
    </div>
</body>
</html>
<?php
// Tutup koneksi
$conn->close();
?>