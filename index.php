<?php
require_once 'includes/db_connect.php';
include 'includes/session_start.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stockify | Wholesale Supplies Made Simple</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/animations.css">
</head>
<body>

  <!-- Header -->
  <?php include('includes/header.php'); ?>

  <!-- Hero Section with Logo -->
  <header class="hero-section fade-in">
    <div class="hero-content">
      <div class="hero-logo-container">
        <img src="assets/uploads/logo.jpg" alt="Stockify Logo" class="hero-logo">
      </div>
      <h1>Welcome to <span>Stockify</span></h1>
      <p>Your one-stop wholesale supply platform for smarter, faster business.</p>

      <?php if(!isset($_SESSION['user_id'])): ?>
        <a href="login.php" class="btn primary-btn slide-up">Login</a>
        <a href="register.php" class="btn secondary-btn slide-up">Create Account</a>
      <?php else: ?>
        <a href="shop.php" class="btn primary-btn slide-up">Start Shopping</a>
        <a href="my_account.php" class="btn secondary-btn slide-up">My Account</a>
      <?php endif; ?>
    </div>
  </header>

  <!-- Featured Categories (Text Only) -->
  <section class="categories-section fade-in">
    <h2 class="section-title">Top Categories</h2>
    <div class="categories">
      <div class="category-card hover-lift">
        <div class="category-icon">🍿</div>
        <h3>Snacks</h3>
        <p>Chips, biscuits & treats</p>
      </div>
      <div class="category-card hover-lift">
        <div class="category-icon">🥤</div>
        <h3>Drinks</h3>
        <p>Beverages & refreshments</p>
      </div>
      <div class="category-card hover-lift">
        <div class="category-icon">🧴</div>
        <h3>Toiletries</h3>
        <p>Personal care essentials</p>
      </div>
    </div>
  </section>

  <!-- Featured Products (Show 3 Products) -->
  <section class="featured-products-section fade-in">
    <h2 class="section-title">Featured Products</h2>
    <div class="product-grid featured-grid" id="featuredProducts">
      <p class="loading">Loading featured products...</p>
    </div>
  </section>

  <!-- Footer -->
  <?php include('includes/footer.php'); ?>

  <script>
    document.addEventListener("DOMContentLoaded", async () => {
      const container = document.getElementById("featuredProducts");

      try {
        const response = await fetch('backend/fetch_products.php');
        const data = await response.json();

        if (data.success && data.products.length > 0) {
          container.innerHTML = '';
          
          // Show first 3 products as featured
          const featuredProducts = data.products.slice(0, 3);
          
          featuredProducts.forEach(product => {
            const card = document.createElement("div");
            card.classList.add("product-card", "fade-in", "hover-lift");
            
            const img = document.createElement("img");
            img.alt = product.name;
            img.onerror = function() {
              this.onerror = null;
              this.src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200'%3E%3Crect fill='%23ddd' width='200' height='200'/%3E%3Ctext fill='%23999' font-family='sans-serif' font-size='16' x='50%25' y='50%25' text-anchor='middle' dy='.3em'%3ENo Image%3C/text%3E%3C/svg%3E";
            };
            img.src = `assets/uploads/${product.image}`;
            
            const h3 = document.createElement("h3");
            h3.textContent = product.name;
            
            const price = document.createElement("p");
            price.className = "price";
            price.textContent = `R${parseFloat(product.price).toFixed(2)}`;
            
            const link = document.createElement("a");
            link.href = "shop.php";
            link.className = "btn add-btn";
            link.textContent = "View Product";
            
            card.appendChild(img);
            card.appendChild(h3);
            card.appendChild(price);
            card.appendChild(link);
            
            container.appendChild(card);
          });
        } else {
          container.innerHTML = '<p class="no-products">No products available at the moment.</p>';
        }
      } catch (error) {
        console.error('Error loading featured products:', error);
        container.innerHTML = '<p class="error">Failed to load products.</p>';
      }
    });
  </script>

</body>
</html>