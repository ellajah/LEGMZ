<?php
/**
 * Delete User API
 * CRUD Operation: DELETE
 * 
 * This file handles deleting user accounts
 * Note: This also deletes all associated orders due to CASCADE constraint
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
if (empty($data['userId'])) {
    sendResponse('error', 'User ID is required!');
}

$userId = (int)$data['userId'];

// Get database connection
$conn = getConnection();

if (!$conn) {
    sendResponse('error', 'Database connection failed!');
}

// Check if user exists and get info
$stmt = $conn->prepare("SELECT id, name, email FROM users WHERE id = ?");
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

// Delete user (CASCADE will delete associated orders)
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);

if ($stmt->execute()) {
    $affectedRows = $stmt->affected_rows;
    $stmt->close();
    $conn->close();
    
    if ($affectedRows > 0) {
        sendResponse('success', "User '{$user['name']}' ({$user['email']}) and all associated orders have been deleted successfully.", [
            'userId' => $userId,
            'deletedUser' => $user['name']
        ]);
    } else {
        sendResponse('error', 'User not found or already deleted!');
    }
} else {
    $stmt->close();
    $conn->close();
    sendResponse('error', 'Failed to delete user! Please try again later.');
}
?>
