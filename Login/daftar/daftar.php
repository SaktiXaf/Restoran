<?php
session_start();
$error_message = "";
if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']); // Hapus pesan error setelah ditampilkan
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Account</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
  <style>  /* Modern Elegant Style */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: 'Poppins', sans-serif;
}

:root {
  --gold: #FDDE55;
  --gold-hover: #E5C640;
  --black: #000000;
  --white: #ffffff;
}

body {
  background: #1a1a1a; /* Warna hitam yang lebih cerah */
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  position: relative;
  overflow-x: hidden;
}

body::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: radial-gradient(circle at center, rgba(253, 222, 85, 0.05) 0%, rgba(26, 26, 26, 0.95) 70%);
  z-index: -1;
}

.container {
  background: rgba(255, 255, 255, 0.02);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  width: 900px;
  min-height: 550px;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
  display: flex;
  position: relative;
  overflow: hidden;
}

.form-container {
 padding : 60x 50px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  width: 50%;
  border-right: 1px solid rgba(253, 222, 85, 0.1);
  position: relative; 
}

.sign-in-container {
}

.sign-up-container {
  background: rgba(255, 255, 255, 0.03);
}

.container h2 {
  color: var(--gold);
  font-size: 2em;
  font-weight: 600;
  margin-bottom: 20px;
  letter-spacing: 1px;
}

.container img {
  width: 140px;
  height: auto;
  margin-bottom: 30px;
  filter: drop-shadow(0 0 10px rgba(253, 222, 85, 0.3));
}

form {
  width: 100%;
  max-width: 320px;
}

form input {
  width: 100%;
  padding: 15px;
  margin: 8px 0;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(253, 222, 85, 0.1);
  border-radius: 8px;
  color: var(--white);
  font-size: 0.95em;
  transition: all 0.3s ease;
}

form input:focus {
  outline: none;
  border-color: var(--gold);
  box-shadow: 0 0 15px rgba(253, 222, 85, 0.1);
}

form input::placeholder {
  color: rgba(255, 255, 255, 0.6);
}

form .btn {
  background: var(--gold);
  color: var(--black);
  padding: 15px;
  border: none;
  border-radius: 8px;
  font-size: 1em;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  margin: 25px auto 0 auto;
  letter-spacing: 0.5px;
  width: 80%;
  display: block;
  position: relative;
  overflow: hidden;
}

form .btn:hover {
  background: var(--gold-hover);
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgb(247, 216, 81);
}

form .btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    90deg,
    transparent,
    rgba(255, 255, 255, 0.2),
    transparent
  );
  transition: 0.5s;
}

form .btn:hover::before {
  left: 100%;
}

.auth-links {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
  margin-top: 20px;
}

a {
  color: var(--gold);
  text-decoration: none;
  font-size: 0.9em;
  font-weight: 500;
  transition: all 0.3s ease;
  opacity: 0.9;
}

a:hover {
  opacity: 1;
  transform: translateY(-1px);
}

.error-message {
  background: rgba(253, 15, 2, 0.15);
  border: 1px solid rgba(255, 59, 48, 0.3);
  color: #ff6b6b;
  padding: 15px 25px;
  border-radius: 12px;
  font-size: 0.95em;
  margin: 0 auto 25px auto;
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  animation: fadeIn 0.4s ease-out;
  max-width: 320px;
  width: 90%;
  text-align: center;
  box-shadow: 0 4px 15px rgba(255, 59, 48, 0.1);
  font-weight: 500;
  letter-spacing: 0.3px;
  position: relative;
  left: 50%;
  transform: translateX(-50%);
}

.success-message {
  background: rgba(253, 222, 85, 0.15);
  border: 1px solid rgba(253, 222, 85, 0.3);
  color: var(--gold);
  padding: 15px 25px;
  border-radius: 12px;
  font-size: 0.95em;
  margin: 0 auto 25px auto;
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  animation: fadeIn 0.4s ease-out;
  max-width: 320px;
  width: 90%;
  text-align: center;
  box-shadow: 0 4px 15px rgba(253, 222, 85, 0.15);
  font-weight: 500;
  letter-spacing: 0.3px;
  position: relative;
  left: 50%;
  transform: translateX(-50%);
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 1200px) {
  .container {
    width: 90%;
    margin: 20px;
  }
}

@media (max-width: 900px) {
  .container {
    width: 95%;
    flex-direction: column;
    min-height: auto;
  }
  
  .form-container {
    padding: 40px 30px;
  }
  
  .sign-in-container {
    border-right: none;
    border-bottom: 1px solid rgba(253, 222, 85, 0.1);
  }
}

@media (max-width: 600px) {
  body {
    padding: 15px;
  }
  
  .container {
    width: 100%;
    margin: 0;
    border-radius: 15px;
  }
  
  .form-container {
    padding: 30px 20px;
  }
  
  .container h2 {
    font-size: 1.8em;
  }
  
  form input {
    padding: 12px;
    font-size: 0.9em;
  }
  
  form .btn {
    padding: 12px;
    font-size: 0.95em;
  }
  
  .container img {
    width: 100px;
    margin-bottom: 20px;
  }
}

@media (max-width: 400px) {
  body {
    padding: 10px;
  }
  
  .container {
    border-radius: 12px;
  }
  
  .form-container {
    padding: 25px 15px;
  }
  
  .container h2 {
    font-size: 1.6em;
  }
  
  form input, form .btn {
    padding: 10px;
    font-size: 0.85em;
  }
  
  .container img {
    width: 80px;
  }
  
  .error-message,
  .success-message {
    padding: 10px 15px;
    font-size: 0.8em;
  }
}
</style>
<body>
<div class="container">
    <div class="form-container sign-in-container">
    <img src="assets/logonew.png" alt="Logo" />      <?php if (!empty($_SESSION['success_message'])): ?>
        <div class="success-message">
          <?php 
          echo htmlspecialchars($_SESSION['success_message']); 
          unset($_SESSION['success_message']); // Hapus pesan setelah ditampilkan
          ?>
        </div>
      <?php endif; ?>
      <?php if (isset($_GET['reset']) && $_GET['reset'] === 'success'): ?>
        <div class="success-message">
          Password has been reset successfully! Please login with your new password.
        </div>
      <?php endif; ?>
    </div>
    <div class="form-container sign-up-container">
      <h2>Login Account</h2>
      <div class="social-icons">
        <?php if (!empty($error_message)): ?>
          <div class="error-message">
            <?php echo htmlspecialchars($error_message); ?>
          </div>
        <?php endif; ?>
      </div>      <span class="poppins-font" style="color: var(--white); opacity: 0.9; margin-bottom: 15px;">Use your email for registration:</span>
      <form action="process_login.php" method="POST">
        <input type="email" name="email" placeholder="email" />
        <input type="password" name="password" placeholder="Password" />
        <button class="btn" type="submit">LOGIN</button>
        <div class="auth-links">
          <a href="register.php">Register</a>
          <a href="forgot_password.php">Forgot Password?</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>

