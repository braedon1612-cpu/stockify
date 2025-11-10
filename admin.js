document.addEventListener("DOMContentLoaded", () => {
  console.log('Admin dashboard loaded');
  
  // Handle product image errors
  const productImages = document.querySelectorAll('.table-img');
  
  productImages.forEach(img => {
    img.addEventListener('error', function() {
      console.log('Image failed to load:', this.src);
      // Prevent infinite loop
      this.onerror = null;
      
      // Set inline SVG placeholder
      this.src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Crect fill='%23ddd' width='60' height='60'/%3E%3Ctext fill='%23999' font-family='sans-serif' font-size='12' x='50%25' y='50%25' text-anchor='middle' dy='.3em'%3ENo Image%3C/text%3E%3C/svg%3E";
    });
  });

  // Optional: Add confirmation before deleting products
  const deleteButtons = document.querySelectorAll('.danger-btn');
  
  deleteButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      if (!confirm('Are you sure you want to delete this product?')) {
        e.preventDefault();
      }
    });
  });
});