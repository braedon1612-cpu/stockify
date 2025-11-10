document.addEventListener("DOMContentLoaded", () => {
  const cartBody = document.getElementById("cartBody");
  const cartTotal = document.getElementById("cartTotal");

  // Get cart from localStorage
  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  function renderCart() {
    cartBody.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
      cartBody.innerHTML = `<tr><td colspan="5">Your cart is empty. <a href="shop.php">Shop Now</a></td></tr>`;
      cartTotal.textContent = "Total: R0";
      return;
    }

    cart.forEach((item, index) => {
      // Handle both "R150.00" and 150 formats
      const priceValue = typeof item.price === 'string' 
        ? parseFloat(item.price.replace("R", "")) 
        : parseFloat(item.price);
      
      const itemTotal = priceValue * item.quantity;
      total += itemTotal;

      const row = document.createElement("tr");
      row.innerHTML = `
        <td>${item.name}</td>
        <td>R${priceValue.toFixed(2)}</td>
        <td><input type="number" class="quantity-input" value="${item.quantity}" min="1" data-index="${index}"></td>
        <td>R${itemTotal.toFixed(2)}</td>
        <td><button class="remove-btn" data-index="${index}">Remove</button></td>
      `;
      cartBody.appendChild(row);
    });

    cartTotal.textContent = `Total: R${total.toFixed(2)}`;
  }

  // Quantity change handler
  cartBody.addEventListener("input", (e) => {
    if (e.target.classList.contains("quantity-input")) {
      const index = e.target.dataset.index;
      cart[index].quantity = parseInt(e.target.value);
      localStorage.setItem("cart", JSON.stringify(cart));
      renderCart();
    }
  });

  // Remove button handler
  cartBody.addEventListener("click", (e) => {
    if (e.target.classList.contains("remove-btn")) {
      const index = e.target.dataset.index;
      cart.splice(index, 1);
      localStorage.setItem("cart", JSON.stringify(cart));
      renderCart();
    }
  });

  renderCart();
});