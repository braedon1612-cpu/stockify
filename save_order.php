<?php
session_start();
require_once '../includes/db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$payment = trim($_POST['payment'] ?? '');
$orderData = $_POST['orderData'] ?? '';
$paymentStatus = $_POST['payment_status'] ?? 'pending';

if (empty($name) || empty($email) || empty($address) || empty($payment) || empty($orderData)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // Calculate total and update stock
    $cart = json_decode($orderData, true);
    $total = 0;
    
    foreach ($cart as $item) {
        // Handle both price formats
        if (is_string($item['price'])) {
            $priceNum = floatval(str_replace('R', '', $item['price']));
        } else {
            $priceNum = floatval($item['price']);
        }
        $total += $priceNum * intval($item['quantity']);
        
        // Update stock
        $productId = intval($item['id']);
        $quantity = intval($item['quantity']);
        
        // Check if enough stock
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product || $product['stock'] < $quantity) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Insufficient stock for ' . $item['name']]);
            exit();
        }
        
        // Reduce stock
        $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt->execute([$quantity, $productId]);
    }

    // Get user_id if logged in
    $userId = $_SESSION['user_id'] ?? null;

    // Determine order status based on payment method
    $orderStatus = $paymentStatus === 'payment_received' ? 'payment_received' : 'pending';

    // Insert order
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, name, email, address, payment_method, order_data, total_amount, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([$userId, $name, $email, $address, $payment, $orderData, $total, $orderStatus]);
    $orderId = $pdo->lastInsertId();
    
    // Commit transaction
    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully!',
        'order_id' => $orderId,
        'total' => $total
    ]);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode([
        'success' => false,
        'message' => 'Failed to process order'
    ]);
}
?>