<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CookEase - Simplifying Home Cooking</title>
  <link rel="stylesheet" href="styles.css"/>
  <style>
    .cuisine-categories, .recipe-categories {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      margin-top: 20px;
    }
    .cuisine-category, .recipe-category {
      width: calc(25% - 20px);
      padding: 10px;
      background-color: #f8f8f8;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
    }
    .cuisine-category h3, .recipe-category h3 {
      margin-top: 10px;
    }
    .cuisine-category p, .recipe-category p {
      font-size: 0.9rem;
      margin-bottom: 10px;
    }
    .cuisine-category .btn, .recipe-category .btn {
      display: inline-block;
      background-color: #ff8c00;
      color: #fff;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }
    .cuisine-category .btn:hover, .recipe-category .btn:hover {
      background-color: #ff7f00;
    }
    nav {
      background-color: #ff8c00;
      color: #fff;
      padding: 10px 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .nav-container {
      display: flex;
      align-items: center;
    }
    .nav-links, .auth-links {
      display: flex;
      list-style-type: none;
      margin: 16px;
      padding: 0;
    }
    .nav-links li, .auth-links li {
      margin-right: 20px;
    }
    .nav-links a, .auth-links a {
      color: #fff;
      text-decoration: none;
      font-size: 20px;
    }
    .heading {
      text-align: center;
      font-size: 2rem;
      margin: 20px 30px;
      color: #333;
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav>
    <div class="nav-container">
      <a href="index.php" class="logo-text" style="color: #fff; text-decoration: none; font-size: 24px; margin-right: 20px;">CookEase</a>
      <ul class="nav-links">
        <li><a href="index.php">HOME</a></li>
        <li><a href="subscription.html">SUBSCRIPTIONS</a></li>
        <li><a href="aboutus.php">ABOUT US</a></li>
        <li><a href="contact.php">CONTACT</a></li>
        <li><a href="rev.html">REVIEWS</a></li>
      </ul>
    </div>
    <ul class="auth-links">
      <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="/cookease/php/logout.php">LOGOUT</a></li>
      <?php else: ?>
        <li><a href="/cookease/login.html">LOGIN</a></li>
        <li><a href="/cookease/signup.html">SIGN UP</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <!-- Main Content -->
  <main>
    <!-- Cuisine Filters -->
    <section id="cuisine-filters" class="section">
      <div class="container">
        <img src="logo.jpg" alt="Cuisines Image" class="large-image" style="width: 100%; max-width: 1000px; height: auto; margin-bottom: 20px;">
        <h2 class="section-heading">Explore Cuisines</h2>
        <div class="cuisine-categories">
          <div class="cuisine-category">
            <h3>Indian Cuisine</h3>
            <p>Authentic Indian flavors and spices</p>
            <a href="indian-cuisine.html" class="btn">View Recipes</a>
          </div>
          <div class="cuisine-category">
            <h3>Italian Cuisine</h3>
            <p>Rich pasta dishes and pizzas</p>
            <a href="italian-cuisine.html" class="btn">View Recipes</a>
          </div>
          <div class="cuisine-category">
            <h3>Chinese Cuisine</h3>
            <p>Traditional Chinese dishes</p>
            <a href="chinese-cuisine.html" class="btn">View Recipes</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Recipe Filters -->
    <section id="recipe-filters" class="section">
      <div class="container">
        <h2 class="section-heading">Explore Recipes</h2>
        <div class="recipe-categories">
          <div class="recipe-category">
            <h3>Wellness</h3>
            <p>Healthy recipes focused on nutrition</p>
            <a href="wellness.html" class="btn">View Recipes</a>
          </div>
          <div class="recipe-category">
            <h3>Vegetarian</h3>
            <p>Vegetarian recipes</p>
            <a href="vegetarian.html" class="btn">View Recipes</a>
          </div>
          <div class="recipe-category">
            <h3>Sweets of India</h3>
            <p>Traditional Indian sweets</p>
            <a href="sweet.html" class="btn">View Recipes</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer>
    <div class="container" style="text-align:center; padding:20px;">
      <p>&copy; 2024 CookEase. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>