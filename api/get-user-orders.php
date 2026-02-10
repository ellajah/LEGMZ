<?php
/**
 * Get User Orders API
 * CRUD Operation: READ
 * 
 * This file retrieves all orders for a specific user
 */

require_once '../config.php';

// Set headers for CORS and JSON
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse('error', 'Invalid request method. Only GET is allowed.');
}

// Get user ID from query parameter
if (!isset($_GET['userId']) || empty($_GET['userId'])) {
    sendResponse('error', 'User ID is required!');
}

$userId = (int)$_GET['userId'];

// Get database connection
$conn = getConnection();

if (!$conn) {
    sendResponse('error', 'Database connection failed!');
}

// Get all orders for the user
$stmt = $conn->prepare("SELECT id, order_id, user_id, user_name, product, quantity, notes, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

$stmt->close();
$conn->close();

sendResponse('success', 'Orders retrieved successfully', [
    'orders' => $orders,
    'count' => count($orders)
]);
?>
