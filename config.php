<?php
/**
 * Database Configuration File
 * TempSense - Web Programming Final Project
 * 
 * This file handles database connection and configuration
 */

// Database Configuration Constants
define('DB_HOST', 'localhost');      // Database host (usually 'localhost')
define('DB_USER', 'root');           // Database username (change as needed)
define('DB_PASS', '');               // Database password (change as needed)
define('DB_NAME', 'tempsense_db');   // Database name

// Error Reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Asia/Manila');

// Database Connection Class
class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    private $conn;
    
    /**
     * Create database connection
     * @return mysqli|null
     */
    public function connect() {
        $this->conn = null;
        
        try {
            // Create connection
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
            
            // Check connection
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            // Set charset to UTF-8
            $this->conn->set_charset("utf8mb4");
            
        } catch (Exception $e) {
            echo "Database Connection Error: " . $e->getMessage();
            return null;
        }
        
        return $this->conn;
    }
    
    /**
     * Close database connection
     */
    public function disconnect() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Helper function to get database connection
function getConnection() {
    $database = new Database();
    return $database->connect();
}

// Helper function to send JSON response
function sendResponse($status, $message, $data = null) {
    header('Content-Type: application/json');
    $response = [
        'status' => $status,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit();
}

// Helper function to validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Helper function to sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

?>
