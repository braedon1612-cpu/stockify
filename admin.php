<?php
require_once 'includes/db_connect.php';
include 'includes/session_start.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$products = [];
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Failed to load products";
}

$message = $_SESSION['message'] ?? '';
$messageType = $_SESSION['message_type'] ?? '';
unset($_SESSION['message'], $_SESSION['message_type']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Stockify</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

  <?php include('includes/header.php'); ?>

  <section class="admin-hero fade-in">
    <h1>Admin Dashboard</h1>
    <p>Manage products, orders, and users</p>
  </section>

  <section class="admin-section">
    <div class="admin-container">

      <?php if ($message): ?>
        <div class="alert alert-<?= $messageType ?>">
          <?= htmlspecialchars($message) ?>
        </div>
      <?php endif; ?>

      <div class="admin-actions">
        <a href="backend/admin_add_product.php" class="btn primary-btn">+ Add New Product</a>
      </div>

      <div class="admin-stats">
        <div class="stat-card">
          <h3><?= count($products) ?></h3>
          <p>Total Products</p>
        </div>
        <div class="stat-card">
          <h3><?php 
            $orderStmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
            echo $orderStmt->fetch()['count'];
          ?></h3>
          <p>Total Orders</p>
        </div>
        <div class="stat-card">
          <h3><?php 
            $userStmt = $pdo->query("SELECT COUNT(*) as count FROM users");
            echo $userStmt->fetch()['count'];
          ?></h3>
          <p>Registered Users</p>
        </div>
      </div>

      <div class="product-management">
        <h3>Manage Products</h3>
        
        <?php if (count($products) > 0): ?>
          <div class="table-responsive">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Image</th>
                  <th>Name</th>
                  <th>Price</th>
                  <th>Stock</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="productTableBody">
                <?php foreach ($products as $product): ?>
                  <tr>
                    <td><?= $product['id'] ?></td>
                    <td>
                      <img src="assets/uploads/<?= htmlspecialchars($product['image']) ?>" 
                           alt="<?= htmlspecialchars($product['name']) ?>" 
                           class="table-img">
                    </td>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td>R<?= number_format($product['price'], 2) ?></td>
                    <td><?= $product['stock'] ?></td>
                    <td>
                      <a href="backend/admin_update_product.php?id=<?= $product['id'] ?>" class="btn secondary-btn" style="margin-right: 5px;">Update</a>
                      <form action="backend/admin_delete_product.php" method="POST" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <button type="submit" class="btn danger-btn" 
                                onclick="return confirm('Delete this product?');">
                          Delete
                        </button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="no-data">No products found. <a href="backend/admin_add_product.php">Add your first product</a></p>
        <?php endif; ?>
      </div>

      <!-- Recent Orders with Status Management -->
      <div class="orders-management">
        <h3>Recent Orders</h3>
        <?php
        try {
          $orderStmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 10");
          $orders = $orderStmt->fetchAll();
          
          if (count($orders) > 0): ?>
            <div class="table-responsive">
              <table class="admin-table">
                <thead>
                  <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Payment</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($orders as $order): ?>
                    <tr>
                      <td>#<?= $order['id'] ?></td>
                      <td><?= htmlspecialchars($order['name']) ?></td>
                      <td><?= htmlspecialchars($order['email']) ?></td>
                      <td><?= ucfirst($order['payment_method']) ?></td>
                      <td>R<?= number_format($order['total_amount'], 2) ?></td>
                      <td>
                        <span class="status-badge status-<?= str_replace('_', '-', $order['status']) ?>">
                          <?= ucfirst(str_replace('_', ' ', $order['status'])) ?>
                        </span>
                      </td>
                      <td><?= date('Y-m-d H:i', strtotime($order['created_at'])) ?></td>
                      <td>
                        <select class="order-status-update" data-order-id="<?= $order['id'] ?>" style="padding: 5px; border-radius: 5px;">
                          <option value="">Update Status</option>
                          <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                          <option value="payment_received" <?= $order['status'] === 'payment_received' ? 'selected' : '' ?>>Payment Received</option>
                          <option value="dispatched" <?= $order['status'] === 'dispatched' ? 'selected' : '' ?>>Dispatched</option>
                          <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                          <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="no-data">No orders yet.</p>
          <?php endif;
        } catch (PDOException $e) {
          echo '<p class="error">Failed to load orders</p>';
        }
        ?>
      </div>

    </div>
  </section>

  <?php include('includes/footer.php'); ?>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Fix image loading errors
      const productImages = document.querySelectorAll('#productTableBody .table-img');
      
      productImages.forEach(img => {
        img.addEventListener('error', function() {
          this.onerror = null;
          this.src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Crect fill='%23ddd' width='60' height='60'/%3E%3Ctext fill='%23999' font-family='sans-serif' font-size='12' x='50%25' y='50%25' text-anchor='middle' dy='.3em'%3ENo Image%3C/text%3E%3C/svg%3E";
        });
      });

      // Order status update
      const statusSelects = document.querySelectorAll('.order-status-update');
      
      statusSelects.forEach(select => {
        select.addEventListener('change', async function() {
          const orderId = this.dataset.orderId;
          const newStatus = this.value;
          
          if (!newStatus) return;
          
          if (!confirm('Update order status to "' + newStatus.replace('_', ' ') + '"?')) {
            this.value = this.querySelector('option[selected]')?.value || '';
            return;
          }
          
          try {
            const formData = new FormData();
            formData.append('order_id', orderId);
            formData.append('status', newStatus);
            
            const response = await fetch('backend/admin_update_order_status.php', {
              method: 'POST',
              body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
              alert('Order status updated successfully!');
              location.reload();
            } else {
              alert('Failed to update status: ' + result.message);
            }
          } catch (error) {
            alert('Error updating status. Please try again.');
          }
        });
      });
    });
  </script>

</body>
</html>