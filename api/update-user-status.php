<?php
/**
 * Update User Status API
 * CRUD Operation: UPDATE
 * 
 * This file handles approving or rejecting user registrations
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
if (empty($data['userId']) || empty($data['status'])) {
    sendResponse('error', 'User ID and status are required!');
}

$userId = (int)$data['userId'];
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

// Check if user exists
$stmt = $conn->prepare("SELECT id, name FROM users WHERE id = ?");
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

// Update user status
$stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $userId);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    
    $message = $status === 'approved' 
        ? "User '{$user['name']}' has been approved successfully!" 
        : "User '{$user['name']}' has been rejected.";
    
    sendResponse('success', $message, [
        'userId' => $userId,
        'newStatus' => $status
    ]);
} else {
    $stmt->close();
    $conn->close();
    sendResponse('error', 'Failed to update user status! Please try again later.');
}
?>
