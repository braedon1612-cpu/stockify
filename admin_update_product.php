<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$message = '';
$messageType = '';
$product = null;

// Fetch product details if ID is provided
if (isset($_GET['id'])) {
    $productId = intval($_GET['id']);
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) {
            $_SESSION['message'] = 'Product not found';
            $_SESSION['message_type'] = 'error';
            header('Location: ../admin.php');
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = 'Database error';
        $_SESSION['message_type'] = 'error';
        header('Location: ../admin.php');
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['product_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    
    if (empty($name) || $price <= 0) {
        $message = 'Product name and valid price are required';
        $messageType = 'error';
    } else {
        // Check if new image was uploaded
        $imageName = $_POST['current_image'] ?? 'no-image.jpg';
        
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = $_FILES['image']['type'];
            
            if (in_array($fileType, $allowedTypes)) {
                $targetDir = "../assets/uploads/";
                
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                $imageExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $newImageName = time() . '_' . uniqid() . '.' . $imageExtension;
                $targetFile = $targetDir . $newImageName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    // Delete old image if it's not the default
                    if ($imageName !== 'no-image.jpg' && file_exists($targetDir . $imageName)) {
                        unlink($targetDir . $imageName);
                    }
                    $imageName = $newImageName;
                }
            }
        }
        
        try {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, image = ? WHERE id = ?");
            
            if ($stmt->execute([$name, $description, $price, $stock, $imageName, $productId])) {
                $_SESSION['message'] = 'Product updated successfully!';
                $_SESSION['message_type'] = 'success';
                header('Location: ../admin.php');
                exit();
            } else {
                $message = 'Failed to update product';
                $messageType = 'error';
            }
        } catch (PDOException $e) {
            $message = 'Database error: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <section class="admin-hero fade-in">
        <h1>Update Product</h1>
        <p>Edit product details below</p>
    </section>

    <section class="admin-section">
        <div class="admin-container">

            <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <?php if ($product): ?>
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="current_image" value="<?= htmlspecialchars($product['image']) ?>">
                    
                    <div class="form-group">
                        <label>Product Name: <span style="color: red;">*</span></label>
                        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Price (R): <span style="color: red;">*</span></label>
                        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required min="0.01">
                    </div>

                    <div class="form-group">
                        <label>Stock Quantity: <span style="color: red;">*</span></label>
                        <input type="number" name="stock" value="<?= $product['stock'] ?>" required min="0">
                    </div>

                    <div class="form-group">
                        <label>Description:</label>
                        <textarea name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Current Image:</label>
                        <div style="margin-bottom: 10px;">
                            <img src="../assets/uploads/<?= htmlspecialchars($product['image']) ?>" 
                                 alt="Current product image" 
                                 style="max-width: 200px; border-radius: 8px; border: 2px solid #e2e8f0;"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'200\' height=\'200\'%3E%3Crect fill=\'%23ddd\' width=\'200\' height=\'200\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'16\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\'%3ENo Image%3C/text%3E%3C/svg%3E'">
                        </div>
                        <label>Upload New Image (Optional):</label>
                        <input type="file" name="image" accept="image/*">
                        <small style="color: #718096; display: block; margin-top: 5px;">
                            Leave empty to keep current image
                        </small>
                    </div>

                    <button type="submit" class="btn primary-btn">Update Product</button>
                    <a href="../admin.php" class="btn secondary-btn">Cancel</a>
                </form>
            <?php endif; ?>

        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</body>
</html>