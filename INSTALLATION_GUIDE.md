# TempSense - Installation & Setup Guide
## Web Programming Final Project - PHP & MySQL Implementation

---

## 📋 Table of Contents
1. [Requirements](#requirements)
2. [Installation Steps](#installation-steps)
3. [Database Setup](#database-setup)
4. [Configuration](#configuration)
5. [Testing](#testing)
6. [CRUD Operations Overview](#crud-operations-overview)
7. [Troubleshooting](#troubleshooting)

---

## 🔧 Requirements

Before you begin, make sure you have:

- **XAMPP** (recommended) or **WAMP/MAMP/LAMP**
  - PHP 7.4 or higher
  - MySQL 5.7 or higher
  - Apache Web Server
- **Web Browser** (Chrome, Firefox, Edge, Safari)
- **Text Editor** (VS Code, Sublime Text, Notepad++)

---

## 📦 Installation Steps

### Step 1: Download and Install XAMPP

1. Download XAMPP from: https://www.apachefriends.org/
2. Install XAMPP to your computer (e.g., `C:\xampp` on Windows)
3. Launch **XAMPP Control Panel**

### Step 2: Start Required Services

1. In XAMPP Control Panel, start:
   - ✅ **Apache** (Web Server)
   - ✅ **MySQL** (Database Server)
2. Ensure both services show "Running" status

### Step 3: Extract Project Files

1. Extract the TempSense project folder
2. Copy the entire `tempsense` folder to:
   - **Windows**: `C:\xampp\htdocs\tempsense`
   - **Mac**: `/Applications/XAMPP/htdocs/tempsense`
   - **Linux**: `/opt/lampp/htdocs/tempsense`

**Your folder structure should look like this:**
```
htdocs/
└── tempsense/
    ├── api/
    │   ├── register.php
    │   ├── login.php
    │   ├── admin-login.php
    │   ├── place-order.php
    │   ├── get-user-orders.php
    │   ├── get-admin-data.php
    │   ├── update-user-status.php
    │   ├── update-order-status.php
    │   ├── delete-user.php
    │   └── delete-order.php
    ├── config.php
    ├── database.sql
    ├── index.html
    ├── script-updated.js
    ├── styles.css
    └── README.md
```

---

## 🗄️ Database Setup

### Method 1: Using phpMyAdmin (Recommended)

1. Open your web browser and go to: **http://localhost/phpmyadmin**
2. Click on **"New"** in the left sidebar
3. Enter database name: **tempsense_db**
4. Click **"Create"**
5. Click on the newly created **tempsense_db** database
6. Click on the **"Import"** tab
7. Click **"Choose File"** and select: `tempsense/database.sql`
8. Click **"Go"** at the bottom
9. ✅ You should see "Import has been successfully finished"

### Method 2: Using MySQL Command Line

1. Open Command Prompt/Terminal
2. Navigate to MySQL bin folder:
   ```bash
   cd C:\xampp\mysql\bin
   ```
3. Login to MySQL:
   ```bash
   mysql -u root -p
   ```
   (Press Enter if no password is set)
4. Run the SQL file:
   ```sql
   source C:/xampp/htdocs/tempsense/database.sql
   ```
5. Verify the database:
   ```sql
   SHOW DATABASES;
   USE tempsense_db;
   SHOW TABLES;
   ```

### Verify Database Tables

After import, you should have these tables:
- ✅ `users` - Stores user accounts
- ✅ `orders` - Stores customer orders
- ✅ `admin_users` - Stores admin credentials

---

## ⚙️ Configuration

### Step 1: Update Database Configuration

Open `config.php` and update these settings if needed:

```php
define('DB_HOST', 'localhost');      // Usually 'localhost'
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASS', '');               // Your MySQL password (empty by default)
define('DB_NAME', 'tempsense_db');   // Database name
```

**💡 Common Settings:**
- **XAMPP**: username=`root`, password=`` (empty)
- **WAMP**: username=`root`, password=`` (empty)
- **MAMP**: username=`root`, password=`root`

### Step 2: Update JavaScript API URL

Open `index.html` and replace the script tag:

**CHANGE FROM:**
```html
<script src="script.js"></script>
```

**CHANGE TO:**
```html
<script src="script-updated.js"></script>
```

This ensures the website uses the PHP backend instead of localStorage.

---

## 🧪 Testing

### Access the Website

1. Open your web browser
2. Go to: **http://localhost/tempsense**
3. You should see the TempSense landing page

### Test User Registration (CREATE)

1. Click **"Get Started"** or **"User Login"** → **"Register"**
2. Fill in the form:
   - Name: John Doe
   - Email: john@test.com
   - Company: Test Corp
   - Password: test123
3. Click **"Register"**
4. ✅ You should see: "Registration Submitted Successfully!"

### Test Admin Login (READ)

1. Click **"Admin Login"**
2. Use these credentials:
   - Email: `admin@tempsense.com`
   - Password: `admin123`
3. Click **"Admin Sign In"**
4. ✅ You should be redirected to the Admin Dashboard

### Test User Approval (UPDATE)

1. In Admin Dashboard, find "Pending User Registrations"
2. Find the user you just created (John Doe)
3. Click **"Approve"**
4. ✅ User status should change to "APPROVED"

### Test User Login (READ)

1. Logout from Admin Dashboard
2. Click **"User Login"**
3. Login with:
   - Email: john@test.com
   - Password: test123
4. ✅ You should be redirected to User Dashboard

### Test Place Order (CREATE)

1. In User Dashboard, fill in "Place New Order" form:
   - Product: TempSense Pro
   - Quantity: 5
   - Notes: Test order
2. Click **"Submit Order"**
3. ✅ You should see: "Order Placed Successfully!"

### Test Order Approval (UPDATE)

1. Login as Admin
2. In Admin Dashboard, find "Pending Orders"
3. Click **"Approve"** on the test order
4. ✅ Order status should change to "APPROVED"

### Test DELETE Operations (Bonus)

**To test delete operations, use an API testing tool like:**
- Postman
- Thunder Client (VS Code extension)
- Browser console with fetch()

**Example - Delete Order:**
```javascript
fetch('http://localhost/tempsense/api/delete-order.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({orderId: 'ORD-1234567890'})
})
.then(res => res.json())
.then(data => console.log(data));
```

---

## 📊 CRUD Operations Overview

### CREATE Operations
✅ **User Registration** - `api/register.php`
- Creates new user accounts in the database
- Hashes passwords for security
- Sets initial status as 'pending'

✅ **Place Order** - `api/place-order.php`
- Creates new orders in the database
- Links orders to user accounts
- Generates unique order IDs

### READ Operations
✅ **User Login** - `api/login.php`
- Authenticates users against database
- Verifies passwords
- Returns user data

✅ **Admin Login** - `api/admin-login.php`
- Authenticates admin users
- Separate admin credentials table

✅ **Get User Orders** - `api/get-user-orders.php`
- Retrieves all orders for a specific user
- Sorted by date (newest first)

✅ **Get Admin Data** - `api/get-admin-data.php`
- Retrieves all users and orders
- Calculates statistics
- Returns comprehensive dashboard data

### UPDATE Operations
✅ **Update User Status** - `api/update-user-status.php`
- Approve/Reject user registrations
- Changes user status in database

✅ **Update Order Status** - `api/update-order-status.php`
- Approve/Reject orders
- Changes order status in database

### DELETE Operations
✅ **Delete User** - `api/delete-user.php`
- Removes user from database
- CASCADE deletes associated orders

✅ **Delete Order** - `api/delete-order.php`
- Removes order from database

---

## 🔍 Troubleshooting

### Problem: "Database connection failed"

**Solution:**
1. Check if MySQL is running in XAMPP
2. Verify database credentials in `config.php`
3. Make sure `tempsense_db` database exists
4. Check MySQL error logs

### Problem: "404 Not Found" errors

**Solution:**
1. Verify Apache is running in XAMPP
2. Check project is in correct folder: `htdocs/tempsense`
3. Access via: `http://localhost/tempsense` (not file:// protocol)

### Problem: "Headers already sent" error

**Solution:**
1. Ensure no whitespace before `<?php` tags
2. Save PHP files with UTF-8 without BOM encoding
3. Check for echo/print statements before header() calls

### Problem: API calls not working

**Solution:**
1. Open browser console (F12) → Network tab
2. Check for CORS errors
3. Verify API file paths are correct
4. Check PHP error logs in XAMPP

### Problem: Admin password not working

**Solution:**
The admin password is hashed in the database. To reset:

1. Go to phpMyAdmin → `tempsense_db` → `admin_users`
2. Click "Edit" on the admin row
3. Change password field to:
   ```
   $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
   ```
4. This sets the password back to: `admin123`

### Getting Help

If you encounter issues:
1. Check XAMPP error logs: `xampp/apache/logs/error.log`
2. Check browser console for JavaScript errors
3. Enable error reporting in `config.php` (already enabled)
4. Verify all files are uploaded correctly

---

## 🎯 Next Steps

1. ✅ Test all CRUD operations
2. ✅ Document your code
3. ✅ Take screenshots of functionality
4. ✅ Prepare project presentation
5. ✅ Create project documentation

---

## 📝 Important Notes

- **Security**: This is a demonstration project. For production:
  - Use environment variables for database credentials
  - Implement proper session management
  - Add CSRF protection
  - Use HTTPS
  - Add input validation and sanitization
  - Implement rate limiting

- **Default Credentials**:
  - Admin Email: `admin@tempsense.com`
  - Admin Password: `admin123`

- **Data Storage**:
  - All data is now stored in MySQL database
  - No longer uses browser localStorage
  - Data persists across browser sessions

---

**Good luck with your Web Programming Final Project! 🚀**
