<?php
require_once 'api/config.php';

// Handle Add/Edit/Delete Actions
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete User
    if (isset($_POST['delete_user'])) {
        $userId = $_POST['user_id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $message = "User deleted successfully!";
        } catch (PDOException $e) {
            $message = "Error deleting user: " . $e->getMessage();
        }
    }
    // You can add more actions like 'add_user' or 'edit_user' here
}

// Fetch users from the database
try {
    $stmt = $pdo->query("SELECT id, fullname, email, role, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Could not fetch users: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        /* Standardized Sidebar */

        .sidebar-logo {
            padding: 0 24px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 24px;
        }

        .sidebar-logo h2 {
            font-size: 20px;
            font-weight: 700;
        }

        .sidebar-logo span {
            color: #667eea;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 4px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.2s;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar-menu .active a {
            background: rgba(102, 126, 234, 0.2);
            color: #667eea;
            border-left: 3px solid #667eea;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 24px;
            left: 0;
            right: 0;
            padding: 0 24px;
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: #ef4444;
            color: white;
        }

        /* Standardized Sidebar from Dashboard */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 100;
            padding: 0;
        }

        .sidebar-header {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-logo {
            font-size: 22px;
            font-weight: 800;
            color: white;
            text-decoration: none;
            display: block;
            margin-bottom: 4px;
        }

        .sidebar-logo span {
            color: #e91e63;
        }

        .sidebar-subtitle {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 8px;
        }

        .nav-menu {
            padding: 20px 0;
        }

        .nav-item {
            margin: 4px 16px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.2s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .nav-link.active {
            background: #1e3a8a;
            color: white;
        }

        .nav-icon {
            font-size: 20px;
        }

        .nav-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .main-content {
            margin-left: 280px;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 24px 32px;
        }

        /* Top Header */
        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 28px;
            color: #111827;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #6b7280;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #111827;
        }

        .stat-trend {
            font-size: 12px;
            color: #10b981;
            margin-top: 8px;
        }

        /* Search & Filter Bar */
        .search-bar {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .search-input {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-input input {
            width: 100%;
            padding: 12px 16px 12px 40px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
        }

        .search-input .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
        }

        .filter-group {
            display: flex;
            gap: 10px;
        }

        .filter-btn {
            padding: 8px 16px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.2s;
        }

        .filter-btn.active {
            background: #1e3a8a;
            color: white;
            border-color: #1e3a8a;
        }

        /* Users Table */
        .users-table-container {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #f3f4f6;
        }

        th {
            font-weight: 600;
            color: #374151;
            font-size: 13px;
            background: #f9fafb;
        }

        td {
            font-size: 14px;
            color: #4b5563;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-active {
            background: #d1fae5;
            color: #065f46;
        }

        .status-blocked {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            font-size: 16px;
        }

        .action-view {
            background: #e0e7ff;
            color: #1e3a8a;
        }

        .action-block {
            background: #fef3c7;
            color: #92400e;
        }

        .action-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-icon:hover {
            transform: scale(1.05);
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            display: none;
        }

        .modal {
            background: white;
            padding: 32px;
            border-radius: 16px;
            max-width: 400px;
            text-align: center;
        }

        .modal h3 {
            margin-bottom: 12px;
        }

        .modal-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 24px;
        }

        .modal-confirm {
            background: #dc2626;
            color: white;
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .modal-cancel {
            background: #e5e7eb;
            color: #374151;
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #111827;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 14px;
            z-index: 1000;
            animation: slideIn 0.3s ease;
            display: none;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                width: 80px;
            }
            .sidebar-logo h2, .sidebar-menu a span {
                display: none;
            }
            .sidebar-menu a {
                justify-content: center;
                padding: 12px;
            }
            .main-content {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px 16px;
            }
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            .search-bar {
                flex-direction: column;
            }
        }

        .alert-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <a href="admin_dashboard.php" class="sidebar-logo">AI Resume <span>Admin</span></a>
            <div class="sidebar-subtitle">Control Panel</div>
        </div>
        
        <nav class="nav-menu">
            <div class="nav-item">
                <a href="admin_dashboard.php" class="nav-link">
                    <span class="nav-icon">📊</span>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="admin_users.php" class="nav-link active">
                    <span class="nav-icon">👥</span>
                    <span>Users</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="admin_templates.php" class="nav-link">
                    <span class="nav-icon">📄</span>
                    <span>Templates</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="admin_pending_templates.php" class="nav-link">
                    <span class="nav-icon">⏳</span>
                    <span>Pending Templates</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="admin_reports.php" class="nav-link">
                    <span class="nav-icon">📈</span>
                    <span>Reports</span>
                </a>
            </div>
            <div class="nav-footer">
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="handleLogout()">
                        <span class="nav-icon">🚪</span>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <h1>👥 User Management</h1>
            <p>Manage all registered users</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Users</div>
                <div class="stat-value" id="totalUsers">0</div>
                <div class="stat-trend">📈 +12 this month</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Active Users</div>
                <div class="stat-value" id="activeUsers">0</div>
                <div class="stat-trend">✅ Active accounts</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">New This Month</div>
                <div class="stat-value" id="newUsers">0</div>
                <div class="stat-trend">📅 Last 30 days</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Blocked Users</div>
                <div class="stat-value" id="blockedUsers">0</div>
                <div class="stat-trend">🚫 Restricted</div>
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <div class="search-bar">
            <div class="search-input">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Search by name or email...">
            </div>
            <div class="filter-group">
                <button class="filter-btn active" data-filter="all">All Users</button>
                <button class="filter-btn" data-filter="active">Active</button>
                <button class="filter-btn" data-filter="blocked">Blocked</button>
            </div>
        </div>

        <!-- Users Table -->
        <div class="users-table-container">
            <?php if ($message): ?>
                <div class="alert-message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Join Date</th>
                        <th>Resumes</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    <!-- Dynamic content -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal">
            <h3>Delete User</h3>
            <p>Are you sure you want to delete <strong id="deleteUserName"></strong>?<br>This action cannot be undone.</p>
            <div class="modal-buttons">
                <button class="modal-cancel" onclick="closeDeleteModal()">Cancel</button>
                <button class="modal-confirm" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast"></div>

    <script>
        // Auth Guard
        function checkAuth() {
            const isAdminLoggedIn = localStorage.getItem('isAdminLoggedIn');
            if (isAdminLoggedIn !== 'true') {
                window.location.href = 'admin_login.php';
            }
        }
        checkAuth();

        // Sample user data
        let users = [
            { id: 1, name: 'Sarah Johnson', email: 'sarah@example.com', joinDate: '2024-01-15', resumes: 5, status: 'active', avatar: 'S' },
            { id: 2, name: 'Michael Chen', email: 'michael@example.com', joinDate: '2024-01-10', resumes: 3, status: 'active', avatar: 'M' },
            { id: 3, name: 'Emma Williams', email: 'emma@example.com', joinDate: '2024-01-05', resumes: 8, status: 'active', avatar: 'E' },
            { id: 4, name: 'James Brown', email: 'james@example.com', joinDate: '2023-12-28', resumes: 2, status: 'blocked', avatar: 'J' },
            { id: 5, name: 'Lisa Davis', email: 'lisa@example.com', joinDate: '2023-12-20', resumes: 4, status: 'active', avatar: 'L' },
            { id: 6, name: 'David Wilson', email: 'david@example.com', joinDate: '2023-12-15', resumes: 1, status: 'active', avatar: 'D' },
            { id: 7, name: 'Maria Garcia', email: 'maria@example.com', joinDate: '2023-12-10', resumes: 6, status: 'blocked', avatar: 'M' },
            { id: 8, name: 'Robert Taylor', email: 'robert@example.com', joinDate: '2023-12-05', resumes: 3, status: 'active', avatar: 'R' }
        ];

        let currentFilter = 'all';
        let searchTerm = '';
        let deleteTargetId = null;

        // Update stats
        function updateStats() {
            const total = users.length;
            const active = users.filter(u => u.status === 'active').length;
            const blocked = users.filter(u => u.status === 'blocked').length;
            const currentMonth = new Date().getMonth();
            const newUsers = users.filter(u => new Date(u.joinDate).getMonth() === currentMonth).length;
            
            document.getElementById('totalUsers').textContent = total;
            document.getElementById('activeUsers').textContent = active;
            document.getElementById('blockedUsers').textContent = blocked;
            document.getElementById('newUsers').textContent = newUsers;
        }

        // Render users table
        function renderUsers() {
            let filteredUsers = users.filter(user => {
                // Apply status filter
                if (currentFilter === 'active' && user.status !== 'active') return false;
                if (currentFilter === 'blocked' && user.status !== 'blocked') return false;
                
                // Apply search filter
                if (searchTerm) {
                    const searchLower = searchTerm.toLowerCase();
                    return user.name.toLowerCase().includes(searchLower) || 
                           user.email.toLowerCase().includes(searchLower);
                }
                
                return true;
            });
            
            const tbody = document.getElementById('usersTableBody');
            
            if (filteredUsers.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 40px;">No users found</td></tr>';
                return;
            }
            
            tbody.innerHTML = filteredUsers.map(user => `
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="user-avatar">${user.avatar}</div>
                            <span style="font-weight: 500;">${escapeHtml(user.name)}</span>
                        </div>
                    </td>
                    <td>${escapeHtml(user.email)}</td>
                    <td>${formatDate(user.joinDate)}</td>
                    <td>${user.resumes}</td>
                    <td>
                        <span class="status-badge status-${user.status === 'active' ? 'active' : 'blocked'}">
                            ${user.status === 'active' ? '✅ Active' : '🚫 Blocked'}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-icon action-view" title="View Details">👁️</button>
                            <button class="action-icon action-edit" title="Edit User">✏️</button>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" name="delete_user" class="action-icon action-delete" title="Delete User" onclick="return confirm('Are you sure you want to delete this user?');">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Toggle block/unblock user
        function toggleBlockUser(userId) {
            const user = users.find(u => u.id === userId);
            if (user) {
                user.status = user.status === 'active' ? 'blocked' : 'active';
                updateStats();
                renderUsers();
                showToast(`${user.name} ${user.status === 'active' ? 'unblocked' : 'blocked'} successfully`, 'success');
            }
        }

        // Open delete modal
        function openDeleteModal(userId, userName) {
            deleteTargetId = userId;
            document.getElementById('deleteUserName').textContent = userName;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        // Confirm delete
        function confirmDelete() {
            if (deleteTargetId) {
                const index = users.findIndex(u => u.id === deleteTargetId);
                if (index !== -1) {
                    const deleted = users.splice(index, 1)[0];
                    updateStats();
                    renderUsers();
                    showToast(`${deleted.name} deleted successfully`, 'success');
                }
            }
            closeDeleteModal();
        }

        // Close delete modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteTargetId = null;
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }

        // Escape HTML
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        // Show toast
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.style.backgroundColor = type === 'error' ? '#ef4444' : type === 'success' ? '#10b981' : '#1e3a8a';
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        // Logout
        function handleLogout() {
            if (confirm('Are you sure you want to logout from Admin Panel?')) {
                localStorage.removeItem('adminSession');
                localStorage.removeItem('isAdminLoggedIn');
                window.location.href = 'home.php';
            }
        }

        // Check admin auth
        function checkAdminAuth() {
            const isAdmin = localStorage.getItem('isAdminLoggedIn');
            if (isAdmin !== 'true') {
                window.location.href = 'admin_login.php';
            }
        }

        // Initialize
        function init() {
            checkAdminAuth();
            updateStats();
            renderUsers();
            
            // Search event
            document.getElementById('searchInput').addEventListener('input', (e) => {
                searchTerm = e.target.value;
                renderUsers();
            });
            
            // Filter buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    currentFilter = btn.dataset.filter;
                    renderUsers();
                });
            });
        }

        init();
    </script>
</body>
</html>