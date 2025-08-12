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

// Initialize user data
$user = null;
$profile_pic = 'Login/daftar/assets/provile.png';

// Get user data if logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM pengguna WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Set profile picture if user has one
        if (!empty($user['profile_pic'])) {
            $profile_pic = 'Login/' . $user['profile_pic'];
        }    }
    $stmt->close();
}

// Process feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['email'], $_POST['message'])) {
    $nama = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pesan = trim($_POST['message']);
    
    if ($nama && $email && $pesan) {
        $stmt = $conn->prepare("INSERT INTO saran_kritik (nama, email, pesan) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $nama, $email, $pesan);
        if ($stmt->execute()) {
            echo "<script>alert('Terima kasih! Masukan Anda telah kami terima.');</script>";
        } else {
            echo "<script>alert('Maaf, terjadi kesalahan. Silakan coba lagi.');</script>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Maemyuk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="menu_update.js"></script>
    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f0f0f0;
            color: #333;
            background-size: cover;
            background-position: center;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            color: #fff;
            z-index: 1000;
            transition: padding 0.3s, background-color 0.3s;
        }
        
        .nav-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .navbar.scrolled {
            padding: 15px 40px;
            background: rgba(0, 0, 0, 0.92);
        }
        
        .menu-section {
            padding: 80px 20px;
            margin-top: 60px;
        }

        .menu-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .menu-category {
            margin-bottom: 40px;
        }

        .menu-category h2 {
            color: #000;
            font-size: 2em;
            margin-bottom: 20px;
            text-align: center;
            text-transform: uppercase;
            position: relative;
            padding-bottom: 10px;
        }

        .menu-category h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #FFD700;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            padding: 20px;
        }

        .menu-item {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .menu-item:hover {
            transform: translateY(-5px);
        }

        .menu-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .menu-item-info {
            padding: 20px;
        }

        .menu-item-info h3 {
            margin: 0 0 10px;
            color: #000;
            font-size: 1.2em;
        }

        .menu-item-info .description {
            color: #666;
            margin: 0 0 15px;
            font-size: 0.9em;
            line-height: 1.4;
        }

        .menu-item-info .price {
            color: #FFD700;
            font-weight: bold;
            font-size: 1.1em;
            margin: 0;
        }

        @media (max-width: 768px) {
            .menu-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
            
            .menu-item-info {
                padding: 15px;
            }
        }

        .navbar ul {
            list-style: none;
            display: flex;
            gap: 40px;
            margin: 0;
            padding: 0;
        }

        .navbar .logo {
            font-size: 1.8em;
            font-weight: 800;
            letter-spacing: 1.5px;
            background: linear-gradient(45deg, #fff, #FDDE55);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: transform 0.3s;
        }

        .navbar .logo:hover {
            transform: scale(1.05);
        }

        .navbar ul li a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-weight: 600;
            font-size: 1.05em;
            letter-spacing: 0.5px;
            padding: 8px 0;
            position: relative;
            transition: color 0.3s;
        }

        .navbar ul li a::after {
        }

        .navbar ul li a:hover {
            color: #fff;
        }

        .navbar ul li a:hover::after {
            width: 100%;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }
            .navbar.scrolled {
                padding: 12px 20px;
            }
            .navbar ul {
                gap: 25px;
            }
            .navbar .logo {
                font-size: 1.5em;
            }
            .navbar ul li a {
                font-size: 0.95em;
            }
        }

        @media (max-width: 576px) {
            .navbar ul {
                gap: 15px;
            }
            .navbar .logo {
                font-size: 1.3em;
            }
            .navbar ul li a {
                font-size: 0.9em;
            }
        }
.heritage-section {
  position: relative;
  width: 100%;
  height: 100vh;
  margin: 0;
  padding: 0;
  overflow: hidden;
}

.heritage-image {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100vh;
}

.heritage-image img {
  width: 100%;
  height: 100vh;
  object-fit: cover;
  object-position: center;
}

.heritage-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(to right, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.4) 100%);
  display: flex;
  align-items: center;
  padding-left: 10%;
}

