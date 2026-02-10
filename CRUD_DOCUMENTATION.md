# TempSense - CRUD Operations Documentation
## Complete Guide to Database Operations

---

## 📋 Table of Contents
1. [Overview](#overview)
2. [Database Schema](#database-schema)
3. [CREATE Operations](#create-operations)
4. [READ Operations](#read-operations)
5. [UPDATE Operations](#update-operations)
6. [DELETE Operations](#delete-operations)
7. [API Endpoints Summary](#api-endpoints-summary)

---

## 🎯 Overview

This document details all CRUD (Create, Read, Update, Delete) operations implemented in the TempSense system using PHP and MySQL.

**Technologies Used:**
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES5)
- **Architecture**: RESTful API

---

## 🗄️ Database Schema

### Table: `users`
Stores user account information.

```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    company VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Fields:**
- `id`: Unique user identifier (auto-increment)
- `name`: User's full name
- `email`: User's email (unique)
- `company`: Company name
- `password`: Hashed password (bcrypt)
- `status`: Account status (pending/approved/rejected)
- `registered_at`: Account creation timestamp
- `updated_at`: Last modification timestamp

---

### Table: `orders`
Stores customer orders.

```sql
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id VARCHAR(50) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    user_name VARCHAR(100) NOT NULL,
    product VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    notes TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

**Fields:**
- `id`: Unique order identifier (auto-increment)
- `order_id`: Human-readable order ID (e.g., ORD-1234567890)
- `user_id`: Foreign key linking to users table
- `user_name`: Cached user name for quick access
- `product`: Product name
- `quantity`: Number of units ordered
- `notes`: Additional order notes (optional)
- `status`: Order status (pending/approved/rejected)
- `created_at`: Order creation timestamp
- `updated_at`: Last modification timestamp

---

### Table: `admin_users`
Stores administrator credentials.

```sql
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Default Admin:**
- Email: `admin@tempsense.com`
- Password: `admin123` (hashed in database)

---

## ✨ CREATE Operations

### 1. User Registration
**File**: `api/register.php`  
**Method**: POST  
**Purpose**: Create new user accounts

**Request Format:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "company": "Tech Corp",
    "password": "securepass123"
}
```

**Process Flow:**
1. Validate all required fields are present
2. Sanitize input data to prevent XSS attacks
3. Validate email format
4. Check password length (minimum 6 characters)
5. Check if email already exists in database
6. Hash password using `password_hash()` (bcrypt)
7. Insert new user with status = 'pending'
8. Return success response with user ID

**SQL Query:**
```sql
INSERT INTO users (name, email, company, password, status) 
VALUES (?, ?, ?, ?, 'pending')
```

**Success Response:**
```json
{
    "status": "success",
    "message": "Registration Submitted Successfully!...",
    "data": {
        "userId": 123
    }
}
```

**Error Responses:**
- Missing fields: `"All fields are required!"`
- Invalid email: `"Invalid email format!"`
- Short password: `"Password must be at least 6 characters long!"`
- Duplicate email: `"Email already registered!..."`

**Security Features:**
- ✅ Password hashing (bcrypt)
- ✅ Input sanitization
- ✅ Email validation
- ✅ SQL injection prevention (prepared statements)

---

### 2. Place Order
**File**: `api/place-order.php`  
**Method**: POST  
**Purpose**: Create new product orders

**Request Format:**
```json
{
    "userId": 123,
    "userName": "John Doe",
    "product": "TempSense Pro",
    "quantity": 5,
    "notes": "Urgent delivery needed"
}
```

**Process Flow:**
1. Validate all required fields
2. Sanitize input data
3. Verify user exists and is approved
4. Generate unique order ID (ORD-timestamp-random)
5. Insert new order with status = 'pending'
6. Return success response with order ID

**SQL Queries:**
```sql
-- Verify user
SELECT id, status FROM users WHERE id = ?

-- Insert order
INSERT INTO orders (order_id, user_id, user_name, product, quantity, notes, status) 
VALUES (?, ?, ?, ?, ?, ?, 'pending')
```

**Success Response:**
```json
{
    "status": "success",
    "message": "Order Placed Successfully! Order ID: ORD-1234567890...",
    "data": {
        "orderId": "ORD-1234567890",
        "insertId": 456
    }
}
```

**Error Responses:**
- Missing fields: `"All required fields must be filled!"`
- Invalid quantity: `"Please enter a valid quantity!"`
- User not found: `"User not found!"`
- Unapproved user: `"Your account must be approved before placing orders!"`

---

## 📖 READ Operations

### 3. User Login
**File**: `api/login.php`  
**Method**: POST  
**Purpose**: Authenticate users and retrieve account data

**Request Format:**
```json
{
    "email": "john@example.com",
    "password": "securepass123"
}
```

**Process Flow:**
1. Validate email and password are provided
2. Sanitize email input
3. Validate email format
4. Query database for user by email
5. Verify password using `password_verify()`
6. Check account status
7. Return user data (excluding password)

**SQL Query:**
```sql
SELECT id, name, email, company, password, status 
FROM users 
WHERE email = ?
```

**Success Response:**
```json
{
    "status": "success",
    "message": "Login Successful! Redirecting...",
    "data": {
        "user": {
            "id": 123,
            "name": "John Doe",
            "email": "john@example.com",
            "company": "Tech Corp",
            "status": "approved"
        }
    }
}
```

**Error Responses:**
- Missing credentials: `"Please enter both email and password!"`
- Invalid credentials: `"Invalid email or password!..."`
- Pending account: `"Your account is pending admin approval..."`
- Rejected account: `"Your account registration was rejected..."`

**Security Features:**
- ✅ Password verification (bcrypt)
- ✅ Password never returned in response
- ✅ Account status checking

---

### 4. Admin Login
**File**: `api/admin-login.php`  
**Method**: POST  
**Purpose**: Authenticate administrators

**Request Format:**
```json
{
    "email": "admin@tempsense.com",
    "password": "admin123"
}
```

**Process Flow:**
1. Validate email and password
2. Query admin_users table
3. Verify password
4. Return admin data

**SQL Query:**
```sql
SELECT id, email, password 
FROM admin_users 
WHERE email = ?
```

**Success Response:**
```json
{
    "status": "success",
    "message": "Admin Login Successful!...",
    "data": {
        "admin": {
            "role": "admin",
            "email": "admin@tempsense.com"
        }
    }
}
```

---

### 5. Get User Orders
**File**: `api/get-user-orders.php`  
**Method**: GET  
**Purpose**: Retrieve all orders for a specific user

**Request Format:**
```
GET api/get-user-orders.php?userId=123
```

**Process Flow:**
1. Validate userId parameter
2. Query orders table for user's orders
3. Sort by creation date (newest first)
4. Return array of orders

**SQL Query:**
```sql
SELECT id, order_id, user_id, user_name, product, quantity, notes, status, created_at 
FROM orders 
WHERE user_id = ? 
ORDER BY created_at DESC
```

**Success Response:**
```json
{
    "status": "success",
    "message": "Orders retrieved successfully",
    "data": {
        "orders": [
            {
                "id": 1,
                "order_id": "ORD-1234567890",
                "user_id": 123,
                "user_name": "John Doe",
                "product": "TempSense Pro",
                "quantity": 5,
                "notes": "Urgent",
                "status": "pending",
                "created_at": "2024-02-09 10:30:00"
            }
        ],
        "count": 1
    }
}
```

---

### 6. Get Admin Dashboard Data
**File**: `api/get-admin-data.php`  
**Method**: GET  
**Purpose**: Retrieve comprehensive data for admin dashboard

**Request Format:**
```
GET api/get-admin-data.php
```

**Process Flow:**
1. Query all users from database
2. Query all orders from database
3. Calculate statistics (counts by status)
4. Return comprehensive data object

**SQL Queries:**
```sql
-- Get all users
SELECT id, name, email, company, status, registered_at 
FROM users 
ORDER BY registered_at DESC

-- Get all orders
SELECT id, order_id, user_id, user_name, product, quantity, notes, status, created_at 
FROM orders 
ORDER BY created_at DESC
```

**Success Response:**
```json
{
    "status": "success",
    "message": "Admin dashboard data retrieved successfully",
    "data": {
        "users": [...],
        "orders": [...],
        "stats": {
            "totalUsers": 10,
            "totalOrders": 25,
            "pendingUsers": 3,
            "pendingOrders": 5,
            "approvedUsers": 6,
            "approvedOrders": 18,
            "rejectedUsers": 1,
            "rejectedOrders": 2
        }
    }
}
```

---

## ✏️ UPDATE Operations

### 7. Update User Status
**File**: `api/update-user-status.php`  
**Method**: POST  
**Purpose**: Approve or reject user registrations

**Request Format:**
```json
{
    "userId": 123,
    "status": "approved"
}
```

**Valid Status Values:**
- `"approved"` - Allow user to login
- `"rejected"` - Deny user access
- `"pending"` - Reset to pending state

**Process Flow:**
1. Validate userId and status
2. Verify status is valid (approved/rejected/pending)
3. Check if user exists
4. Update user status in database
5. Return success message

**SQL Queries:**
```sql
-- Check user exists
SELECT id, name FROM users WHERE id = ?

-- Update status
UPDATE users SET status = ? WHERE id = ?
```

**Success Response:**
```json
{
    "status": "success",
    "message": "User 'John Doe' has been approved successfully!",
    "data": {
        "userId": 123,
        "newStatus": "approved"
    }
}
```

**Error Responses:**
- Missing data: `"User ID and status are required!"`
- Invalid status: `"Invalid status! Must be approved, rejected, or pending."`
- User not found: `"User not found!"`

---

### 8. Update Order Status
**File**: `api/update-order-status.php`  
**Method**: POST  
**Purpose**: Approve or reject orders

**Request Format:**
```json
{
    "orderId": "ORD-1234567890",
    "status": "approved"
}
```

**Valid Status Values:**
- `"approved"` - Approve the order
- `"rejected"` - Reject the order
- `"pending"` - Reset to pending state

**Process Flow:**
1. Validate orderId and status
2. Verify status is valid
3. Check if order exists
4. Update order status in database
5. Return success message

**SQL Queries:**
```sql
-- Check order exists
SELECT id, order_id, user_name, product FROM orders WHERE order_id = ?

-- Update status
UPDATE orders SET status = ? WHERE order_id = ?
```

**Success Response:**
```json
{
    "status": "success",
    "message": "Order ORD-1234567890 has been approved successfully!",
    "data": {
        "orderId": "ORD-1234567890",
        "newStatus": "approved"
    }
}
```

---

## 🗑️ DELETE Operations

### 9. Delete User
**File**: `api/delete-user.php`  
**Method**: POST or DELETE  
**Purpose**: Remove user accounts and associated orders

**Request Format:**
```json
{
    "userId": 123
}
```

**Process Flow:**
1. Validate userId
2. Check if user exists and get user info
3. Delete user from database
4. CASCADE automatically deletes associated orders
5. Return success message

**SQL Queries:**
```sql
-- Check user exists
SELECT id, name, email FROM users WHERE id = ?

-- Delete user (CASCADE deletes orders)
DELETE FROM users WHERE id = ?
```

**Success Response:**
```json
{
    "status": "success",
    "message": "User 'John Doe' (john@example.com) and all associated orders have been deleted successfully.",
    "data": {
        "userId": 123,
        "deletedUser": "John Doe"
    }
}
```

**Important Notes:**
- ⚠️ This operation is irreversible
- ⚠️ All user's orders are also deleted (CASCADE)
- ⚠️ Use with caution in production

---

### 10. Delete Order
**File**: `api/delete-order.php`  
**Method**: POST or DELETE  
**Purpose**: Remove individual orders

**Request Format:**
```json
{
    "orderId": "ORD-1234567890"
}
```

**Process Flow:**
1. Validate orderId
2. Check if order exists and get order info
3. Delete order from database
4. Return success message

**SQL Queries:**
```sql
-- Check order exists
SELECT id, order_id, user_name, product FROM orders WHERE order_id = ?

-- Delete order
DELETE FROM orders WHERE order_id = ?
```

**Success Response:**
```json
{
    "status": "success",
    "message": "Order ORD-1234567890 for TempSense Pro has been deleted successfully.",
    "data": {
        "orderId": "ORD-1234567890",
        "deletedOrder": "ORD-1234567890"
    }
}
```

**Important Notes:**
- ⚠️ This operation is irreversible
- ✅ Does not affect the associated user account

---

## 🔗 API Endpoints Summary

| Operation | Method | Endpoint | Purpose |
|-----------|--------|----------|---------|
| **CREATE** |
| Register User | POST | `api/register.php` | Create new user account |
| Place Order | POST | `api/place-order.php` | Create new order |
| **READ** |
| User Login | POST | `api/login.php` | Authenticate user |
| Admin Login | POST | `api/admin-login.php` | Authenticate admin |
| Get User Orders | GET | `api/get-user-orders.php?userId={id}` | Retrieve user's orders |
| Get Admin Data | GET | `api/get-admin-data.php` | Retrieve all dashboard data |
| **UPDATE** |
| Update User Status | POST | `api/update-user-status.php` | Approve/reject users |
| Update Order Status | POST | `api/update-order-status.php` | Approve/reject orders |
| **DELETE** |
| Delete User | POST/DELETE | `api/delete-user.php` | Remove user account |
| Delete Order | POST/DELETE | `api/delete-order.php` | Remove order |

---

## 🔒 Security Features

All API endpoints implement these security measures:

1. **SQL Injection Prevention**
   - Prepared statements with parameter binding
   - Never directly concatenate user input into queries

2. **Password Security**
   - Bcrypt hashing (PASSWORD_DEFAULT)
   - Passwords never stored in plain text
   - Passwords never returned in API responses

3. **Input Validation**
   - Required fields checking
   - Data type validation
   - Format validation (email, etc.)

4. **Input Sanitization**
   - HTML special characters escaping
   - Trim whitespace
   - Strip slashes

5. **CORS Headers**
   - Cross-Origin Resource Sharing enabled
   - Proper HTTP methods specified

6. **Error Handling**
   - Try-catch blocks for database operations
   - Graceful error messages
   - No sensitive data in error responses

---

## 📝 Testing CRUD Operations

### Using Browser Console

```javascript
// CREATE - Register User
fetch('http://localhost/tempsense/api/register.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
        name: 'Test User',
        email: 'test@example.com',
        company: 'Test Co',
        password: 'test123'
    })
}).then(r => r.json()).then(d => console.log(d));

// READ - Get User Orders
fetch('http://localhost/tempsense/api/get-user-orders.php?userId=1')
    .then(r => r.json())
    .then(d => console.log(d));

// UPDATE - Approve User
fetch('http://localhost/tempsense/api/update-user-status.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({userId: 1, status: 'approved'})
}).then(r => r.json()).then(d => console.log(d));

// DELETE - Delete Order
fetch('http://localhost/tempsense/api/delete-order.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({orderId: 'ORD-1234567890'})
}).then(r => r.json()).then(d => console.log(d));
```

---

## 🎓 Key Learning Outcomes

This project demonstrates:

✅ **CREATE**: User registration and order placement  
✅ **READ**: User authentication and data retrieval  
✅ **UPDATE**: Status management for users and orders  
✅ **DELETE**: Data removal with CASCADE constraints  

✅ **Database Design**: Proper schema with foreign keys  
✅ **Security**: Password hashing, SQL injection prevention  
✅ **API Design**: RESTful endpoints with JSON responses  
✅ **Error Handling**: Validation and error messages  
✅ **PHP & MySQL**: Server-side programming with database

---

**Complete CRUD Implementation ✓**
