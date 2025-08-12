<?php
session_start();
require_once '../is_admin.php';

if (!IS_ADMIN) {
    header("Location: ../Login/daftar/daftar.php");
    exit();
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

$menu = null;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "SELECT * FROM menu WHERE id = $id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $menu = $result->fetch_assoc();
    } else {
        header("Location: ../admin_dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #000000, #1a1a1a);
            color: #fff;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #000;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #FDDE55;
            box-shadow: 0 0 10px rgba(253, 222, 85, 0.2);
        }

        .current-image {
            margin: 10px 0;
        }

        .current-image img {
            max-width: 200px;
            border-radius: 5px;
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
            width: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(253, 222, 85, 0.3);
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #000;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            color: #FDDE55;
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="process_edit_menu.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $menu['id']; ?>">
            
            <div class="form-group">
                <label for="nama">Nama Menu</label>
                <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($menu['nama']); ?>" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required><?php echo htmlspecialchars($menu['deskripsi']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="number" id="harga" name="harga" value="<?php echo $menu['harga']; ?>" step="1000" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="makanan" <?php echo $menu['kategori'] == 'makanan' ? 'selected' : ''; ?>>Makanan</option>
                    <option value="minuman" <?php echo $menu['kategori'] == 'minuman' ? 'selected' : ''; ?>>Minuman</option>
                </select>
            </div>

            <div class="form-group">
                <label>Gambar Saat Ini</label>
                <div class="current-image">
                    <img src="../uploads/<?php echo htmlspecialchars($menu['gambar']); ?>" alt="Current menu image">
                </div>
                <label for="gambar">Ganti Gambar (opsional)</label>
                <input type="file" id="gambar" name="gambar" accept="image/*">
            </div>

            <button type="submit" class="submit-btn">Update Menu</button>
        </form>
        <a href="../admin_dashboard.php" class="back-link">← Kembali ke Dashboard</a>
    </div>
</body>
</html><?php
$conn->close();
?>