.heritage-text {
  max-width: 600px;
  color: white;
  position: relative;
  text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.heritage-text h1 {
  font-size: 3.5em;
  font-weight: bold;
  margin-bottom: 20px;
  line-height: 1.2;
}

.heritage-text p {
  font-size: 1.2em;
  line-height: 1.6;
}

@media (max-width: 768px) {
    .heritage-text h1 {
        font-size: 2.5em;
    }
    .heritage-text p {
        font-size: 1.1em;
    }
    .heritage-overlay {
        padding-left: 20px;
        padding-right: 20px;
    }
}

@media (max-width: 480px) {
    .heritage-text h1 {
        font-size: 2em;
    }
    .heritage-text p {
        font-size: 1em;
    }
}                .promo-section {
            margin: 0;
            padding: 48px 0 24px 0;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            background-image: url('bckpm.jpg'); /* Ganti dengan URL gambar yang diinginkan */
            background-size: cover;
            background-position: right ; /* Mengatur posisi gambar di bagian bawah tengah */
            background-repeat: no-repeat; /* Mencegah pengulangan gambar */
            background-attachment: fixed; /* Membuat gambar tetap saat scroll */
            filter: brightness(0.9); /* Menambahkan efek kecerahan */
        }
        .promo-section h2 {
            color: #FDDE55;
            font-size: 2em;
            margin-bottom: 18px;
        }
        .promo-slider {
            display: flex;
            justify-content: center;
            gap: 18px;
            position: relative;
            overflow: hidden;
            width: 700px;  
            margin: 0 auto;
            height: 150px;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            background: #f8fff8;
        }
        .promo-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.7s, transform 0.7s;
            z-index: 1;
        }
        .promo-slide.active {
            opacity: 1;
            z-index: 2;
            transform: translateX(0);
        }
        .promo-slide.next,
        .promo-slide.prev {
            opacity: 0;
            z-index: 1;
        }
        .promo-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 13px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .promo-slide img:active {
            transform: scale(0.97);
            box-shadow: 0 4px 16px rgba(0,170,19,0.18);
        }
        .promo-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
            z-index: 3;
        }
        .promo-btn {
            display: none;
        }
        .promo-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
        }
        .promo-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #ccc;
            cursor: pointer;
            transition: background 0.2s;
        }
        .promo-dot.active {
            background: #FDDE55;
        }
        .promo-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0; top: 0;
            width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.45);
            justify-content: center;
            align-items: center;
        }
        .promo-modal-content {
            background: #fff;
            border-radius: 14px;
            padding: 32px 24px;
            max-width: 400px;
            width: 90vw;
            box-shadow: 0 8px 32px rgba(0,0,0,0.18);
            text-align: center;
            position: relative;
        }
        .promo-modal-content img {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 18px;
        }
        .promo-modal-close {            position: absolute;
            top: 10px; right: 16px;
            background: none;
            border: none;
            font-size: 1.5em;
            color: #FDDE55;
            cursor: pointer;
        }
        .promo-modal-title {
            font-size: 1.2em;
            font-weight: bold;
            color: #00AA13;
            margin-bottom: 10px;
        }
        .promo-modal-desc {
            color: #444;
            font-size: 1em;
        }
        .catalog-section {
            position: relative;
            padding: 80px 40px;
            background: url('catalog.jpg') center/cover fixed;
            margin: 0;
        }

        .catalog-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.75);
            z-index: 1;
        }

        .catalog-section h2 {
            position: relative;
            text-align: center;
            color: #ffffff;
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 50px;
            letter-spacing: 1px;
            z-index: 2;
        }        .catalog-section h2:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #FDDE55, #000000);
            border-radius: 2px;
        }        
        
        .catalog-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .menu-card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 170, 19, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 170, 19, 0.15);
        }

        .menu-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .menu-card:hover img {
            transform: scale(1.08);
        }

        .menu-info {
            padding: 25px;
            background: #ffffff;
            position: relative;
        }        .menu-title {
            color: #FDDE55;
            font-size: 1.4em;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }

        .menu-desc {
            color: #555;
            font-size: 1.05em;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .menu-price {            font-size: 1.3em;
            font-weight: 700;
            color: #FDDE55;
            margin-bottom: 20px;
        }        
        .order-btn {
            width: 100%;
            padding: 14px 0;
            border: none;
            border-radius: 12px;
            background: linear-gradient(90deg, #FDDE55 0%, #000000 100%);
            color: #fff;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .order-btn:hover {
            background: linear-gradient(90deg, #000000 0%, #FDDE55 100%);
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0, 170, 19, 0.2);
        }

        @media (max-width: 768px) {
            .catalog-section {
                padding: 40px 20px;
            }
            .catalog-section h2 {
                font-size: 2em;
            }
            .catalog-grid {
                gap: 25px;
            }
            .menu-card img {
                height: 180px;
            }
        }

        @media (max-width: 480px) {
            .catalog-section {
                padding: 30px 15px;
            }
            .menu-info {
                padding: 20px;
            }
            .menu-title {
                font-size: 1.2em;
            }
            .menu-desc {
                font-size: 1em;
            }
        }        .sidebar {
            position: fixed;
            top: 0;
            left: -100%;            width: 280px;
            height: 100vh;
            padding: 32px 24px;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: #fff;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            gap: 16px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            border-right: 1px solid rgba(0, 170, 19, 0.1);
            opacity: 0;
            visibility: hidden;
        }        .sidebar a {
            color: #fff;
            text-decoration: none;
            font-size: 1.05em;
            padding: 12px 16px;
            border-radius: 12px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }        .sidebar a i {
            font-size: 1.2em;
            color: #FDDE55;
            transition: transform 0.3s ease;
        }
        .sidebar a:hover {            background: rgba(253, 222, 85, 0.08);
            color: #FDDE55;
            transform: translateX(6px);
        }
        .sidebar a:hover i {
            transform: scale(1.1);
        }
        .sidebar .logout-btn {
            margin-top: auto;
            background: rgba(255, 77, 77, 0.1);
            color: #ff4d4d;
            text-align: center;
            padding: 14px 18px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 77, 77, 0.2);
        }
        .sidebar .logout-btn:hover {
            background: #ff4d4d;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 77, 77, 0.2);
        }
        .close-btn {
            background: none;
            border: none;
            color: #666;
            font-size: 1.4em;
            align-self: flex-end;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
            margin: -12px -8px 0 0;
        }
        .close-btn:hover {
            color: #FDDE55;
            transform: rotate(90deg);
            background: rgba(253, 222, 85, 0.08);
        }        .open-btn {
            background: none;
            border: none;
            color: #fff;
            font-size: 1.2em;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .open-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .open-btn i {
            font-size: 1.2em;
            transition: transform 0.3s ease;
        }
        .open-btn:hover i {
            transform: scale(1.1);
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 260px;
                left: -260px;
            }
            .open-btn {
                width: 38px;
                height: 38px;
            }
        }
        @media (max-width: 480px) {
            .sidebar {
                width: 100%;
                left: -100%;
            }
        }

.feedback-section {
  background: #000000;
  margin: 0;
  padding: 0;
  max-width: 1000px;
  border-radius: 0;
  box-shadow: none;
  display: flex;
  flex-direction: column;
  align-items: center;
}
.feedback-flex {
  display: flex;
  flex-direction: row;
  gap: 40px;
  width: 100%;
  justify-content: center;
  align-items: stretch;
}
.feedback-form {
  width: 100%;
  max-width: 440px;
  display: flex;
  flex-direction: column;
  gap: 18px;
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 2px 12px rgba(0,170,19,0.08);
  padding: 28px 22px 22px 22px;
  flex: 1 1 440px;
  border: 1.5px solid #b2f5ea;
  position: relative;
  transition: box-shadow 0.2s, border 0.2s;
}
.feedback-form:hover {
  box-shadow: 0 8px 32px rgba(253, 222, 85, 0.18);
  border: 1.5px solid #FDDE55;
}
.feedback-row {
  display: flex;
  gap: 18px;
  flex-wrap: wrap;
}
.feedback-field {
  flex: 1 1 160px;
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.feedback-field label {
  color: #FDDE55;
  font-weight: 600;
  font-size: 1em;
  margin-bottom: 2px;
}
.feedback-field label span {
  color: #e53e3e;
  font-size: 1.1em;
}
.feedback-field input,
.feedback-field textarea {
  border: 1.5px solid #b2f5ea;
  border-radius: 9px;
  padding: 12px 14px;
  font-size: 1em;
  background: #f8fff9;
  color: #222;
  transition: border 0.2s, box-shadow 0.2s;
  resize: none;
  box-shadow: 0 1px 4px rgba(0,170,19,0.06);
}
.feedback-field input:focus,
.feedback-field textarea:focus {  border: 1.5px solid #FDDE55;
  outline: none;
  box-shadow: 0 2px 8px rgba(253, 222, 85, 0.10);
}
.feedback-btn {            background: linear-gradient(90deg, #FDDE55 0%, #000000 100%);
            color: #fff;
  border: none;
  border-radius: 12px;
  padding: 15px 0;
  font-size: 1.12em;
  font-weight: bold;
  box-shadow: 0 2px 8px rgba(44,62,80,0.10);
  transition: background 0.2s, transform 0.2s;
  margin-top: 10px;
  letter-spacing: 0.04em;
  cursor: pointer;
}
.feedback-btn:hover {
  background: linear-gradient(90deg, #000000 0%, #FDDE55 100%);
  transform: scale(1.045);
}
.feedback-info {
  flex: 1 1 280px;
  background: linear-gradient(120deg, #f8fff9 60%, #e0ffe7 100%);
  border-radius: 18px;
  box-shadow: 0 4px 24px rgba(0,170,19,0.13);
  padding: 38px 28px 28px 28px;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  align-items: center;
  min-width: 220px;
  max-width: 340px;
  margin-left: 0;
  border: 1.5px solid #b2f5ea;
  position: relative;
}
.feedback-info h3 {
  color: #FDDE55;
  font-size: 1.3em;
  font-weight: bold;
  margin-bottom: 10px;
  text-align: center;
}
.feedback-info p {
  color: #222;
  font-size: 1.08em;
  line-height: 1.6;
  text-align: center;
}
@media (max-width: 900px) {
  .feedback-section {
    max-width: 98vw;
    border-radius: 12px;
    margin: 16px 2vw 32px 2vw;
    padding: 18px 0 24px 0;
  }
  .feedback-flex {
    flex-direction: column;
    gap: 18px;
    align-items: stretch;
  }
  .feedback-info {
    max-width: 100%;
    min-width: 0;
    margin-left: 0;
    align-items: center;
    text-align: center;
    padding: 22px 10vw 18px 10vw;
  }
}
@media (max-width: 500px) {
  .feedback-form {
    padding: 8px 2vw 10px 2vw;
    font-size: 0.97em;
  }
  .feedback-info {
    padding: 12px 2vw;
    font-size: 0.97em;
  }
}

        .promo-section2 {
            margin: 0;
            padding: 32px 0 24px 0;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            background-image: url('fruits.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            filter: brightness(0.9);
            width: 100%;
            margin-top: 50px; /* Menambahkan jarak antara promo-section2 dan catalog-section */
        }
        .promo-section2 h2 {
            color: black;
            font-size: 1.8em;
            margin-bottom: 24px;
        }
        .promo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 28px;
            padding: 0 32px;
        }
        .promo-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .promo-card:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        }
        .promo-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .promo-info {
            padding: 16px;
        }
        .promo-info h3 {
            font-size: 1.2em;
            color: #222;
            margin-bottom: 8px;
        }
        .promo-info p {
            font-size: 0.97em;
            color: #666;
        }        .menu-drink {
            margin: 60px auto;
            padding: 80px 40px;
            text-align: center;
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.7)), url('fruits.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            max-width: 1200px;
            position: relative;
            overflow: hidden;
        }
        .menu-drink::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;            height: 5px;
            background: linear-gradient(90deg, #FDDE55, #000000);
        }        .menu-drink h2 {
            color: #ffffff;
            font-size: 2.4em;
            font-weight: 800;
            margin-bottom: 40px;
            position: relative;
            display: inline-block;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .menu-drink h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #00AA13, #38b2ac);
            border-radius: 2px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }.drink-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 0;
        }.drink-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(0, 170, 19, 0.08);
            position: relative;
        }
        .drink-card:hover {            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
            border-color: rgba(253, 222, 85, 0.2);
        }.drink-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .drink-card:hover img {
            transform: scale(1.08);
        }
        .drink-info {
            padding: 20px 15px;
            background: #ffffff;
            position: relative;
        }
        .drink-info h3 {
            font-size: 1.2em;
            color: #1a1a1a;
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .drink-info p {
            font-size: 1.05em;
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }        .drink-price {
            color: #FDDE55;
            font-weight: 700;
            font-size: 1.3em;
            margin-bottom: 15px;
            display: block;
        }        .drink-card .order-btn {
            display: block;
            width: 100%;
            padding: 14px 0;            background: linear-gradient(90deg, #FDDE55, #000000);
            color: white;
            text-align: center;
            border: none;
            border-radius: 12px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .drink-card .order-btn:hover {
            background: linear-gradient(90deg, #007b0c, #319795);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 170, 19, 0.2);
        }        @media (max-width: 1200px) {
            .drink-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
            }
            .menu-drink {
                padding: 50px 30px;
                margin: 40px 20px;
            }
        }

        @media (max-width: 992px) {
            .drink-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }
            .menu-drink {
                padding: 45px 25px;
            }
        }

        @media (max-width: 576px) {
            .drink-grid {
                grid-template-columns: 1fr;
                max-width: 500px;
            }
            .menu-drink {
                padding: 40px 20px;
                border-radius: 16px;
            }
            .menu-drink h2 {
                font-size: 1.8em;
            }
            .drink-card img {
                height: 200px;
            }
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.6); /* Background gelap dengan transparansi */
            justify-content: center;
            align-items: flex-start; /* Letakkan modal di bagian atas */
            padding-top: 50px; /* Tambahkan jarak dari atas */
        }

        .modal-content {
            position: relative;
            background: linear-gradient(135deg, #f7fafc 0%, #e6fffa 100%);
            margin: auto;
            padding: 28px 22px 24px 22px;
            border: none;
            width: 92%;
            max-width: 380px;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(44, 62, 80, 0.13), 0 1.5px 8px rgba(44,62,80,0.08);
            animation: fadeIn 0.3s ease-in-out;
            text-align: center;
            z-index: 10;
        }
        .modal-content h2 {
            color: #00AA13;
            font-size: 1.3em;
            font-weight: 700;
            margin-bottom: 14px;
            letter-spacing: 0.5px;
        }
        .order-details {
            margin-bottom: 18px;
        }
        #orderItemName {
            font-size: 1.1em;
            font-weight: 600;
            color: #222;
            margin-bottom: 10px;
        }
        .order-image, #orderItemImage {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 14px;
            box-shadow: 0 2px 8px rgba(0,170,19,0.08);
        }
        .order-details label {
            font-size: 1em;
            color: #319795;
            font-weight: 600;
            margin-bottom: 4px;
            display: block;
        }
        #orderQuantity {
            width: 60px;
            text-align: center;
            font-size: 1.1em;
            border: 1px solid #b2f5ea;
            border-radius: 7px;
            padding: 6px 0;
            margin: 0 0 10px 0;
            background: #e6fffa;
            color: #222;
            transition: border 0.2s;
        }
        #orderQuantity:focus {
            border: 1.5px solid #00AA13;
            outline: none;
        }
        .order-total p {
            font-size: 1.08em;
            color: #222;
            margin: 12px 0 18px 0;
            font-weight: 600;
        }
        #orderTotalPrice {            color: #FDDE55;
            font-weight: bold;
            font-size: 1.1em;
        }
        #confirmOrderBtn {
            background: linear-gradient(90deg, #00AA13 0%, #38b2ac 100%);
            color: white;
            border: none;
            padding: 12px 0;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.08em;
            font-weight: bold;
            width: 100%;
            box-shadow: 0 2px 8px rgba(44,62,80,0.08);
            transition: background 0.2s, transform 0.2s;
            margin-top: 8px;
        }
        #confirmOrderBtn:hover {
            background: linear-gradient(90deg, #007b0c 0%, #319795 100%);
            transform: scale(1.04);
        }
        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            color: #00AA13;
            font-size: 26px;
            font-weight: bold;
            cursor: pointer;
            background: none;
            border: none;
            transition: color 0.2s;
            z-index: 20;
        }
        .close-btn:hover {
            color: #ff4d4d;
        }
        @media (max-width: 500px) {
            .modal-content {
                padding: 16px 6vw 18px 6vw;
                max-width: 98vw;
            }
            .order-image, #orderItemImage {
                height: 120px;
            }
        }

        .success-animation {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #00AA13;
            color: white;
            padding: 20px;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: bold;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
            z-index: 1001;
        }

        .profile-section {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(253, 222, 85, 0.05);
            border-radius: 12px;
            border: 1px solid rgba(253, 222, 85, 0.1);
        }

        .profile-picture {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #FDDE55;
            box-shadow: 0 0 10px rgba(253, 222, 85, 0.2);
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .profile-info .username, 
        .profile-info .email {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95em;
            color: #fff;
            font-weight: 500;
        }

        .profile-info .username i, 
        .profile-info .email i {
            color: #FDDE55;
            font-size: 1.1em;
            width: 16px;
            text-align: center;
        }                .navbar-search-anim {
          position: relative;
          display: flex;
          align-items: center;
          margin-left: 18px;
        }

        .search-modal {
          display: none;
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background: rgba(0, 0, 0, 0.6);
          z-index: 9999;
          opacity: 0;
          visibility: hidden;
          transition: opacity 0.3s ease-out, visibility 0.3s ease-out;
        }

        .search-modal.active {
          display: flex;
          opacity: 1;
          visibility: visible;
          justify-content: center;
          align-items: flex-start;
          padding-top: 80px;
        }

        .search-modal-content {
          background: #fff;
          padding: 25px;
          border-radius: 15px;
          width: 90%;
          max-width: 600px;
          position: relative;
          box-shadow: 0 4px 24px rgba(0, 0, 0, 0.25);
          transform: translateY(-30px);
          opacity: 0;
          transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
              opacity 0.3s ease-out;
        }

        .search-modal.active .search-modal-content {
          transform: translateY(0);
          opacity: 1;
        }

        .search-modal-form {
          display: flex;
          gap: 15px;
        }

        .search-modal-form input {
          flex: 1;
          padding: 14px 18px;
          border: 2px solid #e0ffe7;
          border-radius: 10px;
          font-size: 1.1em;
          outline: none;
          transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .search-modal-form input:focus {
          border-color: #00AA13;
          box-shadow: 0 0 0 3px rgba(0, 170, 19, 0.1);
        }

        .search-modal-form button {
          background: #00AA13;
          color: white;
          border: none;
          padding: 12px 24px;
          border-radius: 10px;
          cursor: pointer;
          font-weight: 500;
          display: flex;
          align-items: center;
          gap: 8px;
          transition: background-color 0.3s ease, 
              transform 0.2s ease, 
              box-shadow 0.3s ease;
        }

        .search-modal-form button:hover {
          background: #007b0c;
          transform: translateY(-1px) scale(1.02);
          box-shadow: 0 4px 12px rgba(0, 170, 19, 0.2);
        }

        .search-modal-form button:active {
          transform: translateY(1px);
        }

        .close-search-modal {
          position: absolute;
          top: 15px;
          right: 15px;
          background: none;
          border: none;
          font-size: 1.5em;
          color: #666;
          cursor: pointer;
          padding: 8px;
          border-radius: 50%;
          transition: color 0.3s ease, background-color 0.3s ease;
        }

        .close-search-modal:hover {
          color: #00AA13;
          background-color: rgba(0, 170, 19, 0.1);
        }

        .navbar-search-btn {
          background: none;
          border: none;
          color: #fff;
          font-size: 1.4em;
          cursor: pointer;
          padding: 8px;
          border-radius: 50%;
          transition: all 0.3s ease;
        }

        .navbar-search-btn:hover {
          background: rgba(255, 255, 255, 0.15);
          transform: scale(1.1);
        }
            right: 0;
          }
          .navbar-search-anim.active .navbar-search-form {
            width: calc(100vw - 80px);
            min-width: 120px;
            margin-left: 0;
            left: 0;
            right: auto;
          }
          .navbar-search-anim.active .navbar-search-btn {
            transform: translateX(-60vw) scale(1.1);
          }
        }

        
