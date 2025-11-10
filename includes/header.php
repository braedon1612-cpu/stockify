<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
  <div class="logo">
    <a href="index.php">Stockify</a>
  </div>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    
    <?php if(isset($_SESSION['user_id'])): ?>
      <!-- Only show these when logged in -->
      <li><a href="shop.php">Shop</a></li>
      <li><a href="cart.php">Cart</a></li>
      <li><a href="my_account.php">My Account</a></li>
      
      <?php if($_SESSION['user_role'] === 'admin'): ?>
        <li><a href="admin.php">Admin</a></li>
      <?php endif; ?>
      
      <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
      <!-- Only show when logged out -->
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php">Register</a></li>
    <?php endif; ?>
  </ul>
</nav>