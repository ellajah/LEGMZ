# TempSense Website

Advanced temperature monitoring solutions platform with user and admin portals.

## 📁 Project Structure

```
tempsense/
├── index.html      # Main HTML file
├── styles.css      # All CSS styles
├── script.js       # All JavaScript functionality
└── README.md       # This file
```

## 🚀 Getting Started

1. **Extract the ZIP file** to your desired location
2. **Open `index.html`** in your web browser (double-click or right-click → Open with → Browser)
3. The website is ready to use!

## 📖 How to Use

### User Registration & Login

1. Click **"Get Started"** or navigate to **"User Login"** → **"Register"**
2. Fill in your details:
   - Full Name
   - Email
   - Company
   - Password (minimum 6 characters)
3. Click **"Register"**
4. You'll see a success message that your account is pending admin approval
5. **Important:** You cannot log in until an admin approves your account

### Admin Login

1. Navigate to **"Admin Login"**
2. Use the default credentials:
   - **Email:** `admin@tempsense.com`
   - **Password:** `admin123`
3. Click **"Admin Sign In"**

### Admin Dashboard Features

- **Approve/Reject User Registrations:** Review pending user accounts and approve or reject them
- **Approve/Reject Orders:** Manage all incoming orders
- **View Statistics:** See real-time stats for pending users, orders, and totals
- **View All Users:** See complete list of all registered users with their status
- **View All Orders:** Track all orders with their current status

### User Dashboard Features

After your account is approved by an admin:

1. Log in with your registered credentials
2. **Place Orders:**
   - Select a product (TempSense Pro, Enterprise, or Industrial)
   - Enter quantity
   - Add optional notes
   - Submit order
3. **View Your Orders:** See all your orders and their status (Pending, Approved, or Rejected)

## 🔐 Default Admin Credentials

- **Email:** admin@tempsense.com
- **Password:** admin123

## 💾 Data Storage

All data is stored in your browser's **localStorage**, including:
- User accounts
- Orders
- Login sessions

**Note:** Clearing your browser data will reset all information.

## ✨ Features

### User Portal
- User registration with admin approval workflow
- Secure login system
- Order placement system
- Order history tracking
- Real-time status updates

### Admin Portal
- User registration approval/rejection
- Order approval/rejection
- Real-time statistics dashboard
- Complete user management
- Complete order management

### Design Features
- Modern, tech-forward design
- Smooth animations and transitions
- Fully responsive layout
- Professional Orbitron + Work Sans font combination
- Animated background patterns

## 🛠️ Technical Details

- **Pure HTML/CSS/JavaScript** - No frameworks required
- **localStorage** for data persistence
- **Responsive design** - Works on desktop, tablet, and mobile
- **Modern ES5 JavaScript** for maximum compatibility

## 📝 Workflow Example

1. **New User:** John registers → Account status: Pending
2. **Admin:** Logs in, sees John's pending registration, clicks "Approve"
3. **John:** Can now log in with his credentials
4. **John:** Places an order for 10 TempSense Pro units → Order status: Pending
5. **Admin:** Reviews the order, clicks "Approve" → Order status: Approved
6. **John:** Sees his order is now approved in his dashboard

## 🎨 Customization

You can easily customize the website by editing:

- **styles.css** - Change colors, fonts, layouts
- **script.js** - Modify functionality and logic
- **index.html** - Update content and structure

### Color Variables (in styles.css)

```css
:root {
    --primary: #0a4d68;
    --secondary: #088395;
    --accent: #05bfdb;
    --dark: #001524;
    --light: #f0f9ff;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
}
```

## 📱 Browser Compatibility

Works on all modern browsers:
- Chrome
- Firefox
- Safari
- Edge

## 🔒 Security Note

This is a demonstration website that stores data locally in the browser. For production use, you would need to:
- Implement proper backend authentication
- Use a real database
- Add password hashing
- Implement HTTPS
- Add CSRF protection
- Add session management

## 📄 License

This project is provided as-is for demonstration purposes.

---

**Developed for TempSense** - Advanced Temperature Monitoring Solutions
