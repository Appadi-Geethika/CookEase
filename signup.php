<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CookEase - Sign Up</title>
  <link rel="stylesheet" href="styles.css">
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
      text-align: center;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="center-box">
    <img src="logo.jpg" alt="CookEase Logo" class="logo">
    <div class="form-box">
      <h2>Create a CookEase Account</h2>

      <!-- PHP Error Message -->
      <?php if (isset($_GET['error'], $_GET['submitted']) && $_GET['error'] === 'email_exists' && $_GET['submitted'] == '1'): ?>
        <p class="error-message">This email is already registered. Please login or use another email.</p>
      <?php endif; ?>

      <!-- Form -->
      <form action="php/signup.php" method="POST" onsubmit="return validateForm()">
        <input type="text" name="name" id="name" placeholder="Choose a username" required />
        <input type="email" name="email" id="email" placeholder="Enter your email" required />
        <input type="password" name="password" id="password" placeholder="Create a strong password" required />
        <p id="clientError" class="error-message"></p>
        <button type="submit">Sign Up</button>
      </form>

      <p style="text-align:center; margin-top: 15px;">
        Already have an account? <a href="login.php" style="color: #ff8c00;">Login here</a>
      </p>
    </div>
  </div>

  <script>
    function validateForm() {
      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value.trim();
      const errorDisplay = document.getElementById("clientError");

      // Email regex
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      // Strong password regex
      const passwordRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

      if (!emailRegex.test(email)) {
        errorDisplay.textContent = "Please enter a valid email address.";
        return false;
      }

      if (!passwordRegex.test(password)) {
        errorDisplay.textContent = "Password must have 1 capital, 1 number, 1 symbol, and be at least 8 characters.";
        return false;
      }

      errorDisplay.textContent = ""; // clear errors
      return true;
    }
  </script>
</body>
</html>