.search-container {
    position: relative;
    margin-left: 20px;
    display: flex;
    align-items: center;
}

.search-icon {
    background: none;
    border: none;
    color: #FDDE55;
    cursor: pointer;
    font-size: 1.2em;
    padding: 10px;
    transition: all 0.3s ease;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-icon:hover {
    background: rgba(253, 222, 85, 0.1);
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(253, 222, 85, 0.2);
}

.search-form {
    position: absolute;
    right: 100%;
    top: 50%;
    transform: translateY(-50%);
    display: flex;
    align-items: center;
    width: 0;
    overflow: hidden;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    background: linear-gradient(145deg, rgba(0, 0, 0, 0.95), rgba(20, 20, 20, 0.95));
    border-radius: 30px;
    margin-right: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
}

.search-form.active {
    width: 300px;
    opacity: 1;
    visibility: visible;
    border: 1px solid rgba(253, 222, 85, 0.3);
    padding: 6px 20px;
}

.search-form input {
    width: 100%;
    padding: 12px 15px;
    border: none;
    background: transparent;
    color: #fff;
    font-size: 0.95em;
    outline: none;
    letter-spacing: 0.5px;
}

.search-form input::placeholder {
    color: rgba(255, 255, 255, 0.6);
    font-style: italic;
}

.search-submit {
    background: none;
    border: none;
    color: #FDDE55;
    cursor: pointer;
    padding: 8px;
    opacity: 0;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-form.active .search-submit {
    opacity: 1;
}

.search-submit:hover {
    transform: scale(1.1);
    color: #fff;
}

@media (max-width: 768px) {
    .search-form.active {
        width: 240px;
        padding: 4px 15px;
    }
    
    .search-form input {
        padding: 10px 12px;
        font-size: 0.9em;
    }
}
    </style>
</head>
<body>    <nav class="navbar">
        <div class="nav-left">
            <button class="open-btn" id="openSidebar">
                <i class="fas fa-bars"></i>
            </button>
            <div class="logo">maemyuk</div>
        </div>
        <ul>
            <li><a href="#">Home</a></li>            
            <li><a href="#promo">Promo</a></li>
            <li><a href="#menu">Menu</a></li>
            <li><a href="#lokasi">Lokasi</a></li>
            <li><a href="#feedback">Contact</a></li>
        </ul>        <div class="navbar-search-anim" id="navbarSearchAnim">
            <button class="navbar-search-btn" id="openSearchModal" title="Cari">
                <i class="fas fa-search"></i>
            </button>
        </div>

        <!-- Search Modal -->
        <div id="searchModal" class="search-modal">
            <div class="search-modal-content">
                <form action="Login/daftar/search.php" method="GET" class="search-modal-form">
                    <input type="text" name="query" placeholder="Cari menu, minuman, promo..." required>
                    <button type="submit">
                        <i class="fas fa-search"></i>
                        <span>Cari</span>
                    </button>
                </form>
                <button class="close-search-modal" id="closeSearchModal" title="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
    </nav>    <div class="sidebar" id="sidebar">
        <button class="close-btn" id="closeSidebar">&times;</button>
        <div class="profile-section">
            <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile Picture" class="profile-picture">
            <div class="profile-info">
                <div class="username">
                    <i class="fas fa-user"></i>
                    <?php echo isset($user['name']) ? htmlspecialchars($user['name']) : 'Guest'; ?>
                </div>
                <div class="email">
                    <i class="fas fa-envelope"></i>
                    <?php echo isset($user['email']) ? htmlspecialchars($user['email']) : 'Please login'; ?>
                </div>
            </div>
        </div>
        <a href="Login/profil.php"><i class="fas fa-user"></i> Profile</a>
        <a href="#"><i class="fas fa-universal-access"></i> Aksibilitas</a>
        <a href="#"><i class="fas fa-cogs"></i> Setelan Umum</a>
        <a href="Login/payment_methods.php"><i class="fas fa-credit-card"></i> Metode Pembayaran</a>
        <a href="Login/orders.php"><i class="fas fa-receipt"></i> Order</a>
        <a href="Login/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>      <div class="heritage-section">
      <div class="heritage-image">
        <img src="home.jpg" alt="Ikan Goreng Khas Indonesia" />
      </div>
      <div class="heritage-overlay">
        <div class="heritage-text">
          <h1>Merasakan<br>Kemajuan makanan<br>Cepat saji</h1>
          <p>
            Selamat datang di Maemyuk Restoran, tempat kami menghadirkan cita rasa makanan cepat saji ke meja Anda. 
            Restoran kami menawarkan pengalaman bersantap yang akan membawa Anda dalam kemajuan teknologi.
            Dimana Anda akan dilayani secara cepat dan mendapatkan makanan dengan bahan yang sangat berkualitas.
          </p>
        </div>
      </div>
    </div>
    <?php
    require_once 'db_connect.php';
    $sql = "SELECT * FROM promos WHERE active = 1 ORDER BY id DESC";
    $promos = $conn->query($sql);
    ?>
    <section class="promo-section" id="promo">
        <h2>Promo Spesial Hari Ini</h2>
        <div class="promo-slider" id="promoSlider">            
            <?php 
            $first = true;
            if ($promos && $promos->num_rows > 0):
                while($promo = $promos->fetch_assoc()):            ?>                
                <div class="promo-slide <?php echo $first ? 'active' : ''; ?>">
                    <img src="<?php echo htmlspecialchars(str_replace('../', '', $promo['image_path'])); ?>" 
                         alt="<?php echo htmlspecialchars($promo['title']); ?>"
                         data-title="<?php echo htmlspecialchars($promo['title']); ?>"
                         data-desc="<?php echo htmlspecialchars($promo['description']); ?>">
                </div>
            <?php
                    $first = false;
                endwhile;
            else:
            ?>
                <div class="promo-slide active">
                    <img src="Login/daftar/assets/promo_1.png" alt="Default Promo" 
                         data-title="Belum ada promo" 
                         data-desc="Nantikan promo menarik dari kami!">
                </div>
            <?php endif; ?>
            <div class="promo-nav">
                <button class="promo-btn" id="promoPrev">&#8592;</button>
                <button class="promo-btn" id="promoNext">&#8594;</button>
            </div>
        </div>

<div class="promo-video">
    
</div>

        <div class="promo-dots" id="promoDots"></div>
        <div class="promo-modal" id="promoModal">
            <div class="promo-modal-content">
                <button class="promo-modal-close" id="promoModalClose">&times;</button>
                <img id="promoModalImg" src="" alt="Promo Detail">
                <div class="promo-modal-title" id="promoModalTitle"></div>
                <div class="promo-modal-desc" id="promoModalDesc"></div>
            </div>
        </div>
    </section>

    <
    <section class="moto-section" id="moto">
        <h2 class="moto-title">Moto Maemyuk Resto</h2>
        <div class="moto-grid">
            <div class="moto-card">
                <img src="Login/daftar/assets/fresh.jpg" alt="Fresh Ingredients" class="moto-img">
                <h3>Fresh Ingredients</h3>
                <p>Semua resep yang digunakan merupakan resep asli dari Maemyuk Resto, dimasak dengan menggunakan bahan-bahan berkualitas, diproses dengan teknik khusus, dan dikontrol dengan standard quality assurance yang ketat.</p>
            </div>
            <div class="moto-card">
                <img src="Login/daftar/assets/tech.jpg" alt="High Technology" class="moto-img">
                <h3>High Technology</h3>
                <p>Kami menyediakan fasilitas self-service pada setiap mejanya dengan menggunakan iPad, sehingga kamu dapat dengan mudah memesan menu, request lagu, berfoto-foto, hingga memanggil pelayan kami hanya dengan sekali sentuhan.</p>
            </div>
            <div class="moto-card">
                <img src="Login/daftar/assets/halal.jpg" alt="Halal Certificate" class="moto-img">
                <h3>Halal Certificate</h3>
                <p>Maemyuk Resto sudah memiliki sertifikat halal dari MUI dan kami terus berkomitmen untuk menyajikan makanan yang halal.</p>
            </div>
            <div class="moto-card">
                <img src="Login/daftar/assets/delivery.jpg" alt="Maemyuk Resto Delivery" class="moto-img">
                <h3>Maemyuk Resto Delivery</h3>
                <p>Maemyuk hadir dengan 20 Outlet Online Delivery yang tersebar di Magelang, Jogjakarta, Semarang dan Solo. Memudahkan pesan makanan karena dekat dan cepat.</p>
            </div>
        </div>
    </section>
    <style>    .moto-section {
        background: linear-gradient(145deg, #ffffff, #f8fff9);
        margin: 60px auto;
        padding: 60px 40px;
        max-width: 1200px;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 170, 19, 0.08);
    }    .moto-title {
        text-align: center;
        color: #FDDE55;
        font-size: 2.5em;
        font-weight: 800;
        margin-bottom: 40px;
        letter-spacing: 1.2px;
        position: relative;
    }
    .moto-title:after {
        content: '';
        position: absolute;
        bottom: -12px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #FDDE55, #000000);
        border-radius: 2px;
    }
    .moto-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        padding: 0;
        max-width: 1000px;
        margin: 0 auto;
    }    .moto-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 8px 24px rgba(253, 222, 85, 0.06);
        padding: 35px 25px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(253, 222, 85, 0.08);
    }
    .moto-card:hover {
        box-shadow: 0 15px 35px rgba(253, 222, 85, 0.12);
        transform: translateY(-6px);
        border-color: rgba(253, 222, 85, 0.2);
    }
    .moto-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        margin-bottom: 25px;
        border-radius: 30%;
        background: #fff;
        box-shadow: 0 8px 20px rgba(0, 170, 19, 0.1);
        transform: rotate(-5deg);
        transition: transform 0.4s ease;
    }
    .moto-card:hover .moto-img {
        transform: rotate(0deg) scale(1.05);
    }
    @media (max-width: 700px) {
        .moto-img {
            max-width: 100px;
            height: 100px;
        }
    }    .moto-card h3 {
        color: #FDDE55;
        font-size: 1.4em;
        margin-bottom: 15px;
        font-weight: 700;
        position: relative;
    }
    .moto-card p {
        color: #555;
        font-size: 1.05em;
        line-height: 1.7;
        margin: 0;
    }
    @media (max-width: 992px) {
        .moto-grid {
            gap: 30px;
        }
        .moto-card {
            padding: 30px 20px;
        }
    }
    @media (max-width: 768px) {
        .moto-grid {
            grid-template-columns: 1fr;
            max-width: 500px;
            margin: 0 auto;
        }
        .moto-section {
            padding: 40px 20px;
            margin: 30px auto;
        }
        .moto-title {
            font-size: 2em;
        }
    }
    @media (max-width: 1200px) {
        .moto-section {
            max-width: 98vw;
            margin-left: auto;
            margin-right: auto;
        }
    }
    @media (max-width: 900px) {
        .moto-section {
            max-width: 100vw;
            border-radius: 10px;
            margin: 16px 2vw;
        }
    }
    @media (max-width: 700px) {
        .moto-section {
            max-width: 100vw;
            border-radius: 0;
            box-shadow: none;
            margin: 0;
            padding-left: 0;
            padding-right: 0;
        }
    }
    @media (max-width: 600px) {
        .moto-section {
            max-width: 100vw;
            border-radius: 0;
            box-shadow: none;
            margin: 0;
            padding-left: 0;
            padding-right: 0;
        }
    }
    @media (max-width: 400px) {
        .moto-section {
            padding-left: 0;
            padding-right: 0;
        }
    }
    </style>
    

    <div id="orderModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" id="closeOrderModal">&times;</span>
            <h2>Order Menu</h2>
            <div class="order-details">
                <p id="orderItemName">Item Name</p>
                <img class="order-image" id="orderItemImage" src="" alt="Order Image">
                <label for="orderQuantity">Quantity:</label>
                <div class="quantity-container">
                    <button type="button" class="quantity-btn" id="decreaseQty"><i class="fas fa-minus"></i></button>
                    <input type="text" id="orderQuantity" class="quantity-input" value="1" readonly>
                    <button type="button" class="quantity-btn" id="increaseQty"><i class="fas fa-plus"></i></button>
                </div>
            </div>
            <div class="order-total">
                <p>Total Price: <span id="orderTotalPrice">Rp 0</span></p>
            </div>
            <button id="confirmOrderBtn">Confirm Order</button>
        </div>
    </div>    <section class="catalog-section" id="menu">
        <h2>Catalog Menu</h2>
        <div class="catalog-grid">
            <?php            
            $sql = "SELECT * FROM menu_items WHERE active = 1 AND category_id != 4 ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="menu-card" data-menu-id="<?php echo $row['id']; ?>">
                        <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <div class="menu-info">
                            <div class="menu-title"><?php echo htmlspecialchars($row['name']); ?></div>
                            <div class="menu-desc"><?php echo htmlspecialchars($row['description']); ?></div>
                            <div class="menu-price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></div>
                            <button class="order-btn">Order</button>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
            </div>
        </div>
    </section>

    <section class="menu-drink" id="drink">
        <h2>Menu Minuman</h2>
        <div class="drink-grid">
            <?php            
            $sql = "SELECT * FROM menu_items WHERE category_id = 4 AND active = 1 ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="drink-card" data-menu-id="<?php echo $row['id']; ?>">
                        <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <div class="drink-info">
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <p><?php echo htmlspecialchars($row['description']); ?></p>
                            <span class="drink-price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></span>
                            <button class="order-btn">Order</button>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </section>   
    <section class="lokasi-section" id="lokasi">
        <h3 style="text-align: center; color: #FDDE55; font-size: 2em; margin-bottom: 30px; font-weight: bold;">Lokasi Kami</h3>
        <div class="lokasi-map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.911416023086!2d110.22155371474473!3d-7.450306894629392!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a85e87d740c9b:0x688883a50dc2f187!2sSMK%20Negeri%202%20Magelang!5e0!3m2!1sid!2sid!4v1684653844611!5m2!1sid!2sid" width="100%" height="500" style="border:0; border-radius:0; box-shadow:0 2px 12px rgba(0,170,19,0.10);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="lokasi-info">
            <div class="lokasi-details">
                <h3>Lokasi Kami</h3>
                <div class="address-block">
                    <h4>Alamat</h4>
                    <p>Jl. Ahmad Yani No.135A, Kramat Sel., Kec. Magelang Utara, Kota Magelang, Jawa Tengah 59155</p>
                </div>
                <div class="hours-block">
                    <h4>Jam Buka</h4>
                    <ul>
                        <li>Senin - Jumat: 09.00 - 22.00 WIB</li>
                        <li>Sabtu - Minggu: 10.00 - 23.00 WIB</li>
                    </ul
                </div>
                <a href="https://www.google.com/maps/place/SMK+Negeri+2+Magelang/@-7.4503068,110.2215537,17z/data=!3m1!4b1!4m6!3m5!1s0x2e7a85e87d740c9b:0x688883a50dc2f187!8m2!3d-7.4503121!4d110.2241286!16s%2Fg%2F1hm3gz3mr?entry=ttu&g_ep=EgoyMDI1MDUxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="direction-btn">
                    <i class="fas fa-location-arrow"></i> Lihat di Google Maps
                </a>
            </div>
        </div>
    </section>
    <style>    .lokasi-section {
        width: 100%;
        margin: 0;
        padding: 0;
        position: relative;
        background: #f8fff9;
    }

    .lokasi-map {
        width: 100%;
        height: 500px;
        border: none;
        margin: 0;
    }

    .lokasi-info {
        max-width: 1200px;
        margin: 60px auto;
        padding: 0 40px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: start;
    }    .lokasi-details h3 {
        color: #FDDE55;
        font-size: 2em;
        font-weight: 700;
        margin-bottom: 30px;
        position: relative;
    }

    .lokasi-details h3:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 3px;
        background: #FDDE55;
        border-radius: 2px;
    }

    .address-block {
        margin-bottom: 40px;
    }

    .address-block h4 {
        color: #333;
        font-size: 1.2em;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .address-block p {
        color: #555;
        font-size: 1.1em;
        line-height: 1.6;
        margin-bottom: 10px;
    }

    .hours-block {
        background: #ffffff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }    .hours-block h4 {
        color: #FDDE55;
        font-size: 1.2em;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .hours-block ul {
        list-style: none;
        padding: 0;
    }

    .hours-block li {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
        color: #555;
        font-size: 1.05em;
    }

    .hours-block li:last-child {
        border-bottom: none;
    }    .direction-btn {
        display: inline-block;
        margin-top: 30px;
        padding: 15px 35px;
        background: linear-gradient(90deg, #FDDE55 0%, #000000 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 1em;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.3s ease, transform 0.3s ease;
    }

    .direction-btn:hover {
        background: linear-gradient(90deg, #000000 0%, #FDDE55 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(253, 222, 85, 0.2);
    }

    @media (max-width: 600px) {
        .lokasi-section {
            padding: 12px 0;
        }
        .lokasi-details h3 {
            font-size: 1.6em;
        }
        .address-block p {
            font-size: 1em;
        }
        .hours-block {
            padding: 15px;
        }
    }
    </style>    

    <section class="modern-feedback" id="feedback">
        <div class="feedback-wrapper">
            <div class="feedback-left">
                <h2>Kritik & Saran</h2>
                <p>Kami menghargai setiap masukan dari Anda untuk meningkatkan kualitas layanan kami</p>
                <div class="feedback-icons">
                    <div class="icon-box">
                        <i class="fas fa-star"></i>
                        <span>Kualitas</span>
                    </div>
                    <div class="icon-box">
                        <i class="fas fa-heart"></i>
                        <span>Kepuasan</span>
                    </div>
                    <div class="icon-box">
                        <i class="fas fa-comment"></i>
                        <span>Masukan</span>
                    </div>
                </div>
            </div>
            <div class="feedback-right">
                <form class="modern-form" action="#feedback" method="post">
                    <div class="input-row">
                        <div class="form-group">
                            <input type="text" name="name" required>
                            <label>Nama Lengkap</label>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" required>
                            <label>Email</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <textarea name="message" required></textarea>
                        <label>Pesan Anda</label>
                    </div>
                    <button type="submit" class="submit-button">
                        <span>Kirim Masukan</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <style>
    .modern-feedback {
        background-color: #000000;
        padding: 80px 20px;
        position: relative;
        overflow: hidden;
    }

    .modern-feedback::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(253, 222, 85, 0.05), rgba(0, 0, 0, 0.9));
        z-index: 1;
    }

    .feedback-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        gap: 60px;
        position: relative;
        z-index: 2;
    }

    .feedback-left {
        flex: 1;
        padding-right: 40px;
    }

    .feedback-left h2 {
        font-size: 2.5em;
        color: #FDDE55;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .feedback-left p {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1.1em;
        line-height: 1.6;
        margin-bottom: 40px;
    }

    .feedback-icons {
        display: flex;
        gap: 30px;
        margin-top: 40px;
    }

    .icon-box {
        text-align: center;
    }

    .icon-box i {
        font-size: 2em;
        color: #FDDE55;
        margin-bottom: 10px;
        display: block;
    }

    .icon-box span {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9em;
    }

    .feedback-right {
        flex: 1;
    }

    .modern-form {
        background: rgba(255, 255, 255, 0.03);
        padding: 40px;
        border-radius: 15px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(253, 222, 85, 0.1);
    }

    .input-row {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        position: relative;
        margin-bottom: 25px;
        flex: 1;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        background: transparent;
        border: none;
        border-bottom: 2px solid rgba(253, 222, 85, 0.3);
        color: #fff;
        font-size: 1em;
        transition: all 0.3s ease;
    }

    .form-group textarea {
        height: 100px;
        resize: none;
    }

    .form-group label {
        position: absolute;
        left: 0;
        top: 15px;
        color: rgba(255, 255, 255, 0.6);
        font-size: 1em;
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-bottom-color: #FDDE55;
        outline: none;
    }

    .form-group input:focus + label,
    .form-group textarea:focus + label,
    .form-group input:valid + label,
    .form-group textarea:valid + label {
        top: -20px;
        font-size: 0.9em;
        color: #FDDE55;
    }

    .submit-button {
        width: 100%;
        padding: 15px;
        background: linear-gradient(45deg, #FDDE55, #d4af37);
        border: none;
        border-radius: 8px;
        color: #000;
        font-size: 1.1em;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .submit-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(253, 222, 85, 0.2);
    }

    @media (max-width: 968px) {
        .feedback-wrapper {
            flex-direction: column;
            gap: 40px;
        }

        .feedback-left {
            padding-right: 0;
            text-align: center;
        }

        .feedback-icons {
            justify-content: center;
        }

        .input-row {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .modern-feedback {
            padding: 40px 15px;
        }

        .modern-form {
            padding: 25px;
        }

        .feedback-left h2 {
            font-size: 2em;
        }
    }
    </style>

    <footer class="main-footer">
  <div class="footer-container">
    <div class="footer-logo-col">
      <img src="Login/daftar/assets/logonew.png" alt="Maemyuk Logo" class="footer-logo">
      <div class="footer-copyright">&copy; 2025 Maemyuk Resto<br>All rights reserved.</div>
    </div>
    <div class="footer-links-col">
      <div class="footer-section">
        <h4>About Us</h4>
        <p>Maemyuk Resto adalah restoran modern dengan konsep self-service, delivery cepat, dan bahan berkualitas. Kami berkomitmen menyajikan pengalaman makan terbaik untuk Anda.</p>
      </div>
      <div class="footer-section">
        <h4>Informations</h4>
        <ul>          <li><a href="#moto">Moto</a></li>
          <li><a href="#menu">Menu</a></li>
          <li><a href="#promo">Promo</a></li>
          <li><a href="#lokasi">Lokasi</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h4>Contact Us</h4>
        <div class="footer-socials">
          <a href="https://wa.me/6281234567890" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
          <a href="https://twitter.com/maemyuk" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="https://instagram.com/maemyuk" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="https://youtube.com/@maemyuk" target="_blank" title="YouTube"><i class="fab fa-youtube"></i></a>
          <a href="https://facebook.com/maemyuk" target="_blank" title="Facebook"><i class="fab fa-facebook"></i></a>
        </div>
      </div>
    </div>
  </div>
</footer>
<style>
.main-footer {
  background: rgba(0, 0, 0, 0.85);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  color: #fff;
  padding: 38px 0 18px 0;
  box-shadow: 0 -4px 24px rgba(0, 0, 0, 0.2);
  font-size: 1.08em;
  margin-top: 0;
}
.main-footer a {
  color: #FDDE55;
  transition: color 0.2s;
}
.main-footer a:hover {
  color: #fff;
}
.footer-container {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  flex-wrap: wrap;
  gap: 48px;
  justify-content: space-between;
  align-items: flex-start;
  padding: 0 32px;
}
.footer-logo-col {
  flex: 1 1 220px;
  min-width: 180px;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 18px;
}
.footer-logo {
  width: 80px;
  height: 80px;
  object-fit: contain;
  border-radius: 18px;
  box-shadow: 0 2px 8px rgba(0,170,19,0.09);
  background: #fff;
}
.footer-copyright {
  color: #FDDE55;
  font-size: 0.98em;
  margin-top: 8px;
  font-weight: 600;
}
.footer-links-col {
  flex: 3 1 400px;
  display: flex;
  flex-wrap: wrap;
  gap: 38px;
  justify-content: flex-start;
}
.footer-section {
  min-width: 180px;
  max-width: 260px;
  margin-bottom: 18px;
}
.footer-section h4 {
  color: #FDDE55;
  font-size: 1.13em;
  margin-bottom: 12px;
  font-weight: bold;
  letter-spacing: 0.5px;
}
.footer-section ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.footer-section ul li {
  margin-bottom: 8px;
}
.footer-section ul li a {
  color: #fff;
  text-decoration: none;
  transition: color 0.2s;
}
.footer-section ul li a:hover {
  color: #FDDE55;
  text-decoration: underline;
}
.footer-socials {
  display: flex;
  gap: 16px;
  margin-top: 6px;
}
.footer-socials a {
  color: #FDDE55;
  font-size: 1.5em;
  transition: color 0.2s, transform 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
}
.footer-socials a:hover {
  color: #fff;
  transform: scale(1.18);
}
@media (max-width: 900px) {
  .footer-container {
    flex-direction: column;
    gap: 28px;
    align-items: stretch;
    padding: 0 8vw;
  }
  .footer-links-col {
    flex-direction: column;
    gap: 18px;
  }
}
@media (max-width: 600px) {
  .main-footer {
    padding: 28px 0 14px 0;
    font-size: 0.98em;
  }
  .footer-container {
    padding: 0 2vw;
    gap: 18px;
  }
  .footer-logo {
    width: 54px;
    height: 54px;
  }
  .footer-section {
    min-width: 120px;
    max-width: 100vw;
  }
}
</style>


    <div class="success-animation" id="successAnimation">Order Confirmed!</div>

    <script>
        const navbar = document.querySelector('.navbar');
        let lastScroll = 0;
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        });
    </script>

    <script>
        const slides = document.querySelectorAll('.promo-slide');
        const dotsContainer = document.getElementById('promoDots');
        let currentSlide = 0;
        let promoInterval;

        function showSlide(idx) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                if (i === idx) slide.classList.add('active');
            });
            updateDots(idx);
            currentSlide = idx;
        }

        function nextSlide() {
            let idx = (currentSlide + 1) % slides.length;
            showSlide(idx);
        }

        function prevSlide() {
            let idx = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(idx);
        }

        function createDots() {
            dotsContainer.innerHTML = '';
            slides.forEach((_, i) => {
                const dot = document.createElement('div');
                dot.className = 'promo-dot' + (i === 0 ? ' active' : '');
                dot.addEventListener('click', () => showSlide(i));
                dotsContainer.appendChild(dot);
            });
        }

        function updateDots(idx) {
            const dots = document.querySelectorAll('.promo-dot');
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === idx);
            });
        }

        document.getElementById('promoNext').onclick = nextSlide;
        document.getElementById('promoPrev').onclick = prevSlide;

        function startPromoInterval() {
            promoInterval = setInterval(nextSlide, 2000);
        }
        function stopPromoInterval() {
            clearInterval(promoInterval);
        }

        document.getElementById('promoSlider').addEventListener('mouseenter', stopPromoInterval);
        document.getElementById('promoSlider').addEventListener('mouseleave', startPromoInterval);

        createDots();
        showSlide(0);
        startPromoInterval();

