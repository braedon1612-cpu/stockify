<?php
session_start();
require_once '../includes/db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = intval($_POST['product_id']);

    try {
        // Get product image before deletion
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if ($product) {
            // Delete from database
            $deleteStmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            
            if ($deleteStmt->execute([$productId])) {
                // Delete image file if exists
                $imagePath = "../assets/uploads/" . $product['image'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                
                $_SESSION['message'] = 'Product deleted successfully!';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Failed to delete product';
                $_SESSION['message_type'] = 'error';
            }
        } else {
            $_SESSION['message'] = 'Product not found';
            $_SESSION['message_type'] = 'error';
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = 'Database error occurred';
        $_SESSION['message_type'] = 'error';
    }
}

header("Location: ../admin.php");
exit();
?>