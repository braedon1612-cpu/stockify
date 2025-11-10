<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart | Stockify</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/animations.css">
</head>
<body>

  <!-- Header -->
  <?php include('includes/header.php'); ?>
  <?php include('includes/session_start.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>

  <section class="cart-hero fade-in">
    <h1>Your Shopping Cart</h1>
    <p>Review your items and proceed to checkout when ready.</p>
  </section>

  <section class="cart-section">
    <div class="cart-container">
      <table class="cart-table" id="cartTable">
        <thead>
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="cartBody">
          <!-- Dynamic cart rows appear here -->
        </tbody>
      </table>

      <div class="cart-summary">
        <h3>Cart Summary</h3>
        <p id="cartTotal">Total: R0</p>
        <a href="checkout.php" class="btn primary-btn" id="checkoutBtn">Proceed to Checkout</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include('includes/footer.php'); ?>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const cartBody = document.getElementById("cartBody");
    const cartTotalEl = document.getElementById("cartTotal");

    function renderCart() {
      cartBody.innerHTML = '';
      let total = 0;

      if (cart.length === 0) {
        cartBody.innerHTML = '<tr><td colspan="5">Your cart is empty. <a href="shop.php">Shop Now</a></td></tr>';
        cartTotalEl.textContent = 'Total: R0';
        return;
      }

      cart.forEach((item, index) => {
        // Handle both "R150.00" and 150 formats
        const priceValue = typeof item.price === 'string' 
          ? parseFloat(item.price.replace('R', '')) 
          : parseFloat(item.price);
        
        const itemTotal = priceValue * item.quantity;
        total += itemTotal;

        const row = document.createElement("tr");
        row.innerHTML = `
          <td>${item.name}</td>
          <td>R${priceValue.toFixed(2)}</td>
          <td>
            <input type="number" min="1" value="${item.quantity}" class="quantity-input" data-index="${index}">
          </td>
          <td>R${itemTotal.toFixed(2)}</td>
          <td>
            <button class="btn secondary-btn remove-btn" data-index="${index}">Remove</button>
          </td>
        `;
        cartBody.appendChild(row);
      });

      cartTotalEl.textContent = `Total: R${total.toFixed(2)}`;
      localStorage.setItem("cart", JSON.stringify(cart));
    }

    // Initial render
    renderCart();

    // Event delegation for quantity change
    cartBody.addEventListener("input", (e) => {
      if (e.target.classList.contains("quantity-input")) {
        const index = e.target.dataset.index;
        const newQty = parseInt(e.target.value);
        if (newQty > 0) {
          cart[index].quantity = newQty;
          renderCart();
        }
      }
    });

    // Event delegation for remove button
    cartBody.addEventListener("click", (e) => {
      if (e.target.classList.contains("remove-btn")) {
        const index = e.target.dataset.index;
        cart.splice(index, 1);
        renderCart();
      }
    });
  });
</script>
</body>
</html>
