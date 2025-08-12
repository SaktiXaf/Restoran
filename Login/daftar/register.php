<!-- filepath: c:\xampp\htdocs\makanyuk\Login\daftar\register.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

   <style>
   * {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: "Segoe UI", sans-serif;
}

body {
  background: linear-gradient(135deg, #000000, #1a1a1a);
  background-size: cover;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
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
}

.container {
  background: rgba(255, 255, 255, 0.95);
  display: flex;
  width: 900px;
  height: 650px;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
  border-radius: 20px;
  overflow: hidden;
  position: relative;
  z-index: 1;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(253, 222, 85, 0.1);
}

.form-container {
  flex: 1;
  padding: 30px 40px;
  position: relative;
}

.sign-in-container {
  background: linear-gradient(145deg, #000000, #1a1a1a);
  color: white;
  text-align: center;
  display: flex;
  flex-direction: column;
  justify-content: center;
  position: relative;
  overflow: hidden;
}

.sign-in-container .btn {
  background: white;
  color: #16a085;
  border: 2px solid white;
  margin-top: 20px;
  padding: 10px 20px;
  border-radius: 25px;
  cursor: pointer;
  font-weight: bold;
}

.sign-up-container {
  background: rgba(255, 255, 255, 0.95);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  position: relative;
}

.sign-up-container h2 {
  color: #000000;
  margin-bottom: 15px;
  font-size: 28px;
  font-weight: 600;
  letter-spacing: 1px;
  position: relative;
  margin-top: -10px;
}

.sign-up-container h2::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 50%;
  transform: translateX(-50%);
  width: 40px;
  height: 3px;
  background: linear-gradient(to right, #FDDE55, #DAA520);
  border-radius: 2px;
}

.social-icons {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin: 20px 0;
}

.social-icons a {
  border: 1px solid rgba(0, 0, 0, 0.1);
  border-radius: 50%;
  padding: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  color: #000000;
  transition: all 0.3s ease;
  background: rgba(255, 255, 255, 0.9);
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.social-icons a:hover {
  background-color: #16a085;
  color: white;
}

form {
  display: flex;
  flex-direction: column;
  width: 100%;
  max-width: 300px;
  margin-top: 5px;
}

form input {
    width: 300px;
    padding: 14px 20px;
    margin: 12px 0;
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

form input:focus {
    outline: none;
    border-color: #FDDE55;
    box-shadow: 0 0 15px rgba(253, 222, 85, 0.2);
    transform: translateY(-2px);
}

.modern-btn {
    width: 100%;
    padding: 14px;
    background: linear-gradient(145deg, #000000, #1a1a1a);
    color: #FDDE55;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    margin-top: 10px;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.modern-btn:hover {
    background: linear-gradient(145deg, #1a1a1a, #000000);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    transform: translateY(-2px);
}

.modern-btn:focus {
    outline: none;
    box-shadow: 0 0 15px rgba(253, 222, 85, 0.3);
}

.modern-btn::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(253, 222, 85, 0.2),
        transparent
    );
    transition: 0.5s;
}

.modern-btn:hover::after {
    left: 100%;
}

a {
    display: inline-block;
    margin-top: 25px;
    color: #000000;
    text-decoration: none;
    font-size: 15px;
    text-align: center;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
    padding: 5px 10px;
    border-radius: 8px;
}

a:hover {
    color: #FDDE55;
    background: rgba(0, 0, 0, 0.05);
    transform: translateY(-1px);
}

a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 1px;
    background: #FDDE55;
    transition: width 0.3s ease;
}

a:hover::after {
    width: 100%;
}

.container img {
    display: block;
    margin: 0 auto;
    width: 250px;
    height: 250px;
    object-fit: contain;
    filter: drop-shadow(0 5px 15px rgba(253, 222, 85, 0.2));
    transition: transform 0.3s ease;
}

.container img:hover {
    transform: scale(1.05);
}

.social-icons a:hover {
    background: #000000;
    color: #FDDE55;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}
</style>
</head>
<body>
<div class="container">
    <div class="form-container sign-in-container">
      <img src="assets/logonew.png" alt="Logo" />

      
    </div>
    <div class="form-container sign-up-container">
            <h2>Create Account</h2>
      <div class="social-icons">
        <?php if (!empty($error_message)): ?>
          <div class="error-message">
            <?php echo htmlspecialchars($error_message); ?>
          </div>
          
        <?php endif; ?>
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-google"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
      </div>    
      <div class="register-container">        
        <form action="process_register.php" method="POST">
            <input type="text" name="name" placeholder="Nama Lengkap" required>
            <input type="text" name="alamat" placeholder="Alamat" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" class="modern-btn">Register</button>
            <div class="login-link">
                <a href="daftar.php">Already have an account? Login</a>
            </div>
        </form>
    </div>
    </div>
</div>
</body>
</html>