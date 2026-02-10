<?php
/**
 * Delete Order API
 * CRUD Operation: DELETE
 * 
 * This file handles deleting orders
 */

require_once '../config.php';

// Set headers for CORS and JSON
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Accept POST or DELETE requests
if (!in_array($_SERVER['REQUEST_METHOD'], ['POST', 'DELETE'])) {
    sendResponse('error', 'Invalid request method. Only POST or DELETE is allowed.');
}

// Get data
$data = json_decode(file_get_contents("php://input"), true);

// Validate required fields
if (empty($data['orderId'])) {
    sendResponse('error', 'Order ID is required!');
}

$orderId = sanitizeInput($data['orderId']);

// Get database connection
$conn = getConnection();

if (!$conn) {
    sendResponse('error', 'Database connection failed!');
}

// Check if order exists and get info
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

// Delete order
$stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
$stmt->bind_param("s", $orderId);

if ($stmt->execute()) {
    $affectedRows = $stmt->affected_rows;
    $stmt->close();
    $conn->close();
    
    if ($affectedRows > 0) {
        sendResponse('success', "Order {$order['order_id']} for {$order['product']} has been deleted successfully.", [
            'orderId' => $orderId,
            'deletedOrder' => $order['order_id']
        ]);
    } else {
        sendResponse('error', 'Order not found or already deleted!');
    }
} else {
    $stmt->close();
    $conn->close();
    sendResponse('error', 'Failed to delete order! Please try again later.');
}
?>
