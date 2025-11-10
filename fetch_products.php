<?php
require_once '../includes/db_connect.php';

header('Content-Type: application/json');

try {
    // Get products with category info
    $stmt = $pdo->query("
        SELECT p.id, p.name, p.description, p.price, p.stock, p.image, c.name as category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.stock > 0 
        ORDER BY p.id DESC
    ");
    $products = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'products' => $products
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch products'
    ]);
}
?>
