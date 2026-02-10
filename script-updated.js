// TempSense - Updated with PHP/MySQL Backend
// This file now uses PHP APIs instead of localStorage

// API Base URL - Change this to match your server configuration
const API_URL = 'api/';

// Global variables
let currentUser = null;

// Utility function to make API calls
async function apiCall(endpoint, method = 'GET', data = null) {
    try {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            }
        };

        if (data && (method === 'POST' || method === 'PUT' || method === 'DELETE')) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(API_URL + endpoint, options);
        const result = await response.json();
        
        return result;
    } catch (error) {
        console.error('API Error:', error);
        return {
            status: 'error',
            message: 'Network error! Please check your connection and try again.'
        };
    }
}

// Initialize application
function initializeApp() {
    // Check if user is logged in (using sessionStorage for session management)
    const storedUser = sessionStorage.getItem('currentUser');
    if (storedUser) {
        currentUser = JSON.parse(storedUser);
        if (currentUser.role === 'admin') {
            showPage('admin-dashboard');
        } else {
            showPage('user-dashboard');
        }
    }
}

// Show page function
function showPage(pageId) {
    document.querySelectorAll('.page').forEach(page => {
        page.classList.remove('active');
    });
    
    const targetPage = document.getElementById(pageId);
    if (targetPage) {
        targetPage.classList.add('active');
        
        if (pageId === 'user-dashboard') {
            loadUserDashboard();
        } else if (pageId === 'admin-dashboard') {
            loadAdminDashboard();
        }
    }
}

// Show alert function
function showAlert(elementId, message, type) {
    const alertDiv = document.getElementById(elementId);
    if (alertDiv) {
        alertDiv.innerHTML = '<div class="alert alert-' + type + '">' + message + '</div>';
        setTimeout(function() {
            alertDiv.innerHTML = '';
        }, 8000);
    }
}

// User Registration Handler
async function handleUserRegister() {
    const name = document.getElementById('reg-name').value.trim();
    const email = document.getElementById('reg-email').value.trim();
    const company = document.getElementById('reg-company').value.trim();
    const password = document.getElementById('reg-password').value;

    if (!name || !email || !company || !password) {
        showAlert('register-alert', '❌ Please fill in all fields!', 'error');
        return;
    }

    if (password.length < 6) {
        showAlert('register-alert', '❌ Password must be at least 6 characters long!', 'error');
        return;
    }

    // Call registration API
    const result = await apiCall('register.php', 'POST', {
        name: name,
        email: email,
        company: company,
        password: password
    });

    if (result.status === 'success') {
        showAlert('register-alert', '✅ ' + result.message, 'success');
        document.getElementById('registerForm').reset();
    } else {
        showAlert('register-alert', '❌ ' + result.message, 'error');
    }
}

// User Login Handler
async function handleUserLogin() {
    const email = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value;

    if (!email || !password) {
        showAlert('login-alert', '❌ Please enter both email and password!', 'error');
        return;
    }

    // Call login API
    const result = await apiCall('login.php', 'POST', {
        email: email,
        password: password
    });

    if (result.status === 'success') {
        showAlert('login-alert', '✅ ' + result.message, 'success');
        currentUser = result.data.user;
        sessionStorage.setItem('currentUser', JSON.stringify(currentUser));
        
        setTimeout(function() {
            showPage('user-dashboard');
        }, 1500);
    } else if (result.status === 'warning') {
        showAlert('login-alert', '⏳ ' + result.message, 'warning');
    } else {
        showAlert('login-alert', '❌ ' + result.message, 'error');
    }
}

// Admin Login Handler
async function handleAdminLogin() {
    const email = document.getElementById('admin-email').value.trim();
    const password = document.getElementById('admin-password').value;

    if (!email || !password) {
        showAlert('admin-login-alert', '❌ Please enter both email and password!', 'error');
        return;
    }

    // Call admin login API
    const result = await apiCall('admin-login.php', 'POST', {
        email: email,
        password: password
    });

    if (result.status === 'success') {
        showAlert('admin-login-alert', '✅ ' + result.message, 'success');
        currentUser = result.data.admin;
        sessionStorage.setItem('currentUser', JSON.stringify(currentUser));
        
        setTimeout(function() {
            showPage('admin-dashboard');
        }, 1500);
    } else {
        showAlert('admin-login-alert', '❌ ' + result.message, 'error');
    }
}

// Logout Handler
function logout() {
    currentUser = null;
    sessionStorage.removeItem('currentUser');
    showPage('landing');
}

// Place Order Handler
async function handlePlaceOrder() {
    const product = document.getElementById('order-product').value;
    const quantity = document.getElementById('order-quantity').value;
    const notes = document.getElementById('order-notes').value.trim();

    if (!product) {
        showAlert('user-dashboard-alert', '❌ Please select a product!', 'error');
        return;
    }

    if (!quantity || quantity < 1) {
        showAlert('user-dashboard-alert', '❌ Please enter a valid quantity!', 'error');
        return;
    }

    // Call place order API
    const result = await apiCall('place-order.php', 'POST', {
        userId: currentUser.id,
        userName: currentUser.name,
        product: product,
        quantity: parseInt(quantity),
        notes: notes
    });

    if (result.status === 'success') {
        showAlert('user-dashboard-alert', '✅ ' + result.message, 'success');
        document.getElementById('orderForm').reset();
        loadUserDashboard();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } else {
        showAlert('user-dashboard-alert', '❌ ' + result.message, 'error');
    }
}

