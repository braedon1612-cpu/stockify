let cart = [];
let orderTotal = 0;

document.addEventListener("DOMContentLoaded", () => {
  const checkoutBody = document.getElementById("checkoutBody");
  const checkoutTotalEl = document.getElementById("checkoutTotal");
  const orderDataInput = document.getElementById("orderData");
  const checkoutForm = document.getElementById("checkoutForm");
  const paymentSelect = document.getElementById("payment");
  const modal = document.getElementById("paymentModal");
  const closeModal = document.getElementById("closeModal");
  
  cart = JSON.parse(localStorage.getItem("cart")) || [];

  function renderCheckout() {
    checkoutBody.innerHTML = '';
    let total = 0;

    if (cart.length === 0) {
      checkoutBody.innerHTML = '<tr><td colspan="4">Your cart is empty. <a href="shop.php">Shop Now</a></td></tr>';
      checkoutTotalEl.textContent = 'Total: R0';
      return;
    }

    cart.forEach(item => {
      const priceValue = typeof item.price === 'string' 
        ? parseFloat(item.price.replace('R', '')) 
        : parseFloat(item.price);
      
      const itemTotal = priceValue * item.quantity;
      total += itemTotal;

      const row = document.createElement("tr");
      row.innerHTML = `
        <td>${item.name}</td>
        <td>R${priceValue.toFixed(2)}</td>
        <td>${item.quantity}</td>
        <td>R${itemTotal.toFixed(2)}</td>
      `;
      checkoutBody.appendChild(row);
    });

    orderTotal = total;
    checkoutTotalEl.textContent = `Total: R${total.toFixed(2)}`;
    orderDataInput.value = JSON.stringify(cart);
  }

  renderCheckout();

  // Close modal handlers
  closeModal.addEventListener('click', () => {
    modal.classList.remove('active');
  });

  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.classList.remove('active');
    }
  });

  // Form submission
  checkoutForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const paymentMethod = paymentSelect.value;

    if (paymentMethod === 'card') {
      showCardPaymentModal();
    } else if (paymentMethod === 'eft') {
      showEFTPaymentModal();
    } else if (paymentMethod === 'cod') {
      processOrder('pending');
    }
  });

  function showCardPaymentModal() {
    const modalBody = document.getElementById('modalBody');
    document.getElementById('modalTitle').textContent = 'Credit/Debit Card Payment';
    
    modalBody.innerHTML = `
      <form id="cardPaymentForm" class="payment-form">
        <div class="form-group">
          <label>Card Number</label>
          <input type="text" id="cardNumber" class="card-number-input" placeholder="1234 5678 9012 3456" maxlength="19" required>
        </div>
        <div class="form-group">
          <label>Cardholder Name</label>
          <input type="text" id="cardName" placeholder="John Doe" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Expiry Date</label>
            <input type="text" id="cardExpiry" placeholder="MM/YY" maxlength="5" required>
          </div>
          <div class="form-group">
            <label>CVV</label>
            <input type="text" id="cardCVV" placeholder="123" maxlength="3" required>
          </div>
        </div>
        <div class="payment-icons">
          <div class="payment-icon">VISA</div>
          <div class="payment-icon">MC</div>
          <div class="payment-icon">AMEX</div>
        </div>
        <button type="submit" class="payment-submit-btn">Pay R${orderTotal.toFixed(2)}</button>
        <div class="secure-badge">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
          Secure Payment
        </div>
      </form>
    `;

    modal.classList.add('active');

    // Card number formatting
    document.getElementById('cardNumber').addEventListener('input', (e) => {
      let value = e.target.value.replace(/\s/g, '');
      let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
      e.target.value = formattedValue;
    });

    // Expiry formatting
    document.getElementById('cardExpiry').addEventListener('input', (e) => {
      let value = e.target.value.replace(/\D/g, '');
      if (value.length >= 2) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4);
      }
      e.target.value = value;
    });

    document.getElementById('cardPaymentForm').addEventListener('submit', (e) => {
      e.preventDefault();
      validateCardPayment();
    });
  }

  function showEFTPaymentModal() {
    const modalBody = document.getElementById('modalBody');
    document.getElementById('modalTitle').textContent = 'EFT / Bank Transfer';
    
    modalBody.innerHTML = `
      <form id="eftPaymentForm" class="payment-form">
        <div class="form-group">
          <label>Account Holder Name</label>
          <input type="text" id="eftName" placeholder="John Doe" required>
        </div>
        <div class="form-group">
          <label>Bank Name</label>
          <select id="eftBank" required>
            <option value="">Select Bank</option>
            <option value="fnb">FNB</option>
            <option value="absa">ABSA</option>
            <option value="standard">Standard Bank</option>
            <option value="nedbank">Nedbank</option>
            <option value="capitec">Capitec</option>
          </select>
        </div>
        <div class="form-group">
          <label>Account Number</label>
          <input type="text" id="eftAccount" placeholder="1234567890" maxlength="15" required>
        </div>
        <div class="form-group">
          <label>Branch Code</label>
          <input type="text" id="eftBranch" placeholder="123456" maxlength="6" required>
        </div>
        <button type="submit" class="payment-submit-btn">Verify & Pay R${orderTotal.toFixed(2)}</button>
        <div class="secure-badge">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
          Secure Transfer
        </div>
      </form>
    `;

    modal.classList.add('active');

    document.getElementById('eftPaymentForm').addEventListener('submit', (e) => {
      e.preventDefault();
      validateEFTPayment();
    });
  }

  function validateCardPayment() {
    const cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
    const cardName = document.getElementById('cardName').value;
    const cardExpiry = document.getElementById('cardExpiry').value;
    const cardCVV = document.getElementById('cardCVV').value;

    // Simple validation
    if (cardNumber.length < 13 || cardNumber.length > 19) {
      alert('Invalid card number length');
      return;
    }

    if (cardCVV.length !== 3) {
      alert('Invalid CVV');
      return;
    }

    const [month, year] = cardExpiry.split('/');
    if (!month || !year || parseInt(month) > 12 || parseInt(month) < 1) {
      alert('Invalid expiry date');
      return;
    }

    showPaymentProcessing();
    setTimeout(() => {
      showPaymentSuccess();
      setTimeout(() => {
        processOrder('payment_received');
      }, 2000);
    }, 2000);
  }

  function validateEFTPayment() {
    const eftAccount = document.getElementById('eftAccount').value;
    const eftBranch = document.getElementById('eftBranch').value;
    const eftName = document.getElementById('eftName').value;
    const eftBank = document.getElementById('eftBank').value;

    if (eftAccount.length < 8) {
      alert('Account number must be at least 8 digits');
      return;
    }

    if (eftBranch.length !== 6) {
      alert('Branch code must be 6 digits');
      return;
    }

    if (!eftBank) {
      alert('Please select a bank');
      return;
    }

    showPaymentProcessing();
    setTimeout(() => {
      showPaymentSuccess();
      setTimeout(() => {
        processOrder('payment_received');
      }, 2000);
    }, 2000);
  }

  function showPaymentProcessing() {
    const modalBody = document.getElementById('modalBody');
    modalBody.innerHTML = `
      <div class="payment-processing">
        <div class="payment-spinner"></div>
        <h4>Processing Payment...</h4>
        <p>Please do not close this window</p>
      </div>
    `;
  }

  function showPaymentSuccess() {
    const modalBody = document.getElementById('modalBody');
    modalBody.innerHTML = `
      <div class="payment-success">
        <div class="success-checkmark">
          <svg viewBox="0 0 52 52">
            <path d="M14 27l7 7 16-16"/>
          </svg>
        </div>
        <h3>Payment Successful!</h3>
        <p>Your order is being processed</p>
      </div>
    `;
  }

  async function processOrder(paymentStatus) {
    const formData = new FormData(checkoutForm);
    formData.set('payment_status', paymentStatus);

    try {
      const response = await fetch('backend/save_order.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.json();

      if (result.success) {
        localStorage.removeItem("cart");
        modal.classList.remove('active');
        
        setTimeout(() => {
          window.location.href = "my_account.php?order_success=1";
        }, 500);
      } else {
        alert(result.message || "Failed to place order");
        modal.classList.remove('active');
      }
    } catch (error) {
      alert("An error occurred. Please try again.");
      modal.classList.remove('active');
    }
  }
});