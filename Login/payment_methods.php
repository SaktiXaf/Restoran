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
}    // Process order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_order'])) {
    // Enhanced debug logging
    error_log("Debug - Payment Process Start =====================");
    error_log("Debug - POST data: " . print_r($_POST, true));
    error_log("Debug - SESSION data: " . print_r($_SESSION, true));
    
    $errors = [];
    
    // User validation
    if (!isset($_SESSION['user_id'])) {
        $errors[] = "Silakan login terlebih dahulu";
        error_log("Debug - User not logged in");
    }
    
    // Enhanced input validation with more detailed messages
    if (empty($_POST['payEmail'])) {
        $errors[] = "Email harus diisi";
    } elseif (!filter_var($_POST['payEmail'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
    }
    
    if (empty($_POST['delivery_address'])) {
        $errors[] = "Alamat pengiriman harus diisi";
    } elseif (strlen($_POST['delivery_address']) < 10) {
        $errors[] = "Alamat pengiriman terlalu pendek, mohon isi alamat lengkap";
    }

    // Enhanced total amount validation
    $total_amount = isset($_POST['total_amount']) ? preg_replace('/[Rp.,\s]/', '', $_POST['total_amount']) : '';
    if (empty($total_amount)) {
        $errors[] = "Total pembayaran harus diisi";
        error_log("Debug - Empty total amount");
    } elseif (!is_numeric($total_amount)) {
        $errors[] = "Format total pembayaran tidak valid";
        error_log("Debug - Non-numeric total amount: " . $_POST['total_amount']);
    } elseif ($total_amount <= 0) {
        $errors[] = "Total pembayaran harus lebih dari 0";
        error_log("Debug - Zero or negative total amount: " . $total_amount);
    }

    // Enhanced menu validation
    $menu_id = filter_var($_POST['menu_id'] ?? null, FILTER_VALIDATE_INT);
    if ($menu_id === false || $menu_id <= 0) {
        $errors[] = "Menu tidak valid, silakan pilih menu kembali";
        error_log("Debug - Invalid menu_id: " . ($_POST['menu_id'] ?? 'not set'));
    } else {
        // Verify menu exists and is active
        $check_menu = $conn->prepare("SELECT id, name, price FROM menu_items WHERE id = ? AND active = 1");
        if (!$check_menu) {
            $errors[] = "Terjadi kesalahan sistem saat memeriksa menu";
            error_log("Debug - Menu check prepare error: " . $conn->error);
        } else {
            $check_menu->bind_param("i", $menu_id);
            $check_menu->execute();
            $menu_result = $check_menu->get_result();
            if ($menu_result->num_rows === 0) {
                $errors[] = "Menu yang dipilih tidak tersedia";
                error_log("Debug - Menu not found or inactive: " . $menu_id);
            } else {
                $menu_data = $menu_result->fetch_assoc();
                $db_price = $menu_data['price'];
                error_log("Debug - Menu found: " . print_r($menu_data, true));
            }
        }
    }
    
    // Enhanced quantity validation
    $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
    if ($quantity === false || $quantity <= 0) {
        $errors[] = "Jumlah pesanan tidak valid, minimal 1";
        error_log("Debug - Invalid quantity: " . ($_POST['quantity'] ?? 'not set'));
    } elseif ($quantity > 100) {
        $errors[] = "Jumlah pesanan melebihi batas maksimal (100)";
        error_log("Debug - Quantity exceeds limit: " . $quantity);
    }
    
    // Enhanced price validation
    $item_price = filter_var($_POST['item_price'] ?? null, FILTER_VALIDATE_FLOAT);
    if ($item_price === false || $item_price <= 0) {
        $errors[] = "Harga menu tidak valid";
        error_log("Debug - Invalid price: " . ($_POST['item_price'] ?? 'not set'));
    } else if (isset($db_price) && abs($item_price - $db_price) > 0.01) {
        $errors[] = "Harga menu tidak sesuai, silakan refresh halaman";
        error_log("Debug - Price mismatch: submitted=" . $item_price . ", db=" . $db_price);
    }
    
    // Payment method validation
    if (empty($_POST['payment_method'])) {
        $errors[] = "Silakan pilih metode pembayaran";
        error_log("Debug - No payment method selected");
    }
    
    // If there are validation errors, store them in session and redirect
    if (!empty($errors)) {
        $_SESSION['payment_errors'] = $errors;
        $_SESSION['payment_form_data'] = $_POST; // Store form data for repopulation
        error_log("Debug - Validation errors: " . print_r($errors, true));
        error_log("Debug - Payment Process End with Errors =====================");
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    error_log("Debug - All validations passed, proceeding with order");
    // Begin transaction
    $conn->begin_transaction();

    try {        // Insert order with error handling
        $stmt = $conn->prepare("INSERT INTO orders (user_id, pay_email, total_amount, payment_method, delivery_address, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        if (!$stmt) {
            throw new Exception("Error preparing order statement: " . $conn->error);
        }
        
        $pay_email = $_POST['payEmail'];
        if (!$stmt->bind_param("isdss", $user_id, $pay_email, $total_amount, $payment_method, $delivery_address)) {
            throw new Exception("Error binding order parameters: " . $stmt->error);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Error executing order statement: " . $stmt->error);
        }
        
        $order_id = $conn->insert_id;
        if (!$order_id) {
            throw new Exception("Failed to get order ID");
        }
        
        // Close the first statement before creating a new one
        $stmt->close();

        // Insert order items with improved error handling
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_id, quantity, price) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Error preparing order items statement: " . $conn->error);
        }
        
        if (!$stmt->bind_param("iiid", $order_id, $menu_id, $quantity, $item_price)) {
            throw new Exception("Error binding order items parameters: " . $stmt->error);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Error executing order items statement: " . $stmt->error);
        }
        
        // Close the second statement
        $stmt->close();

        // Commit transaction
        $conn->commit();
          // Set success message and redirect
        $_SESSION['payment_success'] = "Pembayaran berhasil! Pesanan Anda sedang diproses.";
        header("Location: ../catalog-menu.php?order_success=1");
        exit();
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['payment_errors'] = ["Terjadi kesalahan saat memproses pembayaran: " . $e->getMessage()];
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metode Pembayaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F4CF47;
            --black: #1A1A1A;
            --white: #FFFFFF;
            --gray-light: #F5F5F5;
            --gray: #E0E0E0;
        }
          html, body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: var(--black);
            margin: 0;
            min-height: 100vh;
            padding: 20px 0;
            color: var(--black);
            max-width: 100%;
            overflow-x: hidden;
        }        .container {
            background: var(--white);
            max-width: 400px;
            min-width: 280px;
            width: 90vw;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.15);
            padding: 36px 28px 28px 28px;
            margin: 20px auto;
            overflow: hidden;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        .container:hover {
            box-shadow: 0 12px 40px rgba(79,209,197,0.18), 0 2px 12px rgba(44,62,80,0.10);
        }        .container::before {
            content: '';
            position: absolute;
            top: -60px; left: -60px;
            width: 160px; height: 160px;
            background: radial-gradient(circle, var(--gold) 0%, rgba(212, 175, 55, 0.1) 80%, transparent 100%);
            opacity: 0.15;
            z-index: 0;
        }
        .container::after {
            content: '';
            position: absolute;
            bottom: -40px; right: -40px;
            width: 100px; height: 100px;
            background: radial-gradient(circle, var(--gold-light) 0%, rgba(244, 207, 71, 0.1) 80%, transparent 100%);
            opacity: 0.1;
            z-index: 0;
        }h2 {
            text-align: center;
            margin-bottom: 30px;
            color: var(--black);
            font-weight: 700;
            font-size: 1.5em;
            letter-spacing: 1px;
            z-index: 1;
            position: relative;
            text-transform: uppercase;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gold);
        }
        form {
            width: 100%;
        }
        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 22px;
        }        .method {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 8px;
            border: 1px solid var(--gray);
            background: var(--white);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1em;
        }
        .method:hover {
            border-color: var(--gold);
            box-shadow: 0 2px 8px rgba(212, 175, 55, 0.15);
        }
        .method.selected {
            border: 1px solid var(--gold);
            background: rgba(212, 175, 55, 0.05);
            box-shadow: 0 2px 8px rgba(212, 175, 55, 0.15);
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #4fd1c5 0%, #38b2ac 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.08em;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }
        .btn-submit:hover {
            background: linear-gradient(90deg,rgb(195, 130, 34) 0%,rgb(193, 16, 36) 100%);
        }        input[type="email"], input[type="text"], textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 14px;
            border-radius: 8px;
            border: 1px solid var(--gray);
            margin-top: 8px;
            margin-bottom: 4px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: var(--white);
        }
        input[type="email"]:focus, input[type="text"]:focus, textarea:focus,
        input[type="email"]:hover, input[type="text"]:hover, textarea:hover {
            border-color: var(--gold);
            box-shadow: 0 2px 8px rgba(212, 175, 55, 0.15);
            outline: none;
        }
        #payAmount {
            text-align: center;
        }        label {
            font-weight: 600;
            color: var(--black);
            margin-bottom: 4px;
            display: block;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-group {
            margin-bottom: 24px;
        }
        /* Alert styles */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }        .alert-error {
            color: var(--black);
            background-color: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 8px;
        }
        .error-text {
            color: #DC2626;
            font-size: 0.85em;
            margin-top: 6px;
            display: none;
            font-weight: 500;
        }
        .has-error input,
        .has-error textarea {
            border-color: #DC2626;
        }
        .has-error .error-text {
            display: block;
        }
        @media (max-width: 600px) {
            .container {
                padding: 14px 2vw 18px 2vw;
                max-width: 99vw;
                min-width: unset;
            }
        }
        @media (max-width: 400px) {
            .container {
                padding: 8px 1vw 8px 1vw;
                min-width: unset;
                max-width: 100vw;
            }
            h2 {
                font-size: 1em;
            }
            .btn-submit, input[type="email"], input[type="text"] {
                font-size: 0.97em;
                padding: 9px;
            }
            .method {
                font-size: 0.97em;
                padding: 8px 6px;
            }
        }
        @media (max-width: 350px) {
            .container {
                padding: 2px 0 4px 0;
            }
            h2 {
                font-size: 0.92em;
            }
            .btn-submit, input[type="email"], input[type="text"] {
                font-size: 0.92em;
                padding: 7px;
            }
            .method {
                font-size: 0.92em;
                padding: 5px 2px;
            }
        }        .payment-form {
            width: calc(100% - 30px);
            margin: 20px auto 0;
            padding: 15px;
            background: var(--white);
            border-radius: 12px;
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input[type="email"],
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }        .total-display {
            font-size: 28px;
            font-weight: bold;
            color: var(--black);
            padding: 16px;
            background: rgba(212, 175, 55, 0.05);
            border: 1px solid var(--gold);
            border-radius: 8px;
            margin-top: 8px;
            text-align: center;
        }.btn-confirm {
            background: var(--gold);
            color: var(--black);
            padding: 14px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-confirm:hover {
            background: var(--gold-light);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
        }

        .method-icon {
            font-size: 1.4em;
            background: rgba(212, 175, 55, 0.1);
            padding: 8px;
            border-radius: 50%;
        }
        
        .method-label {
            font-weight: 500;
            color: var(--black);
        }
        .error-container {
            padding: 15px;
            margin: 20px 0;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            color: #721c24;
            background-color: #f8d7da;
            display: none;
        }
        .error-container.show {
            display: block;
        }
        .error-list {
            margin: 0;
            padding-left: 20px;
        }
        .error-list li {
            margin: 5px 0;
        }
    </style>
</head>
<body>    <div class="container">
        <div class="error-container <?php echo (!empty($_SESSION['payment_errors'])) ? 'show' : ''; ?>">
            <?php 
            if (!empty($_SESSION['payment_errors'])) {
                echo '<ul class="error-list">';
                foreach ($_SESSION['payment_errors'] as $error) {
                    echo '<li>' . htmlspecialchars($error) . '</li>';
                }
                echo '</ul>';
                // Clear the errors after displaying
                unset($_SESSION['payment_errors']);
            }
            ?>
        </div>
        <h2>Metode Pembayaran</h2>
        <form id="paymentForm" autocomplete="off">
            <div class="payment-methods">
                <div class="method selected" data-method="bank">
                    <span class="method-icon">🏦</span>
                    <span class="method-label">Bank Transfer (BCA, BNI, BRI, Mandiri, dll)</span>
                </div>
                <div class="method" data-method="gopay">
                    <span class="method-icon">💳</span>
                    <span class="method-label">GoPay (QRIS, GoPay App)</span>
                </div>
                <div class="method" data-method="ovo">
                    <span class="method-icon">👛</span>
                    <span class="method-label">OVO (QRIS, OVO App)</span>
                </div>
                <div class="method" data-method="dana">
                    <span class="method-icon">📱</span>
                    <span class="method-label">DANA (QRIS, DANA App)</span>
                </div>
                <div class="method" data-method="shopeepay">
                    <span class="method-icon">🛒</span>
                    <span class="method-label">ShopeePay (QRIS, ShopeePay App)</span>
                </div>
                <div class="method" data-method="tunai">
                    <span class="method-icon">💵</span>
                    <span class="method-label">Tunai (Bayar di Tempat)</span>
                </div>
            </div>
        </form>
        <div class="payment-form">            
            <form id="userPayForm" action="payment_methods.php" method="POST" autocomplete="off">                <input type="hidden" id="total_amount" name="total_amount">
                <input type="hidden" id="payment_method" name="payment_method" value="bank">
                <input type="hidden" id="menu_id" name="menu_id">
                <input type="hidden" id="quantity" name="quantity">
                <input type="hidden" id="item_price" name="item_price">
                <input type="hidden" name="confirm_order" value="1">
                
                <div class="form-group">
                    <label>Total Pembayaran:</label>
                    <div id="display_total" class="total-display"></div>
                </div>

                <div class="form-group">
                    <label for="payEmail">Email:</label>
                    <input type="email" id="payEmail" name="payEmail" required>
                    <div id="emailError" class="error-text">Email tidak valid</div>
                </div>

                <div class="form-group">
                    <label for="payRekening">Nomor Rekening:</label>
                    <input type="text" id="payRekening" name="payRekening" pattern="\d{10}" maxlength="10" required placeholder="Masukkan 10 digit nomor rekening">
                    <div id="rekeningError" class="error-text">Nomor rekening harus 10 digit angka</div>
                </div>

                <div class="form-group">
                    <label for="delivery_address">Alamat Pengiriman:</label>
                    <textarea id="delivery_address" name="delivery_address" required></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" name="confirm_order" class="btn-confirm">Konfirmasi Pembayaran</button>
                </div>
            </form>
        </div>
    </div>    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            
            // Ambil dan validasi semua parameter dengan logging
            const menuId = parseInt(urlParams.get('menu_id'));
            const quantity = parseInt(urlParams.get('quantity'));
            const price = parseInt(urlParams.get('price'));

            console.log('Debug - Payment Parameters:', {
                menuId: menuId,
                rawMenuId: urlParams.get('menu_id'),
                quantity: quantity,
                rawQuantity: urlParams.get('quantity'),
                price: price,
                rawPrice: urlParams.get('price')
            });

            // Validasi menu_id
            if (isNaN(menuId) || menuId <= 0) {
                console.error('Invalid menu_id:', urlParams.get('menu_id'));
                document.getElementById('display_total').textContent = 'Error: ID menu tidak valid';
                return;
            }

            // Validasi quantity
            if (isNaN(quantity) || quantity <= 0) {
                console.error('Invalid quantity:', urlParams.get('quantity'));
                document.getElementById('display_total').textContent = 'Error: Jumlah pesanan tidak valid';
                return;
            }

            // Validasi price
            if (isNaN(price) || price <= 0) {
                console.error('Invalid price:', urlParams.get('price'));
                document.getElementById('display_total').textContent = 'Error: Harga tidak valid';
                return;
            }

            // Hitung total
            const totalNum = price * quantity;            // Set nilai-nilai ke hidden fields satu kali saja
            document.getElementById('menu_id').value = menuId;
            document.getElementById('quantity').value = quantity;
            document.getElementById('item_price').value = price;
            document.getElementById('total_amount').value = totalNum;

            if (!isNaN(totalNum) && totalNum > 0) {
                const formatter = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                });
                const formattedTotal = formatter.format(totalNum);
                  document.getElementById('display_total').textContent = formattedTotal;
                document.getElementById('display_total').style.color = '#000000';
                
                console.log('Debug values:', {
                    formatted: formattedTotal,
                    raw: totalNum,
                    menu_id: menuId,
                    quantity: quantity,
                    price: price
                });
            } else {
                document.getElementById('display_total').textContent = 'Error: Total pembayaran tidak valid';
                document.getElementById('display_total').style.color = '#DC2626';
                console.error('Invalid total calculation:', { menuId, quantity, price, total: totalNum });
            }
        });

        // Metode pembayaran interaktif
        const methods = document.querySelectorAll('.method');
        methods.forEach(method => {
            method.addEventListener('click', function() {
                methods.forEach(m => m.classList.remove('selected'));
                this.classList.add('selected');
                const selectedMethod = this.getAttribute('data-method');
                document.getElementById('payment_method').value = selectedMethod;
            });
        });

        // Function to show field error
        function showFieldError(fieldId, errorId, show) {
            const field = document.getElementById(fieldId);
            const error = document.getElementById(errorId);
            if (error) {
                error.style.display = show ? 'block' : 'none';
            }
            if (field) {
                field.closest('.form-group').classList[show ? 'add' : 'remove']('has-error');
            }
        }

        // Submit handler untuk userPayForm
        const userPayForm = document.getElementById('userPayForm');
        userPayForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Reset previous errors
            document.querySelectorAll('.has-error').forEach(el => {
                el.classList.remove('has-error');
            });
            document.querySelectorAll('.error-text').forEach(el => {
                el.style.display = 'none';
            });
            
            // Validasi input
            const inputEmail = document.getElementById('payEmail').value.trim();
            const inputRekening = document.getElementById('payRekening').value.trim();
            const deliveryAddress = document.getElementById('delivery_address').value.trim();
            const totalAmount = document.getElementById('total_amount').value;
            
            let hasErrors = false;
            
            // Validasi email
            if (!inputEmail || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inputEmail)) {
                showFieldError('payEmail', 'emailError', true);
                hasErrors = true;
            }
            
            // Validasi rekening
            if (!inputRekening || !/^\d{10}$/.test(inputRekening)) {
                showFieldError('payRekening', 'rekeningError', true);
                hasErrors = true;
            }
            
            // Validasi alamat
            if (!deliveryAddress) {
                showFieldError('delivery_address', 'addressError', true);
                hasErrors = true;
            }
            
            // Validasi jumlah pembayaran
            if (!totalAmount || isNaN(totalAmount) || parseFloat(totalAmount) <= 0) {
                hasErrors = true;
                alert('Total pembayaran tidak valid');
            }
            
            if (!hasErrors) {
                this.submit();
            }
        });
    </script>
</body>
</html>
