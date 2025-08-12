<!-- filepath: c:\xampp\htdocs\makanyuk\Login\daftar\forgot_password.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Forgot Password</title>
  <link rel="stylesheet" href="style.css" />
</head>
<style>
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

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

h2, p {
    font-family: 'Poppins', sans-serif;
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', sans-serif;
}

body {
  font-family: 'Plus Jakarta Sans', sans-serif;
  background: linear-gradient(135deg, var(--background-start) 0%, var(--background-end) 100%);
  margin: 0;
  padding: 20px;
  min-height: 100vh;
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
}

.card {
  background: rgba(255, 255, 255, 0.95);
  border-radius: 20px;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
  display: flex;
  overflow: hidden;
  max-width: 900px;
  width: 90%;
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border: 1px solid rgba(253, 222, 85, 0.1);
  transform: translateY(0);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  z-index: 1;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 30px 60px rgba(0, 170, 19, 0.2);
}

.illustration {
  flex: 1;
  background: linear-gradient(145deg, #000000, #1a1a1a);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px;
  position: relative;
  overflow: hidden;
}

.illustration::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: radial-gradient(circle at center, rgba(253, 222, 85, 0.1) 0%, rgba(253, 222, 85, 0) 70%);
  pointer-events: none;
}

.illustration img {
  max-width: 100%;
  height: 350px;
}

.form-section {
  flex: 1;
  padding: 40px 30px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  animation: fadeIn 0.6s ease-out;
}

.form-section h2,
.form-section p {
  animation: slideIn 0.6s ease-out;
}

.form-section form {
  animation: fadeIn 0.8s ease-out;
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
  color: #666;
  margin-bottom: 24px;
  font-size: 15px;
  line-height: 1.6;
  max-width: 90%;
}

.form-section input {
  padding: 14px 16px;
  border: 2px solid #e0e0e0;
  border-radius: 12px;
  margin-bottom: 20px;
  font-size: 15px;
  outline: none;
  width: 100%;
  transition: all 0.3s ease;
  background: rgba(255, 255, 255, 0.9);
}

.form-section input:focus {
  border-color: var(--primary-color);
  box-shadow: 0 0 0 4px var(--shadow-color);
  background: #ffffff;
}

.form-section button {
  background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
  border: none;
  padding: 14px;
  border-radius: 12px;
  color: white;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  width: 100%;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.form-section button:hover {
  background: linear-gradient(145deg, #1a1a1a, #000000);
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(253, 222, 85, 0.3);
}

.form-section button:active {
  transform: translateY(0);
  box-shadow: 0 2px 5px rgba(253, 222, 85, 0.2);
}

.form-section button::after {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(253, 222, 85, 0.2), transparent);
  transition: 0.5s;
}

.form-section button:hover::after {
  left: 100%;
}

.form-section .alt {
  margin-top: 10px;
  font-size: 13px;
  color: #20c997;
  text-decoration: none;
  display: inline-block;
}

.container {
  max-width: 800px;
  width: 500vh;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.10);
  padding: 32px 32px 24px 32px;
  margin: 24px 8px;
}
h2 {
  color: #00AA13;
  text-align: center;
  margin-bottom: 18px;
  font-size: 1.7em;
}
form {
  display: flex;
  flex-direction: column;
  gap: 14px;
}
input[type="email"], input[type="password"] {
  width: 100%;
  padding: 12px;
  border-radius: 6px;
  border: 1.5px solid #e2e8f0;
  font-size: 1em;
  margin-bottom: 6px;
  box-sizing: border-box;
  transition: border 0.2s;
}
input:focus {
  border: 1.5px solid #00AA13;
  outline: none;
}
button[type="submit"] {
  width: 100%;
  padding: 12px;
  background: linear-gradient(90deg, #f0a0ec 0%, #38b2ac 100%);
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 1.08em;
  font-weight: 700;
  cursor: pointer;
  margin-top: 8px;
  transition: background 0.2s;
}
button[type="submit"]:hover {
  background: linear-gradient(90deg, #38b2ac 0%, #dda6eb 100%);
}
a {
  color: #00AA13;
  text-align: center;
  text-decoration: none;
  font-size: 0.98em;
  margin-top: 8px;
  transition: color 0.2s;
}
a:hover {
  color: #007b0c;
  text-decoration: underline;
}
.error-message {
  background: #ffeaea;
  color: #d32f2f;
  padding: 10px 0;
  border-radius: 6px;
  margin-bottom: 10px;
  text-align: center;
  font-size: 0.98em;
}
@media (max-width: 900px) {
  .card {
    flex-direction: column;
    align-items: center;
    padding: 0;
    width: 95%;
    max-width: 500px;
  }
  .illustration {
    width: 100%;
    padding: 30px 0;
    justify-content: center;
    min-height: 200px;
  }
  .illustration img {
    height: 200px;
    max-width: 85%;
    margin: 0 auto;
    display: block;
    object-fit: contain;
    filter: drop-shadow(0 10px 20px rgba(0,0,0,0.1));
  }
  .form-section {
    padding: 32px 24px;
    width: 100%;
    background: rgba(255, 255, 255, 0.98);
  }
}
@media (max-width: 600px) {
  .container {
    max-width: 100vw;
    border-radius: 0;
    box-shadow: none;
    padding: 8px 0 8px 0;
    margin: 0;
  }
  .card {
    border-radius: 0;
    box-shadow: none;
    padding: 0;
  }
  .form-section {
    padding: 16px 4vw 12px 4vw;
  }
  h2 {
    font-size: 1.1em;
  }
  input, button[type="submit"] {
    font-size: 0.98em;
    padding: 10px;
  }
}
@media (max-width: 400px) {
  .container {
    padding: 4px 0 4px 0;
  }
  .form-section {
    padding: 8px 2vw 8px 2vw;
  }
  h2 {
    font-size: 0.98em;
  }
  .illustration img {
    height: 100px;
  }
  input, button[type="submit"] {
    font-size: 12px;
    padding: 7px;
  }
}
@media (max-width: 350px) {
  .container {
    padding: 2px 0 2px 0;
  }
  .form-section {
    padding: 4px 1vw 4px 1vw;
  }
  h2 {
    font-size: 0.85em;
  }
  .illustration img {
    height: 60px;
  }
  input, button[type="submit"] {
    font-size: 11px;
    padding: 5px;
  }
}
@media (max-width: 600px) {
  .container {
    max-width: 100vw;
    border-radius: 0;
    box-shadow: none;
    padding: 18px 2vw 14px 2vw;
    margin: 0;
  }
  h2 {
    font-size: 1.3em;
  }
  input, button[type="submit"] {
    font-size: 0.98em;
    padding: 10px;
  }
}
@media (max-width: 400px) {
  .container {
    padding: 8px 1vw 8px 1vw;
  }
  h2 {
    font-size: 1.1em;
  }
}

</style>

<body>
<div class="container">
    <div class="card">
      <div class="illustration">
        <img src="assets/yt.jpg" alt="Illustration">
      </div>
      <div class="form-section">
        <h2>Forgot <span>Password?</span></h2>
        <p>Enter the email address associated with your account.</p>
        <form action="verify_email.php" method="POST">
            <input type="email" name="email" placeholder="Enter Email Address" required>
            <button type="submit">Verify Email</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
