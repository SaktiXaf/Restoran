<?php
session_start();
if (!isset($_SESSION['email'])) {
    // Jika email belum diverifikasi, arahkan kembali ke halaman forgot_password.php
    header("Location: forgot_password.php");
    exit();
}

// Cek apakah ada pesan error
$error_message = "";
if (isset($_SESSION['reset_error'])) {
    $error_message = $_SESSION['reset_error'];
    unset($_SESSION['reset_error']); // Hapus pesan error setelah ditampilkan
}

$email = $_SESSION['email']; // Ambil email dari session
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Reset Password</title>  <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

    :root {
      --primary-color: #FDDE55;
      --primary-light: #FFE584;
      --primary-dark: #DAA520;
      --surface-color: #ffffff;
      --text-primary: #000000;
      --text-secondary: #1a1a1a;
      --background-start: #000000;
      --background-end: #1a1a1a;
      --shadow-color: rgba(253, 222, 85, 0.15);
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .error-message {
        background: #fee2e2;
        color: #dc2626;
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 20px;
        text-align: center;
        font-size: 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        animation: fadeIn 0.3s ease-out;
        border: 1px solid rgba(220, 38, 38, 0.1);
        width: 100%;
    }    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: linear-gradient(135deg, var(--background-start) 0%, var(--background-end) 100%);
        margin: 0;
        padding: 20px;
        min-height: 100vh;
        height: auto;
        display: flex;
        justify-content: center;
        align-items: center;
        color: var(--text-primary);
        position: relative;
    }

    body::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at center, transparent, rgba(0,0,0,0.8));
        z-index: 0;
    }.container {
        max-width: 500px;
        width: 90%;
        margin: 24px 12px;
    }    .card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(253, 222, 85, 0.1);
        transform: translateY(0);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 48px;
        max-width: 400px;
        margin: 0 auto;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 60px var(--shadow-color);
    }

    .card {
        padding: 20px;
    }    .form-section {
        animation: fadeIn 0.6s ease-out;
        width: 100%;
        max-width: 320px;
        margin: 0 auto;
    }

    .form-section h2 {
        font-size: 32px;
        margin-bottom: 12px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.5px;
        font-weight: 700;
    }

    .form-section h2 span {
        color: var(--text-primary);
        font-weight: 700;
        background: linear-gradient(135deg, var(--text-primary) 0%, var(--text-secondary) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .form-section p {
        font-size: 15px;
        color: var(--text-secondary);
        margin-bottom: 24px;
        line-height: 1.6;
    }

    .form-section p strong {
        color: var(--primary-color);
        font-weight: 600;
    }    .form-section form {
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
    }

    .form-section form input {
        width: 100%;
        padding: 16px 20px;
        margin-bottom: 8px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 15px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        outline: none;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
    }

    .form-section form input:focus {
        border-color: #FDDE55;
        box-shadow: 0 0 15px rgba(253, 222, 85, 0.2);
        transform: translateY(-2px);
        background: #ffffff;
    }

    .form-section form button {
        width: 100%;
        padding: 14px;
        background: linear-gradient(145deg, #000000, #1a1a1a);
        color: #FDDE55;
        border: none;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 600;
        font-family: 'Plus Jakarta Sans', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        overflow: hidden;
        margin-top: 10px;
    }

    .form-section form button:hover {
        background: linear-gradient(145deg, #1a1a1a, #000000);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(253, 222, 85, 0.3);
    }

    .form-section form button:active {
        transform: translateY(0);
        box-shadow: 0 2px 5px rgba(253, 222, 85, 0.2);
    }

    .form-section form button::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(253, 222, 85, 0.2), transparent);
        transition: 0.5s;
    }

    .form-section form button:hover::after {
        left: 100%;
    }@media (max-width: 900px) {
      .container {
        max-width: 95%;
        margin: 16px auto;
      }
      .card {
        padding: 30px 20px;
      }
    }    @media (max-width: 600px) {
      body {
        padding: 16px;
      }
      .container {
        width: 100%;
        margin: 0;
      }
      .card {
        border-radius: 20px;
        padding: 32px 24px;
      }
      .form-section {
        max-width: 100%;
      }
      .form-section h2 {
        font-size: 28px;
      }
      .form-section form input {
        padding: 14px 18px;
      }
    }

    @media (max-width: 400px) {
      .container {
        padding: 0 1vw;
      }
    }

    @media (max-width: 350px) {
      .container {
        padding: 0 1px;
      }
      .form-section h2 {
        font-size: 15px;
      }
      .form-section p {
        font-size: 11px;
      }
      .form-section form input, .form-section form button {
        font-size: 13px;
        padding: 7px;
      }
    }
  </style>
</head>
<body>  <div class="container">
    <div class="card">
      <div class="form-section">
        <?php if (!empty($error_message)): ?>
          <div class="error-message">
            <?php echo htmlspecialchars($error_message); ?>
          </div>
        <?php endif; ?>
        <h2>Reset <span>Password</span></h2>
        <p>Enter your current password and new password for <strong><?php echo htmlspecialchars($email); ?></strong>.</p>
        <form action="process_reset_password.php" method="POST">
            <input type="password" name="current_password" placeholder="Enter Current Password" required>
            <input type="password" name="new_password" placeholder="Enter New Password (8 characters)" maxlength="8" minlength="8" required>
            <p style="font-size: 13px; color: var(--text-secondary); margin-top: -8px; margin-bottom: 16px;">Password harus tepat 8 karakter</p>
            <button type="submit">Reset Password</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>