<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Hotel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Centralized site UI overrides -->
    <link rel="stylesheet" href="assets/css/site-ui.css">
    <style>
        body {
            background: linear-gradient(120deg, #f8f9fa 60%, #e0e7ff 100%);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #007bff 60%, #6610f2 100%);
            color: #fff;
            
            box-shadow: 0 0 40px 0 #6610f2a0;
            border-top-right-radius: 32px;
            border-bottom-right-radius: 32px;
            perspective: 800px;
            transform-style: preserve-3d;
            animation: sidebar3D 2s cubic-bezier(.4, 0, .2, 1);
        }

        @keyframes sidebar3D {
            0% {
                transform: rotateY(-30deg) scale(0.8);
                opacity: 0;
            }

            100% {
                transform: rotateY(0deg) scale(1);
                opacity: 1;
            }
        }

        .sidebar .nav-link {
            color: #fff;
            font-weight: 500;
            font-size: 1.1rem;
            transition: background 0.3s, transform 0.3s;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.18);
            border-radius: 12px;
            transform: scale(1.08) translateX(8px);
        }

        .admin-header {
            background: linear-gradient(90deg, #fff 80%, #e0e7ff 100%);
            box-shadow: 0 4px 24px #007bff22;
            border-radius: 18px;
            animation: fadeInHeader 1.2s cubic-bezier(.4, 0, .2, 1);
        }

        @keyframes fadeInHeader {
            0% {
                opacity: 0;
                transform: translateY(-40px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            border-radius: 18px;
            box-shadow: 0 8px 32px #6610f222, 0 2px 8px #0001;
            background: linear-gradient(120deg, #fff 80%, #e0e7ff 100%);
            transition: box-shadow 0.3s, transform 0.3s;
            animation: cardPop 1.2s cubic-bezier(.4, 0, .2, 1);
        }

        @keyframes cardPop {
            0% {
                opacity: 0;
                transform: scale(0.8) translateY(40px);
            }

            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .card:hover {
            box-shadow: 0 16px 48px #007bff44, 0 2px 8px #6610f244;
            transform: scale(1.03) translateY(-4px);
        }

        .admin-hero-3d {
            width: 100%;
            height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1200px;
            margin-bottom: 2rem;
        }

        .admin-hero-cube {
            width: 180px;
            height: 180px;
            position: relative;
            transform-style: preserve-3d;
            animation: cubeSpin 3.5s infinite linear;
        }

        @keyframes cubeSpin {
            0% {
                transform: rotateY(0deg) rotateX(0deg);
            }

            100% {
                transform: rotateY(360deg) rotateX(360deg);
            }
        }

        .admin-hero-cube-face {
            position: absolute;
            width: 180px;
            height: 180px;
            background: linear-gradient(135deg, #007bff 60%, #6610f2 100%);
            border: 4px solid #fff;
            box-shadow: 0 4px 24px #6610f244;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #fff;
            font-weight: bold;
        }

        .admin-hero-cube-face.front {
            transform: rotateY(0deg) translateZ(90px);
        }

        .admin-hero-cube-face.back {
            transform: rotateY(180deg) translateZ(90px);
        }

        .admin-hero-cube-face.right {
            transform: rotateY(90deg) translateZ(90px);
        }

        .admin-hero-cube-face.left {
            transform: rotateY(-90deg) translateZ(90px);
        }

        .admin-hero-cube-face.top {
            transform: rotateX(90deg) translateZ(90px);
        }

        .admin-hero-cube-face.bottom {
            transform: rotateX(-90deg) translateZ(90px);
        }

        /* Dark mode styles */
        body.dark-mode {
            background: linear-gradient(120deg, #23272f 60%, #1a1a2e 100%);
            color: #f8f9fa;
        }

        .sidebar.dark-mode {
            background: linear-gradient(135deg, #0056b3 60%, #4e1f8f 100%);
            box-shadow: 0 0 40px 0 #4e1f8fa0;
        }

        .admin-header.dark-mode {
            background: linear-gradient(90deg, #343a40 80%, #495057 100%);
            box-shadow: 0 4px 24px #343a4022;
        }

        .card.dark-mode {
            background: linear-gradient(120deg, #343a40 80%, #495057 100%);
            box-shadow: 0 8px 32px #4e1f8f22, 0 2px 8px #0001;
        }

        .btn-primary,
        .btn-success,
        .btn-warning,
        .btn-danger {
            transition: background 0.3s, transform 0.3s;
        }

        .btn-primary:hover,
        .btn-success:hover,
        .btn-warning:hover,
        .btn-danger:hover {
            transform: scale(1.05);
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header i {
            font-size: 3rem;
            color: #007bff;
            margin-bottom: 1rem;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 12px 15px;
        }

        .btn-login {
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: transform 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        }

        .alert {
            border-radius: 10px;
            border: none;
        }
    </style>
    <!-- Admin UI overrides: professional layout, readable tables, subtle sidebar polish -->
    <style>
        :root{--admin-bg:#0b1220;--admin-accent:#2563eb;--admin-surface:#ffffff;--admin-muted:#94a3b8}
        body{background:linear-gradient(120deg,#f8fafc 60%, #eef2ff 100%)}

        /* Sidebar: slightly reduced chrome, better focus */
        .sidebar{border-top-right-radius:20px;border-bottom-right-radius:20px;padding:1.25rem 0}
        .sidebar .nav-link{padding:0.65rem 1rem;border-radius:0.5rem;color:#fff;transition:all .18s}
        .sidebar .nav-link.active,.sidebar .nav-link:hover{background:rgba(255,255,255,0.08);transform:translateX(6px)}

        /* Header and cards */
        .admin-header{padding:0.9rem 1.25rem;border-radius:12px;border:1px solid rgba(15,23,42,0.04);background:var(--admin-surface);box-shadow:0 8px 24px rgba(15,23,42,0.04)}
        .card{border-radius:0.75rem;border:1px solid #e6eefb;background:var(--admin-surface);box-shadow:0 8px 24px rgba(2,6,23,0.04)}

        /* Dashboard stat cards */
        .card .card-body{padding:1.15rem}
        .card .card-title{font-weight:700;color:#0f172a}

        /* Tables in admin: compact, hover states */
        .table thead th{background:transparent;border-bottom:0;color:var(--admin-muted);font-weight:700}
        .table tbody tr{background:transparent;transition:background .15s}
        .table tbody tr:hover{background:rgba(37,99,235,0.03)}
        .table td,.table th{padding:0.6rem 0.9rem;border-top:0}

        /* Login card: center and readable */
        .login-card{border-radius:12px;padding:2rem;border:1px solid #e6eefb;background:linear-gradient(180deg,#ffffff,#fbfdff);box-shadow:0 12px 30px rgba(2,6,23,0.06)}
        .btn-login{border-radius:8px;padding:0.6rem 1rem}

        /* Buttons and badges */
        .btn{border-radius:0.55rem}
        .badge{border-radius:999px}

        /* Small screens adjustments */
        @media (max-width:768px){.sidebar{display:block;padding:1rem}.admin-hero-3d{height:220px}}
    </style>
</head>

<body class="admin-layout">
    <!-- Login Screen -->
    <div id="loginScreen" class="login-container">
        <div class="login-card">
            <div class="login-header">
                <i class="fas fa-shield-alt"></i>
                <h2 class="fw-bold text-dark">Admin Login</h2>
                <p class="text-muted">Access your admin dashboard</p>
            </div>
            <form id="adminLoginForm">
                <div class="mb-3">
                    <label for="adminEmail" class="form-label">Admin ID</label>
                    <input type="text" class="form-control" id="adminEmail" value="admin" required autofocus>
                    <small class="text-muted">Default: admin</small>
                </div>
                <div class="mb-3">
                    <label for="adminPassword" class="form-label">Password</label>
                    <input type="password" class="form-control" id="adminPassword" value="admin123" required>
                    <small class="text-muted">Default: admin123</small>
                </div>
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>
                <div id="loginError" class="alert alert-danger mt-3" style="display:none;"></div>
            </form>
        </div>
    </div>

    <!-- Admin Panel -->
    <div id="adminPanel" style="display:none;">
        <div class="container-fluid">
            <div class="row flex-nowrap">
                <nav class="col-auto col-md-3 col-xl-2 px-sm-3 px-0 sidebar d-flex flex-column align-items-center py-4 shadow-lg rounded-4"
                    style="min-height:100vh;background:linear-gradient(135deg,#007bff 60%,#6610f2 100%);box-shadow:0 0 32px #6610f244;">
                    <div class="text-center mb-4">
                        <i class="fa fa-hotel fa-3x mb-2"></i>
                        <h4 class="fw-bold mb-0">Admin Panel</h4>
                        <button id="darkModeToggle" class="btn btn-outline-light btn-sm mt-3 w-100"
                            title="Toggle Dark Mode">
                            <i class="fa fa-moon"></i> Dark Mode
                        </button>
                    </div>
                    <ul class="nav nav-pills flex-column mb-auto w-100 gap-2">
                        <li class="nav-item"><a class="nav-link active rounded-3" href="#dashboard" id="navDashboard"><i
                                    class="fa fa-tachometer-alt me-2"></i>Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link rounded-3" href="#users" id="navUsers"><i
                                    class="fa fa-users me-2"></i>Users</a></li>
                        <li class="nav-item"><a class="nav-link rounded-3" href="#reservations" id="navReservations"><i
                                    class="fa fa-calendar-check me-2"></i>Reservations</a></li>
                        <li class="nav-item"><a class="nav-link rounded-3" href="#orders" id="navOrders"><i
                                    class="fa fa-receipt me-2"></i>Orders</a></li>
                        <li class="nav-item"><a class="nav-link rounded-3" href="#menu" id="navMenu"><i
                                    class="fa fa-utensils me-2"></i>Menu</a></li>
                        <li class="nav-item"><a class="nav-link rounded-3" href="#feedback" id="navFeedback"><i
                                    class="fa fa-comments me-2"></i>Feedback</a></li>
                        <li class="nav-item mt-4"><a class="nav-link rounded-3" href="#logout" id="navLogout"><i
                                    class="fa fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </nav>
                <main class="col py-4 px-4 bg-white rounded-4 shadow-sm" style="min-height:100vh;">
                    <div
                        class="admin-header py-3 mb-4 d-flex justify-content-between align-items-center flex-wrap rounded-4 shadow-sm">
                        <h2 class="mb-0 fw-bold" id="pageTitle">Dashboard</h2>
                        <span class="badge bg-primary fs-6">Admin</span>
                    </div>
                    <div id="adminContent" class="mb-4">
                        <!-- Dynamic content will be loaded here -->
                    </div>
                </main>
            </div>
        </div>
    </div>

    <!-- Menu Add/Edit Modal -->
    <div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="menuModalLabel">Menu Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="menuForm" onsubmit="saveMenuItem(event)">
                        <input type="hidden" id="menuId" value="">
                        <div class="mb-3">
                            <label class="form-label" for="menuName">Name</label>
                            <input id="menuName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="menuCategory">Category</label>
                            <input id="menuCategory" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="menuPrice">Price</label>
                            <input id="menuPrice" class="form-control" required type="number" step="0.01">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="menuImageUrl">Image URL</label>
                            <input id="menuImageUrl" class="form-control" placeholder="e.g., img/dish-name.jfif">
                            <small class="text-muted">Enter the image URL (e.g., img/gujarati_food.jfif)</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="menuDescription">Description</label>
                            <textarea id="menuDescription" class="form-control" rows="3"></textarea>
                        </div>
                        <div id="menuImagePreview" class="mb-3 d-none">
                            <label class="form-label">Image Preview</label>
                            <div>
                                <img id="previewImg" src="" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 8px;">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        const adminContent = document.getElementById('adminContent');
        const pageTitle = document.getElementById('pageTitle');

        // Check authentication on page load
        document.addEventListener('DOMContentLoaded', async function () {
            const isAuthenticated = await checkAuth();
            if (isAuthenticated) {
                showAdminPanel();
                loadDashboard();
            } else {
                showLoginScreen();
            }
        });

        // Admin login form
        document.getElementById('adminLoginForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            
            const email = document.getElementById('adminEmail').value.trim();
            const password = document.getElementById('adminPassword').value;
            const errorDiv = document.getElementById('loginError');
            
            try {
                const response = await fetch('admin_api.php?action=admin_login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                
                const result = await response.json();
                
                if (result.success && result.user && result.user.role === 'admin') {
                    showAdminPanel();
                    loadDashboard();
                } else {
                    errorDiv.textContent = result.error || 'Invalid credentials';
                    errorDiv.style.display = 'block';
                }
            } catch (error) {
                console.error('Login error:', error);
                errorDiv.textContent = 'Connection error. Please try again.';
                errorDiv.style.display = 'block';
            }
        });

        async function checkAuth() {
            try {
                const response = await fetch('admin_api.php?action=check_auth');
                const result = await response.json();
                return result.isLoggedIn && result.user && result.user.role === 'admin';
            } catch (error) {
                console.error('Auth check error:', error);
                return false;
            }
        }

        function showLoginScreen() {
            document.getElementById('loginScreen').style.display = 'flex';
            document.getElementById('adminPanel').style.display = 'none';
        }

        function showAdminPanel() {
            document.getElementById('loginScreen').style.display = 'none';
            document.getElementById('adminPanel').style.display = 'block';
        }

        // Dashboard
        async function loadDashboard() {
            pageTitle.textContent = 'Dashboard';
            
            try {
                const response = await fetch('admin_api.php?action=dashboard');
                const result = await response.json();
                
                if (result.stats) {
                    const stats = result.stats;
                    const recentReservations = result.recent_reservations || [];
                    const recentOrders = result.recent_orders || [];
                    
                    adminContent.innerHTML = `
                        <div class='row g-4'>
                            <div class='col-md-3'>
                                <div class='card text-center p-3'>
                                    <div class='card-body'>
                                        <i class='fa fa-users fa-2x text-primary mb-2'></i>
                                        <h5 class='card-title'>Users</h5>
                                        <p class='card-text fs-4'>${stats.users}</p>
                                    </div>
                                </div>
                            </div>
                            <div class='col-md-3'>
                                <div class='card text-center p-3'>
                                    <div class='card-body'>
                                        <i class='fa fa-calendar-check fa-2x text-success mb-2'></i>
                                        <h5 class='card-title'>Reservations</h5>
                                        <p class='card-text fs-4'>${stats.reservations}</p>
                                    </div>
                                </div>
                            </div>
                            <div class='col-md-3'>
                                <div class='card text-center p-3'>
                                    <div class='card-body'>
                                        <i class='fa fa-receipt fa-2x text-warning mb-2'></i>
                                        <h5 class='card-title'>Orders</h5>
                                        <p class='card-text fs-4'>${stats.orders}</p>
                                    </div>
                                </div>
                            </div>
                            <div class='col-md-3'>
                                <div class='card text-center p-3'>
                                    <div class='card-body'>
                                        <i class='fa fa-utensils fa-2x text-danger mb-2'></i>
                                        <h5 class='card-title'>Menu Items</h5>
                                        <p class='card-text fs-4'>${stats.menu_items}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class='row mt-5'>
                            <div class='col-md-6'>
                                <div class='card'>
                                    <div class='card-header bg-primary text-white'>Recent Reservations</div>
                                    <div class='card-body'>
                                        ${recentReservations.length > 0 ? 
                                            recentReservations.map(r => `
                                                <div class="mb-2">
                                                    <strong>${r.user_name}</strong> - ${r.reservation_date} ${r.reservation_time}<br>
                                                    <small class="text-muted">${r.guests} guests • Status: ${r.status}</small>
                                                </div>
                                            `).join('') : 
                                            '<p class="text-muted">No recent reservations</p>'
                                        }
                                    </div>
                                </div>
                            </div>
                            <div class='col-md-6'>
                                <div class='card'>
                                    <div class='card-header bg-success text-white'>Recent Orders</div>
                                    <div class='card-body'>
                                        ${recentOrders.length > 0 ? 
                                            recentOrders.map(o => `
                                                <div class="mb-2">
                                                    <strong>Order #${o.id}</strong> - ${o.user_name}<br>
                                                    <small class="text-muted">₹${o.total_amount} • Status: ${o.status}</small>
                                                </div>
                                            `).join('') : 
                                            '<p class="text-muted">No recent orders</p>'
                                        }
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    throw new Error('Failed to load dashboard data');
                }
            } catch (error) {
                console.error('Dashboard error:', error);
                adminContent.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Unable to load dashboard data. Please check your database connection.
                    </div>
                `;
            }
        }

        // Users
        async function loadUsers() {
            pageTitle.textContent = 'Users Management';
            
            try {
                const response = await fetch('admin_api.php?action=admin_get_users', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({})
                });
                const result = await response.json();
                
                if (result.success) {
                    const users = result.users || [];
                    
                    adminContent.innerHTML = `
                        <div class='card mb-4'>
                            <div class='card-header bg-primary text-white d-flex justify-content-between align-items-center'>
                                <span><i class="fas fa-users me-2"></i>Users (${users.length})</span>
                            </div>
                            <div class='card-body'>
                                <div class="table-responsive">
                                    <table class='table table-hover'>
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Role</th>
                                                <th>Joined</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${users.map(user => `
                                                <tr>
                                                    <td>${user.name}</td>
                                                    <td>${user.email}</td>
                                                    <td>${user.phone || 'N/A'}</td>
                                                    <td>
                                                        <span class="badge ${user.role === 'admin' ? 'bg-danger' : 'bg-primary'}">
                                                            ${user.role}
                                                        </span>
                                                    </td>
                                                    <td>${new Date(user.created_at).toLocaleDateString()}</td>
                                                    <td>
                                                        ${user.role !== 'admin' ? 
                                                            `<button class='btn btn-sm btn-danger' onclick='deleteUser(${user.id})'>
                                                                <i class="fas fa-trash"></i>
                                                            </button>` : 
                                                            '<span class="text-muted">Protected</span>'
                                                        }
                                                    </td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    throw new Error(result.error || 'Failed to load users');
                }
            } catch (error) {
                console.error('Users error:', error);
                adminContent.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Error loading users: ${error.message}
                    </div>
                `;
            }
        }

        // Delete user function
        window.deleteUser = async function(userId) {
            if (!confirm('Are you sure you want to delete this user?')) return;
            
            try {
                const response = await fetch('admin_api.php?action=admin_delete_user', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: userId })
                });
                const result = await response.json();
                
                if (result.success) {
                    loadUsers(); // Reload users list
                } else {
                    alert(result.error || 'Failed to delete user');
                }
            } catch (error) {
                console.error('Delete user error:', error);
                alert('Error deleting user');
            }
        };

        // Reservations
        async function loadReservations() {
            pageTitle.textContent = 'Reservations Management';
            
            try {
                const response = await fetch('admin_api.php?action=admin_get_activity', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({})
                });
                const result = await response.json();
                
                if (result.success) {
                    const reservations = result.activity.filter(item => item.type === 'reservation') || [];
                    
                    adminContent.innerHTML = `
                        <div class='card mb-4'>
                            <div class='card-header bg-success text-white'>
                                <i class="fas fa-calendar-check me-2"></i>Reservations (${reservations.length})
                            </div>
                            <div class='card-body'>
                                <div class="table-responsive">
                                    <table class='table table-hover'>
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Guests</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${reservations.map(reservation => `
                                                <tr>
                                                    <td>${reservation.user_name}</td>
                                                    <td>${reservation.reservation_date}</td>
                                                    <td>${reservation.reservation_time}</td>
                                                    <td>${reservation.guests}</td>
                                                    <td>
                                                        <span class="badge ${getStatusBadgeClass(reservation.status)}">
                                                            ${reservation.status}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        ${reservation.status !== 'confirmed' ? 
                                                            `<button class='btn btn-sm btn-success me-1' onclick='updateReservationStatus(${reservation.id}, "confirmed")'>
                                                                <i class="fas fa-check"></i>
                                                            </button>` : ''
                                                        }
                                                        <button class='btn btn-sm btn-danger' onclick='deleteReservation(${reservation.id})'>
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    throw new Error(result.error || 'Failed to load reservations');
                }
            } catch (error) {
                console.error('Reservations error:', error);
                adminContent.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Error loading reservations: ${error.message}
                    </div>
                `;
            }
        }

        // Orders
        async function loadOrders() {
            pageTitle.textContent = 'Orders Management';
            
            try {
                const response = await fetch('admin_api.php?action=admin_get_activity', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({})
                });
                const result = await response.json();
                
                if (result.success) {
                    const orders = result.activity.filter(item => item.type === 'order') || [];
                    
                    adminContent.innerHTML = `
                        <div class='card mb-4'>
                            <div class='card-header bg-warning text-dark'>
                                <i class="fas fa-receipt me-2"></i>Orders (${orders.length})
                            </div>
                            <div class='card-body'>
                                <div class="table-responsive">
                                    <table class='table table-hover'>
                                        <thead>
                                            <tr>
                                                <th>Order ID</th>
                                                <th>User</th>
                                                <th>Items</th>
                                                <th>Date</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${orders.map(order => `
                                                <tr>
                                                    <td>#${order.id}</td>
                                                    <td>${order.user_name}</td>
                                                    <td>
                                                        <button class='btn btn-sm btn-info' onclick='viewOrderDetails(${order.id})'>
                                                            <i class="fas fa-eye"></i> View Items
                                                        </button>
                                                    </td>
                                                    <td>${new Date(order.created_at).toLocaleDateString()}</td>
                                                    <td>₹${order.total_amount}</td>
                                                    <td>
                                                        <span class="badge ${getStatusBadgeClass(order.status)}">
                                                            ${order.status}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <button class='btn btn-sm btn-warning me-1' onclick='updateOrderStatus(${order.id})'>
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class='btn btn-sm btn-danger' onclick='deleteOrder(${order.id})'>
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    throw new Error(result.error || 'Failed to load orders');
                }
            } catch (error) {
                console.error('Orders error:', error);
                adminContent.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Error loading orders: ${error.message}
                    </div>
                `;
            }
        }

        // Menu management
        async function loadMenu() {
            pageTitle.textContent = 'Menu Management';
            
            try {
                const response = await fetch('api.php?action=menu');
                const result = await response.json();
                
                const menuItems = result.menu_items || [];
                
                adminContent.innerHTML = `
                    <div class='card mb-4'>
                        <div class='card-header bg-danger text-white d-flex justify-content-between align-items-center'>
                            <span><i class="fas fa-utensils me-2"></i>Menu Items (${menuItems.length})</span>
                            <button class='btn btn-light btn-sm' onclick='showAddMenuModal()'>
                                <i class='fa fa-plus me-1'></i> Add Item
                            </button>
                        </div>
                        <div class='card-body'>
                            <div class="table-responsive">
                                <table class='table table-hover'>
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Description</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${menuItems.map(item => `
                                            <tr>
                                                <td>${item.name}</td>
                                                <td>${item.category}</td>
                                                <td>₹${item.price}</td>
                                                <td>${item.description || 'N/A'}</td>
                                                <td>
                                                    <button class='btn btn-sm btn-warning me-1' onclick='editMenuItem("${item.id}")'>
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class='btn btn-sm btn-danger' onclick='deleteMenuItem("${item.id}")'>
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                `;
            } catch (error) {
                console.error('Menu error:', error);
                adminContent.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Error loading menu: ${error.message}
                    </div>
                `;
            }
        }

        // Menu modal helpers (Add / Edit / Delete)
        function showAddMenuModal() {
            const modalEl = document.getElementById('menuModal');
            const modal = new bootstrap.Modal(modalEl);
            modalEl.querySelector('#menuModalLabel').textContent = 'Add Menu Item';
            modalEl.querySelector('#menuId').value = '';
            modalEl.querySelector('#menuName').value = '';
            modalEl.querySelector('#menuCategory').value = '';
            modalEl.querySelector('#menuPrice').value = '';
            modalEl.querySelector('#menuImageUrl').value = '';
            modalEl.querySelector('#menuDescription').value = '';
            document.getElementById('menuImagePreview').classList.add('d-none');
            modalEl.dataset.mode = 'add';
            modal.show();
        }

        async function editMenuItem(id) {
            try {
                const response = await fetch('api.php?action=menu');
                const result = await response.json();
                const menuItems = result.menu_items || [];
                const item = menuItems.find(m => String(m.id) === String(id));
                if (!item) {
                    alert('Menu item not found');
                    return;
                }

                const modalEl = document.getElementById('menuModal');
                const modal = new bootstrap.Modal(modalEl);
                modalEl.querySelector('#menuModalLabel').textContent = 'Edit Menu Item';
                modalEl.querySelector('#menuId').value = item.id;
                modalEl.querySelector('#menuName').value = item.name || '';
                modalEl.querySelector('#menuCategory').value = item.category || '';
                modalEl.querySelector('#menuPrice').value = item.price || '';
                modalEl.querySelector('#menuImageUrl').value = item.image_url || '';
                modalEl.querySelector('#menuDescription').value = item.description || '';
                
                // Show image preview if image URL is available
                if (item.image_url) {
                    const previewDiv = document.getElementById('menuImagePreview');
                    const previewImg = document.getElementById('previewImg');
                    previewImg.src = item.image_url;
                    previewDiv.classList.remove('d-none');
                } else {
                    document.getElementById('menuImagePreview').classList.add('d-none');
                }
                
                modalEl.dataset.mode = 'edit';
                modal.show();
            } catch (error) {
                console.error('Edit menu fetch error:', error);
                alert('Failed to load menu item');
            }
        }

        async function saveMenuItem(event) {
            event && event.preventDefault();
            const modalEl = document.getElementById('menuModal');
            const id = modalEl.querySelector('#menuId').value;
            const name = modalEl.querySelector('#menuName').value.trim();
            const category = modalEl.querySelector('#menuCategory').value.trim();
            const price = modalEl.querySelector('#menuPrice').value.trim();
            const image_url = modalEl.querySelector('#menuImageUrl').value.trim();
            const description = modalEl.querySelector('#menuDescription').value.trim();

            if (!name || !category || !price) {
                alert('Please fill name, category and price');
                return;
            }

            const mode = modalEl.dataset.mode || 'add';
            const action = mode === 'add' ? 'admin_add_menu' : 'admin_update_menu';
            const payload = mode === 'add' ? 
                { name, category, price, description, image_url } : 
                { id, name, category, price, description, image_url };

            try {
                const resp = await fetch('admin_api.php?action=' + action, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await resp.json();
                if (result.success) {
                    // close modal
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal && modal.hide();
                    loadMenu();
                    try { localStorage.setItem('menu_updated', Date.now().toString()); } catch(e) { /* ignore */ }
                } else {
                    alert(result.error || 'Failed to save menu item');
                }
            } catch (error) {
                console.error('Save menu error:', error);
                alert('Error saving menu item');
            }
        }

        async function deleteMenuItem(id) {
            if (!confirm('Are you sure you want to delete this menu item?')) return;
            try {
                const resp = await fetch('admin_api.php?action=admin_delete_menu', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const result = await resp.json();
                if (result.success) {
                    loadMenu();
                    try { localStorage.setItem('menu_updated', Date.now().toString()); } catch(e) { /* ignore */ }
                } else {
                    alert(result.error || 'Failed to delete menu item');
                }
            } catch (error) {
                console.error('Delete menu error:', error);
                alert('Error deleting menu item');
            }
        }

        // Add image preview functionality
        const imageUrlInput = document.getElementById('menuImageUrl');
        if (imageUrlInput) {
            imageUrlInput.addEventListener('input', function() {
                const previewDiv = document.getElementById('menuImagePreview');
                const previewImg = document.getElementById('previewImg');
                
                if (this.value.trim()) {
                    previewImg.src = this.value.trim();
                    previewDiv.classList.remove('d-none');
                    
                    // Handle image load errors
                    previewImg.onerror = function() {
                        previewDiv.classList.add('d-none');
                    };
                } else {
                    previewDiv.classList.add('d-none');
                }
            });
        }

        // Feedback
        async function loadFeedback() {
            pageTitle.textContent = 'Feedback Management';
            
            try {
                const response = await fetch('admin_api.php?action=admin_get_activity', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({})
                });
                const result = await response.json();
                
                if (result.success) {
                    const feedback = result.activity.filter(item => item.type === 'feedback') || [];
                    
                    adminContent.innerHTML = `
                        <div class='card mb-4'>
                            <div class='card-header bg-info text-white'>
                                <i class="fas fa-comments me-2"></i>Feedback (${feedback.length})
                            </div>
                            <div class='card-body'>
                                <div class="table-responsive">
                                    <table class='table table-hover'>
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Email</th>
                                                <th>Message</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${feedback.map(item => `
                                                <tr>
                                                    <td>${item.user_name}</td>
                                                    <td>${item.email}</td>
                                                    <td>${item.message}</td>
                                                    <td>${new Date(item.created_at).toLocaleDateString()}</td>
                                                    <td>
                                                        <button class='btn btn-sm btn-danger' onclick='deleteFeedback(${item.id})'>
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    throw new Error(result.error || 'Failed to load feedback');
                }
            } catch (error) {
                console.error('Feedback error:', error);
                adminContent.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Error loading feedback: ${error.message}
                    </div>
                `;
            }
        }

        // Helper functions
        function getStatusBadgeClass(status) {
            switch (status?.toLowerCase()) {
                case 'confirmed': return 'bg-success';
                case 'pending': return 'bg-warning';
                case 'cancelled': return 'bg-danger';
                case 'completed': return 'bg-primary';
                default: return 'bg-secondary';
            }
        }

        // Update reservation status
        window.updateReservationStatus = async function(id, status) {
            try {
                const response = await fetch('admin_api.php?action=admin_update_reservation_status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, status })
                });
                const result = await response.json();
                
                if (result.success) {
                    loadReservations();
                } else {
                    alert(result.error || 'Failed to update status');
                }
            } catch (error) {
                console.error('Update reservation error:', error);
                alert('Error updating reservation');
            }
        };

        // Delete reservation
        window.deleteReservation = async function(id) {
            if (!confirm('Are you sure you want to delete this reservation?')) return;
            
            try {
                const response = await fetch('admin_api.php?action=admin_delete_activity', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const result = await response.json();
                
                if (result.success) {
                    loadReservations();
                } else {
                    alert(result.error || 'Failed to delete reservation');
                }
            } catch (error) {
                console.error('Delete reservation error:', error);
                alert('Error deleting reservation');
            }
        };

        // Update order status
        window.updateOrderStatus = async function(id) {
            const status = prompt('Enter new status (pending, confirmed, completed, cancelled):');
            if (!status) return;
            
            try {
                const response = await fetch('admin_api.php?action=admin_update_order_status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, status })
                });
                const result = await response.json();
                
                if (result.success) {
                    loadOrders();
                } else {
                    alert(result.error || 'Failed to update status');
                }
            } catch (error) {
                console.error('Update order error:', error);
                alert('Error updating order');
            }
        };

        // View order details with item names
        window.viewOrderDetails = async function(orderId) {
            try {
                const response = await fetch(`orders.php?action=details&id=${orderId}`);
                const result = await response.json();
                
                if (result.success && result.order) {
                    const order = result.order;
                    const items = result.items || [];
                    
                    const itemsHTML = items.map(item => `
                        <tr>
                            <td>${item.name || item.menu_item_id}</td>
                            <td>${item.quantity}</td>
                            <td>₹${parseFloat(item.price).toFixed(2)}</td>
                            <td>₹${(parseFloat(item.price) * item.quantity).toFixed(2)}</td>
                        </tr>
                    `).join('');
                    
                    const detailsHTML = `
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">Order #${order.id} Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p><strong>Order ID:</strong> #${order.id}</p>
                                        <p><strong>Status:</strong> <span class="badge ${getStatusBadgeClass(order.status)}">${order.status}</span></p>
                                        <p><strong>Date:</strong> ${new Date(order.created_at).toLocaleString()}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Payment Method:</strong> ${order.payment_method}</p>
                                        <p><strong>Total Amount:</strong> ₹${parseFloat(order.total_amount).toFixed(2)}</p>
                                    </div>
                                </div>
                                <hr>
                                <h6 class="mb-3"><strong>Order Items:</strong></h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Item Name</th>
                                                <th>Quantity</th>
                                                <th>Unit Price</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${itemsHTML || '<tr><td colspan="4" class="text-center">No items found</td></tr>'}
                                        </tbody>
                                    </table>
                                </div>
                                <button class="btn btn-secondary mt-3" onclick="loadOrders()">Back to Orders</button>
                            </div>
                        </div>
                    `;
                    
                    adminContent.innerHTML = detailsHTML;
                } else {
                    alert('Failed to load order details');
                }
            } catch (error) {
                console.error('View order details error:', error);
                alert('Error loading order details: ' + error.message);
            }
        };

        // Delete order
        window.deleteOrder = async function(id) {
            if (!confirm('Are you sure you want to delete this order?')) return;
            
            try {
                const response = await fetch('admin_api.php?action=admin_delete_activity', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const result = await response.json();
                
                if (result.success) {
                    loadOrders();
                } else {
                    alert(result.error || 'Failed to delete order');
                }
            } catch (error) {
                console.error('Delete order error:', error);
                alert('Error deleting order');
            }
        };

        // Delete feedback
        window.deleteFeedback = async function(id) {
            if (!confirm('Are you sure you want to delete this feedback?')) return;
            
            try {
                const response = await fetch('admin_api.php?action=admin_delete_activity', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const result = await response.json();
                
                if (result.success) {
                    loadFeedback();
                } else {
                    alert(result.error || 'Failed to delete feedback');
                }
            } catch (error) {
                console.error('Delete feedback error:', error);
                alert('Error deleting feedback');
            }
        };

        // Navigation
        document.getElementById('navDashboard').addEventListener('click', function (e) { 
            e.preventDefault(); 
            setActiveNav(this);
            loadDashboard(); 
        });
        document.getElementById('navUsers').addEventListener('click', function (e) { 
            e.preventDefault(); 
            setActiveNav(this);
            loadUsers(); 
        });
        document.getElementById('navReservations').addEventListener('click', function (e) { 
            e.preventDefault(); 
            setActiveNav(this);
            loadReservations(); 
        });
        document.getElementById('navOrders').addEventListener('click', function (e) { 
            e.preventDefault(); 
            setActiveNav(this);
            loadOrders(); 
        });
        document.getElementById('navMenu').addEventListener('click', function (e) { 
            e.preventDefault(); 
            setActiveNav(this);
            loadMenu(); 
        });
        document.getElementById('navFeedback').addEventListener('click', function (e) { 
            e.preventDefault(); 
            setActiveNav(this);
            loadFeedback(); 
        });
        document.getElementById('navLogout').addEventListener('click', function (e) {
            e.preventDefault();
            if (confirm('Are you sure you want to logout?')) {
                // Clear session
                fetch('api.php?action=logout', { method: 'POST' });
                showLoginScreen();
            }
        });

        function setActiveNav(activeElement) {
            document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
            activeElement.classList.add('active');
        }

        // Dark mode toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        darkModeToggle.addEventListener('click', function () {
            document.body.classList.toggle('dark-mode');
            
            // Update all elements
            document.querySelectorAll('.sidebar, .admin-header, .card, main, table').forEach(el => {
                el.classList.toggle('dark-mode');
            });
            
            // Update button
            if (document.body.classList.contains('dark-mode')) {
                darkModeToggle.classList.remove('btn-outline-light');
                darkModeToggle.classList.add('btn-outline-warning');
                darkModeToggle.innerHTML = '<i class="fa fa-sun"></i> Light Mode';
            } else {
                darkModeToggle.classList.remove('btn-outline-warning');
                darkModeToggle.classList.add('btn-outline-light');
                darkModeToggle.innerHTML = '<i class="fa fa-moon"></i> Dark Mode';
            }
        });
    </script>
    <!-- Site UI JS (animations & micro-interactions) -->
    <script src="assets/js/ui.js" defer></script>
</body>

</html>