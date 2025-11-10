<?php
session_start();
require_once '../includes/db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

$userId = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("
        SELECT id, name, email, order_data, total_amount, status, payment_method, created_at 
        FROM orders 
        WHERE user_id = ? 
        ORDER BY created_at DESC
    ");
    
    $stmt->execute([$userId]);
    $orders = $stmt->fetchAll();
    
    $formattedOrders = [];
    foreach ($orders as $order) {
        $orderData = json_decode($order['order_data'], true);
        
        // Format status for better display
        $displayStatus = ucfirst(str_replace('_', ' ', $order['status']));
        
        // Add payment info to status for COD orders
        if ($order['payment_method'] === 'cod' && $order['status'] === 'pending') {
            $displayStatus = 'Payment Pending';
        } elseif ($order['status'] === 'payment_received') {
            $displayStatus = 'Payment Received';
        } elseif ($order['status'] === 'dispatched') {
            $displayStatus = 'Dispatched - On the way';
        } elseif ($order['status'] === 'delivered') {
            $displayStatus = 'Delivered';
        }
        
        $formattedOrders[] = [
            'id' => $order['id'],
            'products' => $orderData,
            'total' => floatval($order['total_amount']),
            'date' => date('Y-m-d H:i', strtotime($order['created_at'])),
            'status' => $displayStatus,
            'payment_method' => ucfirst($order['payment_method']),
            'raw_status' => $order['status']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'orders' => $formattedOrders
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch orders'
    ]);
}
?>