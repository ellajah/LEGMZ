// Global functions defined at top level
function initializeData() {
    if (!localStorage.getItem('users')) {
        localStorage.setItem('users', JSON.stringify([]));
    }
    if (!localStorage.getItem('orders')) {
        localStorage.setItem('orders', JSON.stringify([]));
    }
    if (!localStorage.getItem('currentUser')) {
        localStorage.setItem('currentUser', JSON.stringify(null));
    }
}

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

function showAlert(elementId, message, type) {
    const alertDiv = document.getElementById(elementId);
    if (alertDiv) {
        alertDiv.innerHTML = '<div class="alert alert-' + type + '">' + message + '</div>';
        setTimeout(function() {
            alertDiv.innerHTML = '';
        }, 8000);
    }
}

function handleUserRegister() {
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

    const users = JSON.parse(localStorage.getItem('users'));

    if (users.some(function(u) { return u.email === email; })) {
        showAlert('register-alert', '❌ Email already registered! Please use a different email or try logging in.', 'error');
        return;
    }

    const newUser = {
        id: Date.now(),
        name: name,
        email: email,
        company: company,
        password: password,
        status: 'pending',
        registeredAt: new Date().toISOString()
    };

    users.push(newUser);
    localStorage.setItem('users', JSON.stringify(users));

    showAlert('register-alert', '✅ Registration Submitted Successfully! Your account is pending admin approval. You will be able to log in once an administrator approves your registration.', 'success');
    
    document.getElementById('registerForm').reset();
}

function handleUserLogin() {
    const email = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value;

    if (!email || !password) {
        showAlert('login-alert', '❌ Please enter both email and password!', 'error');
        return;
    }

    const users = JSON.parse(localStorage.getItem('users'));
    const user = users.find(function(u) { return u.email === email && u.password === password; });

    if (!user) {
        showAlert('login-alert', '❌ Invalid email or password! Please check your credentials and try again.', 'error');
        return;
    }

    if (user.status === 'pending') {
        showAlert('login-alert', '⏳ Your account is pending admin approval. Please wait for an administrator to activate your account.', 'warning');
        return;
    }

    if (user.status === 'rejected') {
        showAlert('login-alert', '❌ Your account registration was rejected by an administrator. Please contact support for more information.', 'error');
        return;
    }

    showAlert('login-alert', '✅ Login Successful! Redirecting to your dashboard...', 'success');
    localStorage.setItem('currentUser', JSON.stringify(user));
    
    setTimeout(function() {
        showPage('user-dashboard');
    }, 1500);
}

function handleAdminLogin() {
    const email = document.getElementById('admin-email').value.trim();
    const password = document.getElementById('admin-password').value;

    if (!email || !password) {
        showAlert('admin-login-alert', '❌ Please enter both email and password!', 'error');
        return;
    }

    if (email === 'admin@tempsense.com' && password === 'admin123') {
        showAlert('admin-login-alert', '✅ Admin Login Successful! Redirecting to admin dashboard...', 'success');
        localStorage.setItem('currentUser', JSON.stringify({ role: 'admin', email: email }));
        
        setTimeout(function() {
            showPage('admin-dashboard');
        }, 1500);
    } else {
        showAlert('admin-login-alert', '❌ Invalid admin credentials! Please check your email and password.', 'error');
    }
}

function logout() {
    localStorage.setItem('currentUser', JSON.stringify(null));
    showPage('landing');
}

