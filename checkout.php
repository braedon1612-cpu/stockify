<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout | Stockify</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/animations.css">
  <link rel="stylesheet" href="assets/css/payment.css">
</head>
<body>

  <?php include('includes/header.php'); ?>
  <?php include('includes/session_start.php');

  if (!isset($_SESSION['user_id'])) {
      header('Location: login.php');
      exit();
  }
  ?>

  <section class="checkout-hero fade-in">
    <h1>Checkout</h1>
    <p>Confirm your order details and complete your purchase.</p>
  </section>

  <section class="checkout-section">
    <div class="checkout-container">
      <div class="checkout-summary">
        <h3>Order Summary</h3>
        <table class="checkout-table" id="checkoutTable">
          <thead>
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody id="checkoutBody">
            <!-- Dynamic cart rows -->
          </tbody>
        </table>
        <p id="checkoutTotal" class="checkout-total">Total: R0</p>
      </div>

      <div class="checkout-form">
        <h3>Billing Information</h3>
        <form id="checkoutForm" method="POST">
          <div class="form-group">
            <label for="name">Full Name <span style="color: red;">*</span></label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" required>
          </div>

          <div class="form-group">
            <label for="email">Email <span style="color: red;">*</span></label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_SESSION['user_email']) ?>" required>
          </div>

          <div class="form-group">
            <label for="address">Delivery Address <span style="color: red;">*</span></label>
            <textarea id="address" name="address" rows="3" placeholder="Street address, city, postal code" required></textarea>
          </div>

          <div class="form-group">
            <label for="payment">Payment Method <span style="color: red;">*</span></label>
            <select id="payment" name="payment" required>
              <option value="">Select Payment Method</option>
              <option value="card">Credit/Debit Card</option>
              <option value="eft">EFT / Bank Transfer</option>
              <option value="cod">Cash on Delivery</option>
            </select>
          </div>

          <input type="hidden" id="orderData" name="orderData">
          <input type="hidden" id="paymentStatus" name="payment_status" value="pending">

          <button type="submit" class="btn primary-btn">Proceed to Payment</button>
          <p id="orderFeedback" class="form-feedback"></p>
        </form>
      </div>
    </div>
  </section>

  <!-- Payment Modal -->
  <div id="paymentModal" class="payment-modal">
    <div class="payment-modal-content">
      <div class="payment-modal-header">
        <h3 id="modalTitle">Complete Payment</h3>
        <button class="payment-modal-close" id="closeModal">&times;</button>
      </div>
      <div id="modalBody">
        <!-- Dynamic content will be inserted here -->
      </div>
    </div>
  </div>

  <?php include('includes/footer.php'); ?>

  <script src="assets/js/checkout.js"></script>

</body>
</html>