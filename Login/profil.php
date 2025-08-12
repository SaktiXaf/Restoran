<?php
session_start();
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maemyuk";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: daftar/daftar.php');
    exit();
}
$user_id = $_SESSION['user_id'];
// Ambil data user dari database
$sql = "SELECT * FROM pengguna WHERE id = '$user_id' LIMIT 1";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    die('Data pengguna tidak ditemukan.');
}
// Handle username update and profile photo upload
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['new_username'])) {
        $new_username = trim($_POST['new_username']);
        if (!empty($new_username)) {
            // Check if username already exists
            $check_username = $conn->prepare("SELECT id FROM pengguna WHERE name = ? AND id != ?");
            $check_username->bind_param("si", $new_username, $user_id);
            $check_username->execute();
            $result_username = $check_username->get_result();
            
            if ($result_username->num_rows === 0) {
                $update_username = $conn->prepare("UPDATE pengguna SET name = ? WHERE id = ?");
                $update_username->bind_param("si", $new_username, $user_id);
                if ($update_username->execute()) {
                    $success = 'Username berhasil diperbarui!';
                    $user['name'] = $new_username;
                } else {
                    $error = 'Gagal memperbarui username.';
                }
                $update_username->close();
            } else {
                $error = 'Username sudah digunakan oleh pengguna lain.';
            }
            $check_username->close();
        }
    }

    // Handle alamat update
    if (isset($_POST['new_alamat'])) {
        $new_alamat = trim($_POST['new_alamat']);
        $update_alamat = $conn->prepare("UPDATE pengguna SET alamat = ? WHERE id = ?");
        $update_alamat->bind_param("si", $new_alamat, $user_id);
        if ($update_alamat->execute()) {
            $success = 'Alamat berhasil diperbarui!';
            $user['alamat'] = $new_alamat;
        } else {
            $error = 'Gagal memperbarui alamat.';
        }
        $update_alamat->close();
    }

    if (isset($_FILES['profile_pic'])) {
        $target_dir = __DIR__ . '/daftar/assets/uploads/';
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        $file_name = 'profile_' . $user_id . '_' . time() . '.' . $ext;
        $target_file = 'daftar/assets/uploads/' . $file_name; // Path untuk database
        $full_path = $target_dir . $file_name; // Path lengkap untuk upload
        $allowed = ['jpg','jpeg','png','gif'];        if (in_array($ext, $allowed) && $_FILES['profile_pic']['size'] < 2*1024*1024) {
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $full_path)) {
                // Hapus foto lama jika ada
                if (!empty($user['profile_pic']) && $user['profile_pic'] != 'daftar/assets/provile.png') {
                    $old_file = __DIR__ . '/' . $user['profile_pic'];
                    if (file_exists($old_file)) {
                        unlink($old_file);
                    }
                }
                
                $update = $conn->prepare("UPDATE pengguna SET profile_pic = ? WHERE id = ?");
                $update->bind_param("si", $target_file, $user_id);                if ($update->execute()) {
                    $success = 'Foto profil berhasil diubah!';
                    $user['profile_pic'] = $target_file;
                    // Tambahkan script untuk refresh halaman catalog-menu
                    echo '<script>
                        if (window.opener) {
                            window.opener.location.reload();
                        }
                    </script>';
                } else {
                    $error = 'Gagal update database.';
                }
                $update->close();
            } else {
                $error = 'Gagal upload file.';
            }
        } else {
            $error = 'Format file tidak didukung atau ukuran terlalu besar.';
        }
    }
}
$conn->close();
// Cek foto profil dengan path lengkap
$full_profile_pic = __DIR__ . '/' . $user['profile_pic'];
$profile_pic = (!empty($user['profile_pic']) && file_exists($full_profile_pic)) ? $user['profile_pic'] : 'daftar/assets/provile.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <style>        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: #000000;
            margin: 0;
            min-height: 100vh;
            overflow: hidden;
        }        .profile-container {
            background: rgba(0, 0, 0, 0.95);
            max-width: 290px;
            border-radius: 18px;
            border: 1px solid #FDDE55;
            box-shadow: 0 8px 28px rgba(253, 222, 85, 0.15), 0 1.5px 8px rgba(253, 222, 85, 0.1);
            padding: 20px 16px 18px 16px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            overflow: hidden;
            text-align: center;
            transition: all 0.3s ease;
            animation: popin 0.7s cubic-bezier(.68,-0.55,.27,1.55);
        }        .profile-container::before {
            content: '';
            position: absolute;
            top: -60px; left: -60px;
            width: 160px; height: 160px;
            background: radial-gradient(circle, #FDDE55 0%, #000000 80%, transparent 100%);
            opacity: 0.16;
            z-index: 0;
        }
        .profile-container::after {
            content: '';
            position: absolute;
            bottom: -40px; right: -40px;
            width: 100px; height: 100px;
            background: radial-gradient(circle, #FDDE55 0%, #000000 80%, transparent 100%);
            opacity: 0.10;
            z-index: 0;
        }        .profile-container:hover {
            box-shadow: 0 0 30px rgba(253, 222, 85, 0.2), 0 0 60px rgba(253, 222, 85, 0.1);
            transform: translate(-50%, calc(-50% - 5px));
        }@keyframes popin {
            0% { transform: scale(0.92) translateY(30px); opacity: 0; box-shadow: 0 0 0 rgba(253, 222, 85, 0); }
            80% { transform: scale(1.04) translateY(-6px); opacity: 1; box-shadow: 0 0 30px rgba(253, 222, 85, 0.2); }
            100% { transform: scale(1) translateY(0); opacity: 1; box-shadow: 0 0 20px rgba(253, 222, 85, 0.15); }
        }.profile-pic {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #FDDE55;
            margin-bottom: 14px;
            background: #000000;
            box-shadow: 0 1px 6px rgba(253, 222, 85, 0.3);
        }
        .profile-info {
            margin-bottom: 14px;
        }
        .profile-info label {
            display: block;
            font-size: 0.97em;
            color: #FDDE55;
            margin-bottom: 2px;
            font-weight: 600;
            letter-spacing: 0.1px;
        }        .profile-info .value {
            font-size: 1.05em;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 10px;
            word-break: break-all;
            background: rgba(253, 222, 85, 0.1);
            border-radius: 6px;
            padding: 5px 0 5px 0;
            border: 1px solid rgba(253, 222, 85, 0.2);
        }        .value-container {
            display: none;
            gap: 8px;
            margin-bottom: 10px;
        }
        .value-container.show {
            display: flex;
        }
        .username-display {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .username-display:hover {
            border-color: #FDDE55;
            box-shadow: 0 0 10px rgba(253, 222, 85, 0.2);
        }
        .username-display.hide {
            display: none;
        }
        .username-input {
            flex: 1;
            font-size: 1.05em;
            font-weight: 600;
            color: #ffffff;
            background: rgba(253, 222, 85, 0.1);
            border-radius: 6px;
            padding: 5px 10px;
            border: 1px solid rgba(253, 222, 85, 0.2);
            font-family: 'Montserrat', Arial, sans-serif;
            transition: all 0.3s ease;
        }
        .username-input:focus {
            outline: none;
            border-color: #FDDE55;
            box-shadow: 0 0 10px rgba(253, 222, 85, 0.2);
        }        .btn-save-username {
            padding: 5px 12px;
            background: #000000;
            color: #FDDE55;
            border: 1.2px solid #FDDE55;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Montserrat', Arial, sans-serif;
            opacity: 0;
            visibility: hidden;
            transform: translateX(-10px);
        }
        .btn-save-username.show {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
        }
        .btn-save-username:hover {
            background: #FDDE55;
            color: #000000;
        }
        .change-photo-form {
            margin-top: 10px;
            margin-bottom: 8px;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .change-photo-form input[type="file"] {
            display: none;
        }        .custom-file-label {
            display: inline-block;
            padding: 7px 16px;
            background: #000000;
            color: #FDDE55;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            border: 1.2px solid #FDDE55;
            margin-bottom: 0;
            transition: all 0.3s ease;
            font-size: 0.98em;
        }
        .custom-file-label:hover {
            background: #FDDE55;
            color: #000000;
            border: 1.2px solid #FDDE55;
        }        .btn-submit {
            padding: 8px 18px;
            background: linear-gradient(90deg, #FDDE55 0%, #000000 100%);
            color: #fff;
            border: none;
            border-radius: 7px;
            font-size: 1em;
            font-weight: 700;
            cursor: pointer;
            margin-top: 0;
            margin-bottom: 0;
            box-shadow: 0 1px 4px rgba(253, 222, 85, 0.2);
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            background: linear-gradient(90deg, #000000 0%, #FDDE55 100%);
            box-shadow: 0 2px 8px rgba(253, 222, 85, 0.3);
        }        .msg {
            margin: 10px 0 0 0;
            font-size: 0.97em;
            color: #FDDE55;
            font-weight: 600;
            text-shadow: 0 0 10px rgba(253, 222, 85, 0.3);
        }
        .msg.error {
            color: #ff4d4d;
        }        .btn-back {
            display: inline-block;
            margin-top: 14px;
            padding: 8px 18px;
            background: #000000;
            color: #FDDE55;
            border-radius: 7px;
            border: 1.2px solid #FDDE55;
            font-weight: 700;
            text-decoration: none;
            font-size: 1em;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            background: #FDDE55;
            color: #000000;
            border: 1.2px solid #FDDE55;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="Foto Profil" class="profile-pic">        
        <div class="profile-info">            
            <form method="post" class="username-form">
                <label>Username</label>
                <div class="value username-display"><?php echo htmlspecialchars($user['name']); ?></div>
                <div class="value-container edit-container">
                    <input type="text" name="new_username" class="username-input" value="<?php echo htmlspecialchars($user['name']); ?>" placeholder="Masukkan username baru">
                    <button type="submit" class="btn-save-username">Simpan</button>
                </div>
            </form>
            <label>Email</label>
            <div class="value"><?php echo htmlspecialchars($user['email']); ?></div>
            <form method="post" class="alamat-form">
                <label>Alamat</label>
                <div class="value alamat-display"><?php echo htmlspecialchars($user['alamat'] ?? '(Belum diatur)'); ?></div>
                <div class="value-container edit-container-alamat">
                    <input type="text" name="new_alamat" class="username-input" value="<?php echo htmlspecialchars($user['alamat'] ?? ''); ?>" placeholder="Masukkan alamat">
                    <button type="submit" class="btn-save-username">Simpan</button>
                </div>
            </form>
        </div>
        <form class="change-photo-form" method="post" enctype="multipart/form-data">
            <label for="profile_pic" class="custom-file-label">Ganti Foto Profil</label>
            <input type="file" id="profile_pic" name="profile_pic" accept="image/*">
            <button type="submit" class="btn-submit">Simpan Foto</button>
        </form>
        <?php if ($success) echo '<div class="msg">'.$success.'</div>'; ?>
        <?php if ($error) echo '<div class="msg error">'.$error.'</div>'; ?>
        <a href="../catalog-menu.php" class="btn-back">&larr; Kembali ke Menu</a>
    </div>    <script>
        document.querySelector('.custom-file-label').addEventListener('click', function() {
            document.getElementById('profile_pic').click();
        });
        document.getElementById('profile_pic').addEventListener('change', function() {
            if(this.files.length > 0) {
                this.form.submit();
            }
        });        // Mengatur interaksi form username
        const usernameInput = document.querySelector('.username-input');
        const saveButton = document.querySelector('.btn-save-username');
        const usernameDisplay = document.querySelector('.username-display');
        const editContainer = document.querySelector('.edit-container');
        let originalUsername = usernameInput.value;

        // Tampilkan form edit saat username diklik
        usernameDisplay.addEventListener('click', function() {
            usernameDisplay.classList.add('hide');
            editContainer.classList.add('show');
            usernameInput.focus();
        });

        // Sembunyikan form edit jika pengguna klik di luar
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.username-form')) {
                if (usernameInput.value === originalUsername) {
                    usernameDisplay.classList.remove('hide');
                    editContainer.classList.remove('show');
                }
            }
        });

        // Tampilkan tombol simpan saat ada perubahan
        usernameInput.addEventListener('input', function() {
            if (this.value !== originalUsername) {
                saveButton.classList.add('show');
            } else {
                saveButton.classList.remove('show');
            }
        });

        // Update tampilan setelah simpan
        document.querySelector('.username-form').addEventListener('submit', function(e) {
            e.preventDefault();
            if (usernameInput.value !== originalUsername) {
                this.submit();
            }
            originalUsername = usernameInput.value;
            saveButton.classList.remove('show');
            usernameDisplay.textContent = usernameInput.value;
            usernameDisplay.classList.remove('hide');
            editContainer.classList.remove('show');
        });

        // Alamat form functionality
        const alamatInput = document.querySelector('input[name="new_alamat"]');
        const alamatDisplay = document.querySelector('.alamat-display');
        const editContainerAlamat = document.querySelector('.edit-container-alamat');
        let originalAlamat = alamatInput.value;

        // Show edit form when alamat is clicked
        alamatDisplay.addEventListener('click', function() {
            alamatDisplay.classList.add('hide');
            editContainerAlamat.classList.add('show');
            alamatInput.focus();
        });

        // Hide edit form when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.alamat-form')) {
                if (alamatInput.value === originalAlamat) {
                    alamatDisplay.classList.remove('hide');
                    editContainerAlamat.classList.remove('show');
                }
            }
        });

        // Update display after save
        document.querySelector('.alamat-form').addEventListener('submit', function(e) {
            e.preventDefault();
            if (alamatInput.value !== originalAlamat) {
                this.submit();
            }
            originalAlamat = alamatInput.value;
            alamatDisplay.textContent = alamatInput.value || '(Belum diatur)';
            alamatDisplay.classList.remove('hide');
            editContainerAlamat.classList.remove('show');
        });
    </script>
</body>
</html>