function handlePlaceOrder() {
    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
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

    const orders = JSON.parse(localStorage.getItem('orders'));

    const newOrder = {
        id: 'ORD-' + Date.now(),
        userId: currentUser.id,
        userName: currentUser.name,
        product: product,
        quantity: quantity,
        notes: notes,
        status: 'pending',
        createdAt: new Date().toISOString()
    };

    orders.push(newOrder);
    localStorage.setItem('orders', JSON.stringify(orders));

    showAlert('user-dashboard-alert', '✅ Order Placed Successfully! Order ID: ' + newOrder.id + '. Your order is now pending admin approval.', 'success');
    document.getElementById('orderForm').reset();
    loadUserDashboard();
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function loadUserDashboard() {
    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
    document.getElementById('user-name-display').textContent = currentUser.name;

    const orders = JSON.parse(localStorage.getItem('orders'));
    const userOrders = orders.filter(function(o) { return o.userId === currentUser.id; });

    const tableBody = document.getElementById('user-orders-table');
    if (userOrders.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 2rem;">No orders yet</td></tr>';
    } else {
        tableBody.innerHTML = userOrders.map(function(order) {
            return '<tr><td>' + order.id + '</td><td>' + order.product + '</td><td>' + order.quantity + '</td><td>' + new Date(order.createdAt).toLocaleDateString() + '</td><td><span class="status-badge status-' + order.status + '">' + order.status.toUpperCase() + '</span></td></tr>';
        }).join('');
    }
}

function loadAdminDashboard() {
    const users = JSON.parse(localStorage.getItem('users'));
    const orders = JSON.parse(localStorage.getItem('orders'));

    const pendingUsers = users.filter(function(u) { return u.status === 'pending'; });
    const pendingOrders = orders.filter(function(o) { return o.status === 'pending'; });

    document.getElementById('stat-pending-users').textContent = pendingUsers.length;
    document.getElementById('stat-pending-orders').textContent = pendingOrders.length;
    document.getElementById('stat-total-users').textContent = users.length;
    document.getElementById('stat-total-orders').textContent = orders.length;

    const pendingUsersTable = document.getElementById('pending-users-table');
    if (pendingUsers.length === 0) {
        pendingUsersTable.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 2rem;">No pending registrations</td></tr>';
    } else {
        pendingUsersTable.innerHTML = pendingUsers.map(function(user) {
            return '<tr><td>' + user.name + '</td><td>' + user.email + '</td><td>' + user.company + '</td><td>' + new Date(user.registeredAt).toLocaleDateString() + '</td><td class="action-buttons"><button class="btn btn-success btn-sm" onclick="approveUser(' + user.id + ')">Approve</button><button class="btn btn-danger btn-sm" onclick="rejectUser(' + user.id + ')">Reject</button></td></tr>';
        }).join('');
    }

    const pendingOrdersTable = document.getElementById('pending-orders-table');
    if (pendingOrders.length === 0) {
        pendingOrdersTable.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem;">No pending orders</td></tr>';
    } else {
        pendingOrdersTable.innerHTML = pendingOrders.map(function(order) {
            return '<tr><td>' + order.id + '</td><td>' + order.userName + '</td><td>' + order.product + '</td><td>' + order.quantity + '</td><td>' + new Date(order.createdAt).toLocaleDateString() + '</td><td class="action-buttons"><button class="btn btn-success btn-sm" onclick="approveOrder(\'' + order.id + '\')">Approve</button><button class="btn btn-danger btn-sm" onclick="rejectOrder(\'' + order.id + '\')">Reject</button></td></tr>';
        }).join('');
    }

    const allUsersTable = document.getElementById('all-users-table');
    allUsersTable.innerHTML = users.map(function(user) {
        return '<tr><td>' + user.name + '</td><td>' + user.email + '</td><td>' + user.company + '</td><td><span class="status-badge status-' + user.status + '">' + user.status.toUpperCase() + '</span></td><td>' + new Date(user.registeredAt).toLocaleDateString() + '</td></tr>';
    }).join('');

    const allOrdersTable = document.getElementById('all-orders-table');
    if (orders.length === 0) {
        allOrdersTable.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem;">No orders yet</td></tr>';
    } else {
        allOrdersTable.innerHTML = orders.map(function(order) {
            return '<tr><td>' + order.id + '</td><td>' + order.userName + '</td><td>' + order.product + '</td><td>' + order.quantity + '</td><td><span class="status-badge status-' + order.status + '">' + order.status.toUpperCase() + '</span></td><td>' + new Date(order.createdAt).toLocaleDateString() + '</td></tr>';
        }).join('');
    }
}

function approveUser(userId) {
    const users = JSON.parse(localStorage.getItem('users'));
    const user = users.find(function(u) { return u.id === userId; });
    if (user) {
        user.status = 'approved';
        localStorage.setItem('users', JSON.stringify(users));
        loadAdminDashboard();
    }
}

function rejectUser(userId) {
    const users = JSON.parse(localStorage.getItem('users'));
    const user = users.find(function(u) { return u.id === userId; });
    if (user) {
        user.status = 'rejected';
        localStorage.setItem('users', JSON.stringify(users));
        loadAdminDashboard();
    }
}

function approveOrder(orderId) {
    const orders = JSON.parse(localStorage.getItem('orders'));
    const order = orders.find(function(o) { return o.id === orderId; });
    if (order) {
        order.status = 'approved';
        localStorage.setItem('orders', JSON.stringify(orders));
        loadAdminDashboard();
    }
}

function rejectOrder(orderId) {
    const orders = JSON.parse(localStorage.getItem('orders'));
    const order = orders.find(function(o) { return o.id === orderId; });
    if (order) {
        order.status = 'rejected';
        localStorage.setItem('orders', JSON.stringify(orders));
        loadAdminDashboard();
    }
}

// Initialize on load
initializeData();

window.addEventListener('DOMContentLoaded', function() {
    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
    if (currentUser) {
        if (currentUser.role === 'admin') {
            showPage('admin-dashboard');
        } else {
            showPage('user-dashboard');
        }
    }
});
