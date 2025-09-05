<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CookEase - Login</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #fff;
    }
    .center-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 20px;
    }
    .logo {
      width: 180px;
      margin-bottom: 20px;
    }
    .form-box {
      width: 100%;
      max-width: 400px;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border: 1px solid #ccc;
      background-color: #fff;
    }
    .form-box h2 {
      color: #ff8c00;
      margin-bottom: 20px;
      text-align: center;
    }
    input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }
    button {
      width: 100%;
      background-color: #ff8c00;
      color: #fff;
      border: none;
      padding: 12px;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background-color: #e67700;
    }
    .error-message {
      color: red;
      font-size: 15px;
      text-align: center;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="center-box">
    <img src="logo.jpg" alt="CookEase Logo" class="logo" />
    <div class="form-box">
      <h2>Login to CookEase</h2>

      <!-- Error message block -->
      <?php if (isset($_GET['error'])): ?>
        <p class="error-message">
          <?php 
            if ($_GET['error'] === 'invalid_password') {
              echo "Incorrect password. Please try again.";
            } elseif ($_GET['error'] === 'no_account') {
              echo "No such account found. Please sign up first.";
            }
          ?>
        </p>
      <?php endif; ?>

      <form action="php/login.php" method="POST">
        <input type="email" name="email" placeholder="Enter your email" required />
        <input type="password" name="password" placeholder="Enter your password" required />
        <button type="submit">Login</button>
      </form>

      <p style="text-align:center; margin-top: 15px;">
        Don’t have an account? <a href="signup.php" style="color: #ff8c00;">Sign up here</a>
      </p>
    </div>
  </div>
</body>
</html>