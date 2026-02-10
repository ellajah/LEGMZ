<?php
/**
 * Update Order Status API
 * CRUD Operation: UPDATE
 * 
 * This file handles approving or rejecting orders
 */

require_once '../config.php';

// Set headers for CORS and JSON
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse('error', 'Invalid request method. Only POST is allowed.');
}

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);

// Validate required fields
if (empty($data['orderId']) || empty($data['status'])) {
    sendResponse('error', 'Order ID and status are required!');
}

$orderId = sanitizeInput($data['orderId']);
$status = sanitizeInput($data['status']);

// Validate status
if (!in_array($status, ['approved', 'rejected', 'pending'])) {
    sendResponse('error', 'Invalid status! Must be approved, rejected, or pending.');
}

// Get database connection
$conn = getConnection();

if (!$conn) {
    sendResponse('error', 'Database connection failed!');
}

// Check if order exists
$stmt = $conn->prepare("SELECT id, order_id, user_name, product FROM orders WHERE order_id = ?");
$stmt->bind_param("s", $orderId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    sendResponse('error', 'Order not found!');
}

$order = $result->fetch_assoc();
$stmt->close();

// Update order status
$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
$stmt->bind_param("ss", $status, $orderId);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    
    $message = $status === 'approved' 
        ? "Order {$order['order_id']} has been approved successfully!" 
        : "Order {$order['order_id']} has been rejected.";
    
    sendResponse('success', $message, [
        'orderId' => $orderId,
        'newStatus' => $status
    ]);
} else {
    $stmt->close();
    $conn->close();
    sendResponse('error', 'Failed to update order status! Please try again later.');
}
?>
