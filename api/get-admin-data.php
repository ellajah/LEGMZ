<?php
/**
 * Get Admin Dashboard Data API
 * CRUD Operation: READ
 * 
 * This file retrieves all data for the admin dashboard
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

// Get database connection
$conn = getConnection();

if (!$conn) {
    sendResponse('error', 'Database connection failed!');
}

// Get all users
$usersQuery = "SELECT id, name, email, company, status, registered_at FROM users ORDER BY registered_at DESC";
$usersResult = $conn->query($usersQuery);
$users = [];
while ($row = $usersResult->fetch_assoc()) {
    $users[] = $row;
}

// Get all orders
$ordersQuery = "SELECT id, order_id, user_id, user_name, product, quantity, notes, status, created_at FROM orders ORDER BY created_at DESC";
$ordersResult = $conn->query($ordersQuery);
$orders = [];
while ($row = $ordersResult->fetch_assoc()) {
    $orders[] = $row;
}

// Get statistics
$stats = [
    'totalUsers' => count($users),
    'totalOrders' => count($orders),
    'pendingUsers' => 0,
    'pendingOrders' => 0,
    'approvedUsers' => 0,
    'approvedOrders' => 0,
    'rejectedUsers' => 0,
    'rejectedOrders' => 0
];

// Count user statuses
foreach ($users as $user) {
    if ($user['status'] === 'pending') $stats['pendingUsers']++;
    if ($user['status'] === 'approved') $stats['approvedUsers']++;
    if ($user['status'] === 'rejected') $stats['rejectedUsers']++;
}

// Count order statuses
foreach ($orders as $order) {
    if ($order['status'] === 'pending') $stats['pendingOrders']++;
    if ($order['status'] === 'approved') $stats['approvedOrders']++;
    if ($order['status'] === 'rejected') $stats['rejectedOrders']++;
}

$conn->close();

sendResponse('success', 'Admin dashboard data retrieved successfully', [
    'users' => $users,
    'orders' => $orders,
    'stats' => $stats
]);
?>
