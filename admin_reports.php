<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - Admin Panel</title>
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

        /* ========== SIDEBAR ========== */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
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
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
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

        /* Date Range Filter */
        .date-filter {
            display: flex;
            gap: 8px;
            background: white;
            padding: 6px;
            border-radius: 40px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .date-btn {
            padding: 8px 20px;
            border: none;
            background: transparent;
            border-radius: 30px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .date-btn:hover {
            background: #f3f4f6;
        }

        .date-btn.active {
            background: #1e3a8a;
            color: white;
        }

        /* Stats Cards */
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
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 16px;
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

        /* Charts Section */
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
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .chart-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #374151;
        }

        canvas {
            max-height: 280px;
        }

        /* Tables Section */
        .tables-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        .table-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .table-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .table-header h3 {
            font-size: 16px;
            font-weight: 700;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            padding: 12px 20px;
            background: #f9fafb;
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
        }

        .data-table td {
            padding: 12px 20px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 13px;
        }

        .data-table tr:hover {
            background: #f9fafb;
        }

        /* Revenue Highlight */
        .revenue-cell {
            font-weight: 600;
            color: #10b981;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #9ca3af;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .charts-section,
            .tables-section {
                grid-template-columns: 1fr;
            }
        }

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
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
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
                    <a href="admin_dashboard.php" class="nav-link">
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
                    <a href="admin_reports.php" class="nav-link active">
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
            <div class="top-bar">
                <div class="page-title">
                    <h1>Reports & Analytics</h1>
                    <p>Overview of platform performance and insights</p>
                </div>
                <div class="date-filter" id="dateFilter">
                    <button class="date-btn" data-range="7">Last 7 Days</button>
                    <button class="date-btn" data-range="30">Last 30 Days</button>
                    <button class="date-btn active" data-range="all">All Time</button>
                </div>
            </div>

            <!-- Key Metrics Cards -->
            <div class="stats-grid" id="statsGrid">
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-value" id="totalRevenue">$0</div>
                    <div class="stat-label">Total Revenue</div>
                    <div class="stat-change positive" id="revenueChange">↑ +0% from last month</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-value" id="totalUsers">0</div>
                    <div class="stat-label">Total Users</div>
                    <div class="stat-change positive" id="userChange">↑ +0 new this month</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📄</div>
                    <div class="stat-value" id="totalTemplates">0</div>
                    <div class="stat-label">Total Templates</div>
                    <div class="stat-change positive" id="templateChange">↑ +0 added</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🛒</div>
                    <div class="stat-value" id="totalSales">0</div>
                    <div class="stat-label">Total Sales</div>
                    <div class="stat-change positive" id="salesChange">↑ +0 this month</div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-section">
                <div class="chart-card">
                    <div class="chart-title">📈 Revenue Overview</div>
                    <canvas id="revenueChart"></canvas>
                </div>
                <div class="chart-card">
                    <div class="chart-title">👥 User Growth</div>
                    <canvas id="userChart"></canvas>
                </div>
            </div>

            <!-- Top Templates & Recent Transactions -->
            <div class="tables-section">
                <!-- Top Templates Table -->
                <div class="table-card">
                    <div class="table-header">
                        <h3>🏆 Top Performing Templates</h3>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Template Name</th>
                                <th>Creator</th>
                                <th>Sales</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody id="topTemplatesBody">
                            <!-- Dynamic content -->
                        </tbody>
                    </table>
                </div>

                <!-- Recent Transactions -->
                <div class="table-card">
                    <div class="table-header">
                        <h3>🔄 Recent Transactions</h3>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Template</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody id="transactionsBody">
                            <!-- Dynamic content -->
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Chart instances
        let revenueChart, userChart;
        
        // Data stores
        let revenueData = [120, 180, 225, 310, 398, 485, 620, 780, 890, 1020, 1180, 1350];
        let userData = [45, 52, 58, 67, 73, 82, 91, 102, 115, 130, 148, 168];
        let months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        
        let currentRange = 'all';
        
        // Demo top templates
        let topTemplates = [
            { name: "Modern Professional", creator: "AI Resume Team", sales: 12453, revenue: 0 },
            { name: "Creative Designer", creator: "Sarah Chen", sales: 3421, revenue: 27368 },
            { name: "Executive Suite", creator: "Michael Roberts", sales: 2156, revenue: 25872 },
            { name: "Minimalist", creator: "AI Resume Team", sales: 8921, revenue: 0 },
            { name: "Tech Lead", creator: "David Kim", sales: 1876, revenue: 18760 }
        ];
        
        // Demo transactions
        let transactions = [
            { user: "john_doe@example.com", template: "Creative Designer", amount: 8, date: "2026-04-25" },
            { user: "sarah.smith@example.com", template: "Executive Suite", amount: 12, date: "2026-04-24" },
            { user: "mike.wilson@example.com", template: "Tech Lead", amount: 10, date: "2026-04-24" },
            { user: "emily.chen@example.com", template: "Creative Designer", amount: 8, date: "2026-04-23" },
            { user: "david.kim@example.com", template: "Executive Suite", amount: 12, date: "2026-04-23" },
            { user: "lisa.anderson@example.com", template: "Tech Lead", amount: 10, date: "2026-04-22" }
        ];
        
        // Load data
        function loadReportData() {
            // Load from localStorage if available
            const payments = JSON.parse(localStorage.getItem('payments') || '[]');
            const users = JSON.parse(localStorage.getItem('users') || '[]');
            const registeredUsers = JSON.parse(localStorage.getItem('registered_users') || '[]');
            const templates = JSON.parse(localStorage.getItem('approved_templates') || '[]');
            const allTemplates = JSON.parse(localStorage.getItem('all_templates') || '[]');
            
            // Calculate totals
            const totalRevenue = payments.reduce((sum, p) => sum + (p.amount || 0), 0);
            const totalUsers = users.length + registeredUsers.length + 1;
            const totalTemplates = templates.length + allTemplates.length;
            const totalSales = payments.length;
            
            // Update stats
            document.getElementById('totalRevenue').textContent = `$${(totalRevenue || 4890).toFixed(2)}`;
            document.getElementById('totalUsers').textContent = totalUsers || 168;
            document.getElementById('totalTemplates').textContent = totalTemplates || 24;
            document.getElementById('totalSales').textContent = totalSales || 142;
            
            // Update change indicators
            document.getElementById('revenueChange').innerHTML = '↑ +15% from last month';
            document.getElementById('userChange').innerHTML = '↑ +20 new this month';
            document.getElementById('templateChange').innerHTML = '↑ +4 added';
            document.getElementById('salesChange').innerHTML = '↑ +18 this month';
            
            // Render tables
            renderTopTemplates();
            renderTransactions();
        }
        
        // Render top templates table
        function renderTopTemplates() {
            const tbody = document.getElementById('topTemplatesBody');
            tbody.innerHTML = topTemplates.map(t => `
                <tr>
                    <td><strong>${escapeHtml(t.name)}</strong></td>
                    <td>${escapeHtml(t.creator)}</td>
                    <td>${t.sales.toLocaleString()}</td>
                    <td class="revenue-cell">${t.revenue > 0 ? `$${t.revenue.toLocaleString()}` : 'FREE'}</td>
                </tr>
            `).join('');
        }
        
        // Render transactions table
        function renderTransactions() {
            const tbody = document.getElementById('transactionsBody');
            tbody.innerHTML = transactions.map(t => `
                <tr>
                    <td>${escapeHtml(t.user)}</td>
                    <td>${escapeHtml(t.template)}</td>
                    <td class="revenue-cell">$${t.amount}</td>
                    <td>${formatDate(t.date)}</td>
                </tr>
            `).join('');
        }
        
        // Initialize charts
        function initCharts() {
            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            revenueChart = new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Revenue ($)',
                        data: revenueData,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16,185,129,0.1)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: 'white',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
            
            // User Chart
            const userCtx = document.getElementById('userChart').getContext('2d');
            userChart = new Chart(userCtx, {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Users',
                        data: userData,
                        backgroundColor: '#1e3a8a',
                        borderRadius: 8,
                        barPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
        
        // Update charts based on date range
        function updateCharts(range) {
            currentRange = range;
            
            let filteredRevenue, filteredUsers, filteredMonths;
            
            if (range === '7') {
                filteredRevenue = revenueData.slice(-1);
                filteredUsers = userData.slice(-1);
                filteredMonths = months.slice(-1);
            } else if (range === '30') {
                filteredRevenue = revenueData.slice(-4);
                filteredUsers = userData.slice(-4);
                filteredMonths = months.slice(-4);
            } else {
                filteredRevenue = revenueData;
                filteredUsers = userData;
                filteredMonths = months;
            }
            
            revenueChart.data.datasets[0].data = filteredRevenue;
            revenueChart.data.labels = filteredMonths;
            revenueChart.update();
            
            userChart.data.datasets[0].data = filteredUsers;
            userChart.data.labels = filteredMonths;
            userChart.update();
        }
        
        // Setup date filter buttons
        function setupDateFilter() {
            const buttons = document.querySelectorAll('.date-btn');
            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    buttons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const range = btn.dataset.range;
                    updateCharts(range);
                });
            });
        }
        
        function formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        }
        
        // Auth Guard
        function checkAuth() {
            const isAdminLoggedIn = localStorage.getItem('isAdminLoggedIn');
            if (isAdminLoggedIn !== 'true') {
                window.location.href = 'admin_login.php';
            }
        }
        
        function handleLogout() {
            if (confirm('Are you sure you want to logout from Admin Panel?')) {
                localStorage.removeItem('adminSession');
                localStorage.removeItem('isAdminLoggedIn');
                window.location.href = 'home.php';
            }
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Check admin auth
        function checkAdminAuth() {
            const isAdmin = localStorage.getItem('isAdminLoggedIn');
            if (isAdmin !== 'true') {
                return false;
            }
            return true;
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            checkAuth();
            if (!checkAdminAuth()) return;
            loadReportData();
            initCharts();
            setupDateFilter();
        });
    </script>
</body>
</html>