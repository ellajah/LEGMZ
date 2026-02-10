<?php
/**
 * Place Order API
 * CRUD Operation: CREATE
 * 
 * This file handles order creation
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
if (empty($data['userId']) || empty($data['userName']) || empty($data['product']) || empty($data['quantity'])) {
    sendResponse('error', 'All required fields must be filled!');
}

// Sanitize inputs
$userId = (int)$data['userId'];
$userName = sanitizeInput($data['userName']);
$product = sanitizeInput($data['product']);
$quantity = (int)$data['quantity'];
$notes = isset($data['notes']) ? sanitizeInput($data['notes']) : '';

// Validate quantity
if ($quantity < 1) {
    sendResponse('error', 'Please enter a valid quantity!');
}

// Get database connection
$conn = getConnection();

if (!$conn) {
    sendResponse('error', 'Database connection failed!');
}

// Verify user exists and is approved
$stmt = $conn->prepare("SELECT id, status FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    sendResponse('error', 'User not found!');
}

$user = $result->fetch_assoc();
$stmt->close();

if ($user['status'] !== 'approved') {
    $conn->close();
    sendResponse('error', 'Your account must be approved before placing orders!');
}

// Generate unique order ID
$orderId = 'ORD-' . time() . rand(1000, 9999);

// Insert new order
$stmt = $conn->prepare("INSERT INTO orders (order_id, user_id, user_name, product, quantity, notes, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("sissis", $orderId, $userId, $userName, $product, $quantity, $notes);

if ($stmt->execute()) {
    $insertId = $conn->insert_id;
    $stmt->close();
    $conn->close();
    
    sendResponse('success', 'Order Placed Successfully! Order ID: ' . $orderId . '. Your order is now pending admin approval.', [
        'orderId' => $orderId,
        'insertId' => $insertId
    ]);
} else {
    $stmt->close();
    $conn->close();
    sendResponse('error', 'Failed to place order! Please try again later.');
}
?>