// Search Modal func
(function() {
    const openSearchModal = document.getElementById('openSearchModal');
    const closeSearchModal = document.getElementById('closeSearchModal');
    const searchModal = document.getElementById('searchModal');
    const searchModalContent = searchModal.querySelector('.search-modal-content');
    const searchInput = searchModal.querySelector('input[type="text"]');
    let isAnimating = false;

    function openModal() {
        if (isAnimating) return;
        isAnimating = true;
        searchModal.style.display = 'flex';
        // Force reflow
        searchModal.offsetHeight;
        searchModal.classList.add('active');
        
        setTimeout(() => {
            if (searchInput) {
                searchInput.focus();
            }
            isAnimating = false;
        }, 400); // Wait for animation to complete
        
        // Disable background scrolling
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        if (isAnimating) return;
        isAnimating = true;
        searchModal.classList.remove('active');
        
        // Wait for animation to complete before hiding
        setTimeout(() => {
            searchModal.style.display = 'none';
            if (searchInput) {
                searchInput.value = ''; // Clear input on close
            }
            isAnimating = false;
            // Re-enable background scrolling
            document.body.style.overflow = '';
        }, 300);
    }

    // Open modal
    openSearchModal.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        openModal();
    });

    // Close button handler
    closeSearchModal.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeModal();
    });

    // Close on click outside
    searchModal.addEventListener('click', function(e) {
        if (e.target === searchModal) {
            closeModal();
        }
    });

    // Close on Escape key
    window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && searchModal.classList.contains('active')) {
            closeModal();
        }
    });

    // Prevent closing when clicking inside
    searchModalContent.addEventListener('click', function(e) {
        e.stopPropagation();
    });

    // Handle form submission
    const searchForm = searchModal.querySelector('.search-modal-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            setTimeout(closeModal, 100);
        });
    }
})();

     // Sidebar logic
        const openSidebar = document.getElementById('openSidebar');
        const closeSidebar = document.getElementById('closeSidebar');
        const sidebar = document.getElementById('sidebar');

        openSidebar.addEventListener('click', () => {
            sidebar.style.visibility = 'visible';
            sidebar.style.opacity = '1';
            sidebar.style.left = '0';
        });

        closeSidebar.addEventListener('click', () => {
            sidebar.style.left = '-100%';
            setTimeout(() => {
                sidebar.style.visibility = 'hidden';
                sidebar.style.opacity = '0';
            }, 400);
        });

        
        const logoutButton = document.querySelector('.logout-btn');

        if (logoutButton) {
            logoutButton.addEventListener('click', function(event) {
                event.preventDefault(); 
                window.location.href = 'Login/daftar/daftar.php'; 
            });
        }

        // Order modal logic
        const orderButtons = document.querySelectorAll('.order-btn');
        const orderModal = document.getElementById('orderModal');
        const closeOrderModal = document.getElementById('closeOrderModal');
        const orderItemName = document.getElementById('orderItemName');
        const orderItemImage = document.getElementById('orderItemImage');
        const orderQuantity = document.getElementById('orderQuantity');
        const orderTotalPrice = document.getElementById('orderTotalPrice');
        const confirmOrderBtn = document.getElementById('confirmOrderBtn');
        const successAnimation = document.getElementById('successAnimation');

        let currentItemPrice = 0;
        let selectedMenuCard = null;

        orderButtons.forEach(button => {
            button.addEventListener('click', function() {
                selectedMenuCard = this.closest('.menu-card');
                if (!selectedMenuCard) {
                    alert('Error: Tidak dapat menemukan menu yang dipilih');
                    return;
                }
                
                const menuId = selectedMenuCard.getAttribute('data-menu-id');
                if (!menuId) {
                    alert('Error: ID menu tidak valid');
                    return;
                }
                
                let itemName = '';
                let itemImage = '';
                let itemPrice = 0;
                
                // Untuk menu
                itemName = selectedMenuCard.querySelector('.menu-title').textContent;
                itemImage = selectedMenuCard.querySelector('img').src;
                let priceText = selectedMenuCard.querySelector('.menu-price').textContent;
                itemPrice = parseInt(priceText.replace('Rp ', '').replace(/\./g, ''));
                
                currentItemPrice = itemPrice;
                orderItemName.textContent = itemName;
                orderItemImage.src = itemImage;
                orderQuantity.value = 1;
                updateTotal();
                orderModal.style.display = 'flex';
                orderModal.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        closeOrderModal.addEventListener('click', function() {
            orderModal.style.display = 'none';
            document.body.style.backdropFilter = 'none'; 
        });

        // Quantity plus/minus logic
        const decreaseQty = document.getElementById('decreaseQty');
        const increaseQty = document.getElementById('increaseQty');

        function updateTotal() {
            let qty = parseInt(orderQuantity.value) || 1;
            if (qty < 1) qty = 1;
            orderQuantity.value = qty;
            orderTotalPrice.textContent = `Rp ${qty * currentItemPrice}`;
        }

        increaseQty.addEventListener('click', function() {
            let qty = parseInt(orderQuantity.value) || 1;
            orderQuantity.value = qty + 1;
            updateTotal();
        });
        decreaseQty.addEventListener('click', function() {
            let qty = parseInt(orderQuantity.value) || 1;
            if (qty > 1) {
                orderQuantity.value = qty - 1;
                updateTotal();
            }
        });

        confirmOrderBtn.addEventListener('click', function() {
            if (parseInt(orderQuantity.value) < 1) {
                alert('Jumlah pesanan tidak valid!');
                return;
            }
            
            // Validate selected menu card and menu_id
            if (!selectedMenuCard) {
                alert('Error: Silakan pilih menu kembali');
                return;
            }

            const menuId = selectedMenuCard.getAttribute('data-menu-id');
            if (!menuId) {
                alert('Error: ID menu tidak valid');
                return;
            }

            // Tampilkan animasi konfirmasi pesanan
            orderModal.style.display = 'none';
            successAnimation.style.display = 'block';
            
            setTimeout(() => {
                successAnimation.style.display = 'none';
                
                const totalOrder = parseInt(orderQuantity.value) * currentItemPrice;
                const params = new URLSearchParams({
                    total: totalOrder,
                    menu_id: menuId,
                    quantity: orderQuantity.value,
                    price: currentItemPrice
                });
                
                window.location.href = 'Login/payment_methods.php?' + params.toString();
            }, 2000);
        });

        window.addEventListener('click', function(event) {
            if (event.target === orderModal) {
                orderModal.style.display = 'none';
            }
        });

    </script>
</body>
</html>
