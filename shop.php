<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop | Stockify</title>
  <link rel="stylesheet" href="assets/css/style.css?v=10">
  <link rel="stylesheet" href="assets/css/animations.css">
</head>
<body>

  <?php 
  include('includes/header.php'); 
  include('includes/session_start.php');

  // Redirect if not logged in
  if (!isset($_SESSION['user_id'])) {
      header('Location: login.php');
      exit();
  }
  ?>

  <section class="shop-hero fade-in">
    <h1>Wholesale Products</h1>
    <p>Buy in bulk and grow your business with Stockify's curated inventory.</p>
  </section>

  <section class="product-grid-section">
    <div class="product-grid" id="productList">
      <p class="loading">Loading products...</p>
    </div>
  </section>

  <?php include('includes/footer.php'); ?>

  <script>
    console.log('Shop script loaded');
    
    let productsLoaded = false;

    async function loadProducts() {
      if (productsLoaded) {
        console.log('Products already loaded');
        return;
      }
      
      console.log('Starting to load products...');
      const productList = document.getElementById("productList");
      
      if (!productList) {
        console.error('Product list container not found!');
        return;
      }

      try {
        console.log('Fetching products from backend...');
        const response = await fetch('backend/fetch_products.php');
        const data = await response.json();
        console.log('Products fetched:', data);

        if (data.success && data.products.length > 0) {
          productList.innerHTML = "";
          productsLoaded = true;
          
          console.log('Creating product cards...');
          
          data.products.forEach((product, index) => {
            console.log(`Creating card for product ${index + 1}:`, product.name);
            
            const card = document.createElement("div");
            card.classList.add("product-card", "fade-in");
            
            // Build card HTML
            card.innerHTML = `
              <img src="assets/uploads/${product.image}" 
                   alt="${product.name}" 
                   onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\\'http://www.w3.org/2000/svg\\' width=\\'200\\' height=\\'200\\'%3E%3Crect fill=\\'%23ddd\\' width=\\'200\\' height=\\'200\\'/%3E%3Ctext fill=\\'%23999\\' font-family=\\'sans-serif\\' font-size=\\'16\\' x=\\'50%25\\' y=\\'50%25\\' text-anchor=\\'middle\\' dy=\\'.3em\\'%3ENo Image%3C/text%3E%3C/svg%3E'">
              <h3>${product.name}</h3>
              <p>${product.description || 'No description available'}</p>
              <p class="price">R${parseFloat(product.price).toFixed(2)}</p>
              <p class="stock">Stock: ${product.stock} units</p>
              <button class="btn add-btn" 
                      data-id="${product.id}" 
                      data-name="${product.name}" 
                      data-price="${product.price}" 
                      data-image="${product.image}">
                Add to Cart
              </button>
            `;
            
            productList.appendChild(card);
          });

          console.log('All cards created, now attaching event listeners...');
          
          // Attach click handlers AFTER all cards are in DOM
          const allButtons = document.querySelectorAll('.add-btn');
          console.log(`Found ${allButtons.length} buttons`);
          
          allButtons.forEach((button, btnIndex) => {
            console.log(`Attaching listener to button ${btnIndex + 1}`);
            
            button.addEventListener('click', function(e) {
              e.preventDefault();
              e.stopPropagation();
              
              console.log('Button clicked!', this.dataset);
              
              const productId = parseInt(this.dataset.id);
              const productName = this.dataset.name;
              const productPrice = parseFloat(this.dataset.price);
              const productImage = this.dataset.image;
              
              console.log('Product details:', { productId, productName, productPrice, productImage });
              
              // Get current cart
              let currentCart = JSON.parse(localStorage.getItem("cart")) || [];
              console.log('Current cart:', currentCart);
              
              // Check if product already in cart
              const existingIndex = currentCart.findIndex(item => parseInt(item.id) === productId);
              
              if (existingIndex !== -1) {
                currentCart[existingIndex].quantity += 1;
                console.log('Updated existing item quantity:', currentCart[existingIndex]);
              } else {
                const newItem = {
                  id: productId,
                  name: productName,
                  price: `R${productPrice.toFixed(2)}`,
                  quantity: 1,
                  image: productImage
                };
                currentCart.push(newItem);
                console.log('Added new item to cart:', newItem);
              }
              
              // Save to localStorage
              localStorage.setItem("cart", JSON.stringify(currentCart));
              console.log('Cart saved to localStorage:', currentCart);
              
              // Visual feedback
              this.textContent = "✓ Added!";
              this.style.backgroundColor = "#28a745";
              this.style.color = "white";
              this.disabled = true;
              
              setTimeout(() => {
                this.textContent = "Add to Cart";
                this.style.backgroundColor = "";
                this.style.color = "";
                this.disabled = false;
              }, 1500);
            }, true); // Use capture phase
          });
          
          console.log('All event listeners attached successfully!');
          
        } else {
          console.log('No products available');
          productList.innerHTML = "<p class='no-products'>No products available at the moment.</p>";
        }
      } catch (error) {
        console.error('Error in loadProducts:', error);
        productList.innerHTML = "<p class='error'>Failed to load products. Please try again later.</p>";
      }
    }

    // Load products when DOM is ready
    if (document.readyState === 'loading') {
      console.log('DOM still loading, waiting...');
      document.addEventListener('DOMContentLoaded', loadProducts);
    } else {
      console.log('DOM already ready, loading products now');
      loadProducts();
    }
  </script>
</body>
</html>