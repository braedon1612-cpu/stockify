<?php
session_start();
require_once '../includes/db_connect.php';

// Check user_id and role
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if (empty($name) || $price <= 0) {
        $message = 'Product name and valid price are required';
        $messageType = 'error';
    } else {
        // Default placeholder image name
        $imageName = 'no-image.jpg';
        
        // Check if image was uploaded
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = $_FILES['image']['type'];
            
            if (!in_array($fileType, $allowedTypes)) {
                $message = 'Only JPG, PNG, GIF and WEBP images are allowed';
                $messageType = 'error';
            } else {
                $targetDir = "../assets/uploads/";
                
                // Create directory if it doesn't exist
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                $imageExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = time() . '_' . uniqid() . '.' . $imageExtension;
                $targetFile = $targetDir . $imageName;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $message = 'Failed to upload image';
                    $messageType = 'error';
                }
            }
        }
        
        // Only proceed if no errors occurred
        if (empty($message)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)");
                
                if ($stmt->execute([$name, $description, $price, $stock, $imageName])) {
                    $_SESSION['message'] = 'Product added successfully!';
                    $_SESSION['message_type'] = 'success';
                    header('Location: ../admin.php');
                    exit();
                } else {
                    $message = 'Failed to add product to database';
                    $messageType = 'error';
                }
            } catch (PDOException $e) {
                $message = 'Database error: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <section class="admin-hero fade-in">
        <h1>Add New Product</h1>
        <p>Fill in the product details below</p>
    </section>

    <section class="admin-section">
        <div class="admin-container">

            <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="admin-form">
                <div class="form-group">
                    <label>Product Name: <span style="color: red;">*</span></label>
                    <input type="text" name="name" required placeholder="Enter product name">
                </div>

                <div class="form-group">
                    <label>Price (R): <span style="color: red;">*</span></label>
                    <input type="number" step="0.01" name="price" required placeholder="0.00" min="0.01">
                </div>

                <div class="form-group">
                    <label>Stock Quantity: <span style="color: red;">*</span></label>
                    <input type="number" name="stock" value="0" required min="0">
                </div>

                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" rows="4" placeholder="Optional product description"></textarea>
                </div>

                <div class="form-group">
                    <label>Product Image: <span style="color: #718096; font-size: 0.85rem;">(Optional)</span></label>
                    <input type="file" name="image" accept="image/*">
                    <small style="color: #718096; display: block; margin-top: 5px;">
                        If no image is provided, a placeholder will be used.
                    </small>
                </div>

                <button type="submit" class="btn primary-btn">Add Product</button>
                <a href="../admin.php" class="btn secondary-btn">Back to Dashboard</a>
            </form>

        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</body>
</html>