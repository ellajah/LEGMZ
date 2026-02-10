<?php
/**
 * User Registration API
 * CRUD Operation: CREATE
 * 
 * This file handles new user registration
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
if (empty($data['name']) || empty($data['email']) || empty($data['company']) || empty($data['password'])) {
    sendResponse('error', 'All fields are required!');
}

// Sanitize inputs
$name = sanitizeInput($data['name']);
$email = sanitizeInput($data['email']);
$company = sanitizeInput($data['company']);
$password = $data['password'];

// Validate email format
if (!isValidEmail($email)) {
    sendResponse('error', 'Invalid email format!');
}

// Validate password length
if (strlen($password) < 6) {
    sendResponse('error', 'Password must be at least 6 characters long!');
}

// Get database connection
$conn = getConnection();

if (!$conn) {
    sendResponse('error', 'Database connection failed!');
}

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $stmt->close();
    $conn->close();
    sendResponse('error', 'Email already registered! Please use a different email or try logging in.');
}
$stmt->close();

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (name, email, company, password, status) VALUES (?, ?, ?, ?, 'pending')");
$stmt->bind_param("ssss", $name, $email, $company, $hashedPassword);

if ($stmt->execute()) {
    $userId = $conn->insert_id;
    $stmt->close();
    $conn->close();
    
    sendResponse('success', 'Registration Submitted Successfully! Your account is pending admin approval. You will be able to log in once an administrator approves your registration.', [
        'userId' => $userId
    ]);
} else {
    $stmt->close();
    $conn->close();
    sendResponse('error', 'Registration failed! Please try again later.');
}
?>