// Load User Dashboard
async function loadUserDashboard() {
    if (!currentUser) return;

    document.getElementById('user-name-display').textContent = currentUser.name;

    // Get user orders from API
    const result = await apiCall('get-user-orders.php?userId=' + currentUser.id, 'GET');

    if (result.status === 'success') {
        const orders = result.data.orders;
        const tableBody = document.getElementById('user-orders-table');
        
        if (orders.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 2rem;">No orders yet</td></tr>';
        } else {
            tableBody.innerHTML = orders.map(function(order) {
                const date = new Date(order.created_at).toLocaleDateString();
                return '<tr><td>' + order.order_id + '</td><td>' + order.product + '</td><td>' + order.quantity + '</td><td>' + date + '</td><td><span class="status-badge status-' + order.status + '">' + order.status.toUpperCase() + '</span></td></tr>';
            }).join('');
        }
    }
}

// Load Admin Dashboard
async function loadAdminDashboard() {
    // Get admin dashboard data from API
    const result = await apiCall('get-admin-data.php', 'GET');

    if (result.status === 'success') {
        const users = result.data.users;
        const orders = result.data.orders;
        const stats = result.data.stats;

        // Update statistics
        document.getElementById('stat-pending-users').textContent = stats.pendingUsers;
        document.getElementById('stat-pending-orders').textContent = stats.pendingOrders;
        document.getElementById('stat-total-users').textContent = stats.totalUsers;
        document.getElementById('stat-total-orders').textContent = stats.totalOrders;

        // Filter pending users
        const pendingUsers = users.filter(function(u) { return u.status === 'pending'; });
        
        // Populate pending users table
        const pendingUsersTable = document.getElementById('pending-users-table');
        if (pendingUsers.length === 0) {
            pendingUsersTable.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 2rem;">No pending registrations</td></tr>';
        } else {
            pendingUsersTable.innerHTML = pendingUsers.map(function(user) {
                const date = new Date(user.registered_at).toLocaleDateString();
                return '<tr><td>' + user.name + '</td><td>' + user.email + '</td><td>' + user.company + '</td><td>' + date + '</td><td class="action-buttons"><button class="btn btn-success btn-sm" onclick="approveUser(' + user.id + ')">Approve</button><button class="btn btn-danger btn-sm" onclick="rejectUser(' + user.id + ')">Reject</button></td></tr>';
            }).join('');
        }

        // Filter pending orders
        const pendingOrders = orders.filter(function(o) { return o.status === 'pending'; });
        
        // Populate pending orders table
        const pendingOrdersTable = document.getElementById('pending-orders-table');
        if (pendingOrders.length === 0) {
            pendingOrdersTable.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem;">No pending orders</td></tr>';
        } else {
            pendingOrdersTable.innerHTML = pendingOrders.map(function(order) {
                const date = new Date(order.created_at).toLocaleDateString();
                return '<tr><td>' + order.order_id + '</td><td>' + order.user_name + '</td><td>' + order.product + '</td><td>' + order.quantity + '</td><td>' + date + '</td><td class="action-buttons"><button class="btn btn-success btn-sm" onclick="approveOrder(\'' + order.order_id + '\')">Approve</button><button class="btn btn-danger btn-sm" onclick="rejectOrder(\'' + order.order_id + '\')">Reject</button></td></tr>';
            }).join('');
        }

        // Populate all users table
        const allUsersTable = document.getElementById('all-users-table');
        allUsersTable.innerHTML = users.map(function(user) {
            const date = new Date(user.registered_at).toLocaleDateString();
            return '<tr><td>' + user.name + '</td><td>' + user.email + '</td><td>' + user.company + '</td><td><span class="status-badge status-' + user.status + '">' + user.status.toUpperCase() + '</span></td><td>' + date + '</td></tr>';
        }).join('');

        // Populate all orders table
        const allOrdersTable = document.getElementById('all-orders-table');
        if (orders.length === 0) {
            allOrdersTable.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem;">No orders yet</td></tr>';
        } else {
            allOrdersTable.innerHTML = orders.map(function(order) {
                const date = new Date(order.created_at).toLocaleDateString();
                return '<tr><td>' + order.order_id + '</td><td>' + order.user_name + '</td><td>' + order.product + '</td><td>' + order.quantity + '</td><td><span class="status-badge status-' + order.status + '">' + order.status.toUpperCase() + '</span></td><td>' + date + '</td></tr>';
            }).join('');
        }
    }
}

// Approve User
async function approveUser(userId) {
    const result = await apiCall('update-user-status.php', 'POST', {
        userId: userId,
        status: 'approved'
    });

    if (result.status === 'success') {
        loadAdminDashboard();
    } else {
        alert('Error: ' + result.message);
    }
}

// Reject User
async function rejectUser(userId) {
    if (confirm('Are you sure you want to reject this user?')) {
        const result = await apiCall('update-user-status.php', 'POST', {
            userId: userId,
            status: 'rejected'
        });

        if (result.status === 'success') {
            loadAdminDashboard();
        } else {
            alert('Error: ' + result.message);
        }
    }
}

// Approve Order
async function approveOrder(orderId) {
    const result = await apiCall('update-order-status.php', 'POST', {
        orderId: orderId,
        status: 'approved'
    });

    if (result.status === 'success') {
        loadAdminDashboard();
    } else {
        alert('Error: ' + result.message);
    }
}

// Reject Order
async function rejectOrder(orderId) {
    if (confirm('Are you sure you want to reject this order?')) {
        const result = await apiCall('update-order-status.php', 'POST', {
            orderId: orderId,
            status: 'rejected'
        });

        if (result.status === 'success') {
            loadAdminDashboard();
        } else {
            alert('Error: ' + result.message);
        }
    }
}

// Initialize on page load
window.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});
