<?php
require_once 'api/config.php'; // Database connection

// Fetching stats
try {
    if ($pdo) {
        // Total Users
        $totalUsersStmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
        $totalUsers = $totalUsersStmt->fetchColumn();

        // Total Resumes
        $totalResumesStmt = $pdo->query("SELECT COUNT(*) as count FROM resumes");
        $totalResumes = $totalResumesStmt->fetchColumn();

        // Total Sales
        $totalSalesStmt = $pdo->query("SELECT SUM(amount) as total FROM transactions WHERE status = 'completed'");
        $totalSales = $totalSalesStmt->fetchColumn() ?? 0;

        // Pending Templates
        $pendingTemplatesStmt = $pdo->query("SELECT COUNT(*) as count FROM templates WHERE status = 'pending'");
        $pendingTemplates = $pendingTemplatesStmt->fetchColumn();

        // Fetching chart data
        $salesQuery = "
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month, 
                SUM(amount) as total_sales
            FROM transactions 
            WHERE status = 'completed' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 7 MONTH)
            GROUP BY month
            ORDER BY month ASC";
        $salesStmt = $pdo->query($salesQuery);
        $salesData = $salesStmt->fetchAll(PDO::FETCH_ASSOC);

        $salesLabels = [];
        $salesValues = [];
        foreach ($salesData as $row) {
            $salesLabels[] = date("M", strtotime($row['month'] . "-01"));
            $salesValues[] = $row['total_sales'];
        }

        $usersQuery = "
            SELECT 
                WEEK(created_at, 1) as week, 
                COUNT(*) as new_users
            FROM users
            WHERE role = 'user' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 4 WEEK)
            GROUP BY week
            ORDER BY week ASC";
        $usersStmt = $pdo->query($usersQuery);
        $usersData = $usersStmt->fetchAll(PDO::FETCH_ASSOC);

        $userLabels = [];
        $userValues = [];
        foreach ($usersData as $row) {
            $userLabels[] = "Week " . $row['week'];
            $userValues[] = $row['new_users'];
        }
    } else {
        // Mock data for Demo Mode
        $totalUsers = 1250;
        $totalResumes = 3420;
        $totalSales = 15420.50;
        $pendingTemplates = 12;
        $salesLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
        $salesValues = [1200, 1500, 1100, 1800, 2200, 2500];
        $userLabels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
        $userValues = [45, 52, 38, 65];
    }
} catch (PDOException $e) {
    // Handle potential database errors gracefully
    $error = "Database error: " . $e->getMessage();
    // You might want to log this error
    $totalUsers = $totalResumes = $totalSales = $pendingTemplates = 'N/A';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AI Resume Maker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            color: #111827;
            overflow-x: hidden;
        }

        /* ========== ADMIN LAYOUT ========== */
        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* ========== SIDEBAR (Fixed Left) ========== */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 100;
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

        /* Navigation Menu */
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
            background: #2563eb;
            color: white;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .nav-icon {
            font-size: 20px;
        }

        /* Logout section */
        .nav-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 24px 32px;
        }

        /* Top Bar */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-title h1 {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
        }

        .page-title p {
            font-size: 14px;
            color: #6b7280;
            margin-top: 4px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 8px 20px;
            border-radius: 40px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            background: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        /* ========== STATS CARDS ========== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: #2563eb;
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            background: #eff6ff;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: #111827;
        }

        .stat-label {
            font-size: 14px;
            color: #6b7280;
            margin-top: 4px;
        }

        .stat-change {
            font-size: 12px;
            margin-top: 8px;
        }

        .stat-change.positive {
            color: #10b981;
        }

        /* ========== CHARTS SECTION ========== */
        .charts-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        .chart-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }

        .chart-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 24px;
            color: #111827;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        canvas {
            max-height: 250px;
        }

        /* ========== RECENT ACTIVITY ========== */
        .activity-section {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            margin-bottom: 32px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h3 {
            font-size: 18px;
            font-weight: 700;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .activity-icon.user { background: #dbeafe; color: #1e40af; }
        .activity-icon.template { background: #fef3c7; color: #b45309; }
        .activity-icon.payment { background: #d1fae5; color: #065f46; }
        .activity-icon.approved { background: #d1fae5; color: #10b981; }
        .activity-icon.rejected { background: #fee2e2; color: #dc2626; }

        .activity-details {
            flex: 1;
        }

        .activity-text {
            font-size: 14px;
            font-weight: 500;
            color: #111827;
        }

        .activity-time {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 2px;
        }

        /* ========== QUICK ACTIONS ========== */
        .quick-actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .quick-btn {
            background: #f3f4f6;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quick-btn:hover {
            background: #1e3a8a;
            color: white;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                width: 80px;
            }
            
            .sidebar .sidebar-logo span,
            .sidebar .sidebar-subtitle,
            .nav-link span:not(.nav-icon) {
                display: none;
            }
            
            .nav-link {
                justify-content: center;
                padding: 12px;
            }
            
            .main-content {
                margin-left: 80px;
            }
            
            .charts-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="admin_dashboard.php" class="sidebar-logo">AI Resume <span>Admin</span></a>
                <div class="sidebar-subtitle">Control Panel</div>
            </div>
            
            <nav class="nav-menu">
                <div class="nav-item">
                    <a href="admin_dashboard.php" class="nav-link active">
                        <span class="nav-icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="admin_users.php" class="nav-link">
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

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="page-title">
                    <h1>Admin Dashboard</h1>
                    <p>Welcome back, Admin</p>
                </div>
                <div class="admin-info">
                    <div class="admin-avatar">👑</div>
                    <div>
                        <div style="font-weight: 600;">Admin User</div>
                        <div style="font-size: 12px; color: #6b7280;">admin@resumemaker.com</div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <!-- Total Users -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="color: #3b82f6; background: #dbeafe;">👥</div>
                        <span class="stat-label">Total Users</span>
                    </div>
                    <div class="stat-value"><?php echo htmlspecialchars($totalUsers); ?></div>
                </div>
                <!-- Total Resumes -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="color: #10b981; background: #d1fae5;">📄</div>
                        <span class="stat-label">Total Resumes</span>
                    </div>
                    <div class="stat-value"><?php echo htmlspecialchars($totalResumes); ?></div>
                </div>
                <!-- Total Sales -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="color: #8b5cf6; background: #ede9fe;">💰</div>
                        <span class="stat-label">Total Sales</span>
                    </div>
                    <div class="stat-value">$<?php echo number_format($totalSales, 2); ?></div>
                </div>
                <!-- Pending Templates -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="color: #f59e0b; background: #fef3c7;">⏳</div>
                        <span class="stat-label">Pending Templates</span>
                    </div>
                    <div class="stat-value"><?php echo htmlspecialchars($pendingTemplates); ?></div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-section">
                <div class="chart-card">
                    <div class="chart-title">📈 User Growth (Last 6 Months)</div>
                    <canvas id="userChart"></canvas>
                </div>
                <div class="chart-card">
                    <div class="chart-title">💰 Revenue Overview (Last 6 Months)</div>
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="activity-section">
                <div class="section-header">
                    <h3>🔄 Recent Activity</h3>
                </div>
                <div class="activity-list" id="activityList">
                    <!-- Activity items will be loaded here -->
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <button class="quick-btn" onclick="location.href='admin_pending_templates.php'">
                    ⏳ Review Pending Templates
                </button>
                <button class="quick-btn" onclick="location.href='admin_users.php'">
                    👥 Manage Users
                </button>
                <button class="quick-btn" onclick="location.href='admin_templates.php'">
                    📄 View All Templates
                </button>
            </div>
        </main>
    </div>

    <script>
        // Auth Guard
        function checkAuth() {
            const isAdminLoggedIn = localStorage.getItem('isAdminLoggedIn');
            if (isAdminLoggedIn !== 'true') {
                window.location.href = 'admin_login.php';
            }
        }
        checkAuth();

        document.addEventListener('DOMContentLoaded', function() {
            // Sales Chart
            const salesData = {
                labels: <?php echo json_encode($salesLabels); ?>,
                datasets: [{
                    label: 'Monthly Sales',
                    data: <?php echo json_encode($salesValues); ?>,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            };

            // User Signups Chart
            const userSignupsData = {
                labels: <?php echo json_encode($userLabels); ?>,
                datasets: [{
                    label: 'New Users',
                    data: <?php echo json_encode($userValues); ?>,
                    backgroundColor: ['#3b82f6', '#10b981', '#ef4444', '#f59e0b'],
                }]
            };

            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            new Chart(revenueCtx, {
                type: 'line',
                data: salesData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // User Growth Chart
            const usersCtx = document.getElementById('userChart').getContext('2d');
            new Chart(usersCtx, {
                type: 'doughnut',
                data: userSignupsData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                    }
                }
            });

            // Load Activities
            loadActivities();
        });

        function loadActivities() {
            const list = document.getElementById('activityList');
            const activities = [
                { type: 'user', text: 'New user registered: Sarah Johnson', time: '2 hours ago' },
                { type: 'template', text: 'New template submitted: Modern Tech', time: '4 hours ago' },
                { type: 'payment', text: 'Payment received: $8.00 from Michael Chen', time: '5 hours ago' },
                { type: 'approved', text: 'Template approved: Professional Pro', time: '1 day ago' },
                { type: 'rejected', text: 'Template rejected: Messy Design', time: '1 day ago' }
            ];

            list.innerHTML = activities.map(act => `
                <div class="activity-item">
                    <div class="activity-icon ${act.type}">
                        ${act.type === 'user' ? '👤' : act.type === 'template' ? '📄' : act.type === 'payment' ? '💰' : act.type === 'approved' ? '✅' : '❌'}
                    </div>
                    <div class="activity-details">
                        <div class="activity-text">${act.text}</div>
                        <div class="activity-time">${act.time}</div>
                    </div>
                </div>
            `).join('');
        }

        function handleLogout() {
            if (confirm('Are you sure you want to logout from Admin Panel?')) {
                localStorage.removeItem('isAdminLoggedIn');
                localStorage.removeItem('adminSession');
                window.location.href = 'home.php';
            }
        }
    </script>
</body>
</html>