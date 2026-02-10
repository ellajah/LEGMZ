# 🚀 TempSense - Quick Start Guide

## Web Programming Final Project - PHP & MySQL CRUD Implementation

---

## ✅ What's Included

Your project now has **COMPLETE CRUD FUNCTIONALITY**:

| CRUD | Operation | File | Description |
|------|-----------|------|-------------|
| **C** | User Registration | `api/register.php` | Create new user accounts |
| **C** | Place Order | `api/place-order.php` | Create new orders |
| **R** | User Login | `api/login.php` | Read/authenticate users |
| **R** | Admin Login | `api/admin-login.php` | Read/authenticate admins |
| **R** | Get User Orders | `api/get-user-orders.php` | Read user's orders |
| **R** | Get Admin Data | `api/get-admin-data.php` | Read all dashboard data |
| **U** | Approve/Reject User | `api/update-user-status.php` | Update user status |
| **U** | Approve/Reject Order | `api/update-order-status.php` | Update order status |
| **D** | Delete User | `api/delete-user.php` | Delete user account |
| **D** | Delete Order | `api/delete-order.php` | Delete order |

**✓ All requirements met!**

---

## 📁 Project Structure

```
tempsense/
├── api/                          # PHP API Files (CRUD Operations)
│   ├── register.php              # CREATE - User registration
│   ├── place-order.php           # CREATE - Place order
│   ├── login.php                 # READ - User login
│   ├── admin-login.php           # READ - Admin login
│   ├── get-user-orders.php       # READ - Get user orders
│   ├── get-admin-data.php        # READ - Get admin dashboard data
│   ├── update-user-status.php    # UPDATE - Approve/reject users
│   ├── update-order-status.php   # UPDATE - Approve/reject orders
│   ├── delete-user.php           # DELETE - Delete user
│   └── delete-order.php          # DELETE - Delete order
├── config.php                    # Database configuration
├── database.sql                  # MySQL database schema
├── index.html                    # Frontend HTML
├── script-updated.js             # Updated JavaScript (uses PHP APIs)
├── script.js                     # Original JavaScript (uses localStorage)
├── styles.css                    # CSS styles
├── INSTALLATION_GUIDE.md         # Detailed setup instructions
├── CRUD_DOCUMENTATION.md         # Complete CRUD documentation
└── README.md                     # Original README
```

---

## ⚡ 5-Minute Setup

### Step 1: Install XAMPP
Download from: https://www.apachefriends.org/

### Step 2: Start Services
Open XAMPP Control Panel and start:
- ✅ Apache
- ✅ MySQL

### Step 3: Copy Files
Extract and copy the `tempsense` folder to:
- Windows: `C:\xampp\htdocs\tempsense`
- Mac: `/Applications/XAMPP/htdocs/tempsense`

### Step 4: Import Database
1. Go to: http://localhost/phpmyadmin
2. Create database: `tempsense_db`
3. Import file: `tempsense/database.sql`

### Step 5: Update Script Reference
Edit `index.html` line 294:

**Change:**
```html
<script src="script.js"></script>
```

**To:**
```html
<script src="script-updated.js"></script>
```

### Step 6: Access Website
Open browser: **http://localhost/tempsense**

**✓ Done! You're ready to test!**

---

## 🧪 Quick Test Checklist

### ✅ Test CREATE Operations

**1. Register New User:**
- Go to: User Login → Register
- Fill form and submit
- ✓ Check database: `users` table

**2. Place Order:**
- Login as user (after admin approval)
- Fill order form and submit
- ✓ Check database: `orders` table

### ✅ Test READ Operations

**3. User Login:**
- Email: (your registered email)
- Password: (your password)
- ✓ Should redirect to User Dashboard

**4. Admin Login:**
- Email: `admin@tempsense.com`
- Password: `admin123`
- ✓ Should redirect to Admin Dashboard

**5. View Data:**
- Check User Dashboard → My Orders
- Check Admin Dashboard → All tables
- ✓ Data should load from database

### ✅ Test UPDATE Operations

**6. Approve User:**
- Admin Dashboard → Pending Users
- Click "Approve" button
- ✓ Check database: status = 'approved'

**7. Approve Order:**
- Admin Dashboard → Pending Orders
- Click "Approve" button
- ✓ Check database: status = 'approved'

### ✅ Test DELETE Operations

**8. Delete Operations (via API):**

Open browser console (F12) and run:

```javascript
// Delete an order
fetch('http://localhost/tempsense/api/delete-order.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({orderId: 'ORD-1234567890'})
}).then(r => r.json()).then(d => console.log(d));

// Delete a user
fetch('http://localhost/tempsense/api/delete-user.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({userId: 1})
}).then(r => r.json()).then(d => console.log(d));
```

✓ Check database to verify deletion

---

## 🗄️ Database Tables

### Users Table
```sql
id | name | email | company | password | status | registered_at
```

### Orders Table
```sql
id | order_id | user_id | user_name | product | quantity | notes | status | created_at
```

