<?php
/**
 * User Login API
 * CRUD Operation: READ
 * 
 * This file handles user authentication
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
if (empty($data['email']) || empty($data['password'])) {
    sendResponse('error', 'Please enter both email and password!');
}

// Sanitize inputs
$email = sanitizeInput($data['email']);
$password = $data['password'];

// Validate email format
if (!isValidEmail($email)) {
    sendResponse('error', 'Invalid email format!');
}

// Get database connection
$conn = getConnection();

if (!$conn) {
    sendResponse('error', 'Database connection failed!');
}

// Find user by email
$stmt = $conn->prepare("SELECT id, name, email, company, password, status FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    sendResponse('error', 'Invalid email or password! Please check your credentials and try again.');
}

$user = $result->fetch_assoc();
$stmt->close();
$conn->close();

// Verify password
if (!password_verify($password, $user['password'])) {
    sendResponse('error', 'Invalid email or password! Please check your credentials and try again.');
}

// Check user status
if ($user['status'] === 'pending') {
    sendResponse('warning', 'Your account is pending admin approval. Please wait for an administrator to activate your account.');
}

if ($user['status'] === 'rejected') {
    sendResponse('error', 'Your account registration was rejected by an administrator. Please contact support for more information.');
}

// Login successful - remove password from response
unset($user['password']);

sendResponse('success', 'Login Successful! Redirecting to your dashboard...', [
    'user' => $user
]);
?>