### Admin Users Table
```sql
id | email | password | created_at
```

---

## 🔑 Default Credentials

**Admin Account:**
- Email: `admin@tempsense.com`
- Password: `admin123`

---

## 📊 CRUD Operations Summary

### CREATE (Insert New Records)
1. **Register User** → INSERT INTO users
2. **Place Order** → INSERT INTO orders

### READ (Retrieve Records)
1. **User Login** → SELECT FROM users
2. **Admin Login** → SELECT FROM admin_users
3. **Get Orders** → SELECT FROM orders
4. **Get Dashboard Data** → SELECT FROM users & orders

### UPDATE (Modify Records)
1. **Approve User** → UPDATE users SET status
2. **Reject User** → UPDATE users SET status
3. **Approve Order** → UPDATE orders SET status
4. **Reject Order** → UPDATE orders SET status

### DELETE (Remove Records)
1. **Delete User** → DELETE FROM users (CASCADE deletes orders)
2. **Delete Order** → DELETE FROM orders

---

## 🎯 Features Implemented

✅ **User Registration** with admin approval workflow  
✅ **Secure Login** system with password hashing  
✅ **Order Management** system  
✅ **Admin Dashboard** with statistics  
✅ **Status Management** (Approve/Reject)  
✅ **Data Persistence** in MySQL database  
✅ **RESTful API** architecture  
✅ **SQL Injection Prevention** (prepared statements)  
✅ **Input Validation** and sanitization  
✅ **Error Handling** with user-friendly messages  

---

## 📝 Important Files

### Configuration
- `config.php` - Database connection settings

### Database
- `database.sql` - Complete database schema

### API Files (All in `api/` folder)
- `register.php` - User registration (CREATE)
- `login.php` - User authentication (READ)
- `admin-login.php` - Admin authentication (READ)
- `place-order.php` - Create orders (CREATE)
- `get-user-orders.php` - Retrieve orders (READ)
- `get-admin-data.php` - Dashboard data (READ)
- `update-user-status.php` - Modify user status (UPDATE)
- `update-order-status.php` - Modify order status (UPDATE)
- `delete-user.php` - Remove users (DELETE)
- `delete-order.php` - Remove orders (DELETE)

### Frontend
- `index.html` - Main HTML file
- `script-updated.js` - JavaScript with PHP integration
- `styles.css` - Styling

### Documentation
- `INSTALLATION_GUIDE.md` - Detailed setup guide
- `CRUD_DOCUMENTATION.md` - Complete CRUD operations guide
- `QUICK_START.md` - This file

---

## 🔍 Troubleshooting

### "Database connection failed"
→ Check MySQL is running in XAMPP  
→ Verify credentials in `config.php`

### "404 Not Found"
→ Check Apache is running  
→ Access via `http://localhost/tempsense` not `file://`

### "Headers already sent"
→ No whitespace before `<?php` tags  
→ Save files as UTF-8 without BOM

### API not working
→ Check browser console (F12) for errors  
→ Verify file paths are correct

---

## 📸 Documentation Tips

For your project presentation:

1. **Take Screenshots:**
   - Database tables in phpMyAdmin
   - Each CRUD operation in action
   - API responses in browser console
   - Admin dashboard
   - User dashboard

2. **Record Evidence:**
   - Before/after database states
   - SQL queries being executed
   - Form submissions
   - Success/error messages

3. **Code Documentation:**
   - Comment your PHP code
   - Explain each CRUD operation
   - Show database relationships

---

## 🎓 Learning Outcomes Checklist

✅ HTML - Content structure  
✅ CSS - Layout and design  
✅ JavaScript - Client-side interactivity  
✅ PHP - Server-side logic  
✅ MySQL - Database management  
✅ CRUD - All operations implemented  
✅ API Design - RESTful endpoints  
✅ Security - Password hashing, SQL injection prevention  
✅ Form Validation - Client & server-side  
✅ Error Handling - User-friendly messages  

---

## 📞 Need Help?

1. Check `INSTALLATION_GUIDE.md` for detailed setup
2. Check `CRUD_DOCUMENTATION.md` for API details
3. Check XAMPP error logs
4. Check browser console for JavaScript errors
5. Verify database connection in phpMyAdmin

---

## ✅ Final Checklist

Before submission:

- [ ] Database imported successfully
- [ ] All PHP files uploaded to correct location
- [ ] `script-updated.js` referenced in index.html
- [ ] Admin login works
- [ ] User registration works
- [ ] User login works (after approval)
- [ ] Order placement works
- [ ] Admin can approve/reject users
- [ ] Admin can approve/reject orders
- [ ] All data shows in tables
- [ ] Screenshots taken
- [ ] Code documented
- [ ] Project tested thoroughly

---

## 🎉 You're All Set!

Your project now has:
- ✅ Full CRUD implementation
- ✅ PHP backend
- ✅ MySQL database
- ✅ Professional documentation
- ✅ All requirements met

**Good luck with your Web Programming Final Project!** 🚀

---

**Questions? Check the detailed documentation files!**
