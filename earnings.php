<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Earnings - AI Resume Maker</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #1e3a8a 0%, #667eea 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            cursor: pointer;
            letter-spacing: -0.5px;
        }

        .nav-buttons {
            display: flex;
            gap: 12px;
        }

        .nav-btn {
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            font-size: 14px;
        }

        .nav-dashboard {
            background: linear-gradient(135deg, #1e3a8a 0%, #667eea 100%);
            color: white;
        }

        .nav-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30,58,138,0.3);
        }

        .nav-logout {
            background: transparent;
            border: 1.5px solid #ef4444;
            color: #ef4444;
            cursor: pointer;
        }

        .nav-logout:hover {
            background: #ef4444;
            color: white;
        }

        /* ===== MAIN CONTAINER ===== */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 40px 32px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 32px;
            color: white;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .page-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
        }

        /* ===== EARNINGS SUMMARY CARDS ===== */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .summary-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .summary-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .card-label {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-value {
            font-size: 36px;
            font-weight: 800;
            color: #1e3a8a;
        }

        .card-sub {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 8px;
        }

        .card-trend-up {
            color: #10b981;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 8px;
        }

        /* ===== CHART SECTION ===== */
        .chart-section {
            background: white;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 32px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .chart-header h3 {
            font-size: 18px;
            color: #111827;
        }

        .chart-period {
            display: flex;
            gap: 8px;
        }

        .period-btn {
            padding: 6px 16px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 20px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .period-btn.active {
            background: #1e3a8a;
            color: white;
            border-color: #1e3a8a;
        }

        canvas {
            max-height: 300px;
            width: 100%;
        }

        /* ===== TRANSACTIONS TABLE ===== */
        .transactions-section {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .transactions-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .transactions-header h3 {
            font-size: 18px;
            color: #111827;
        }

        .table-container {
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

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .amount-positive {
            color: #10b981;
            font-weight: 600;
        }

        /* ===== ACTION BUTTONS ===== */
        .action-buttons {
            display: flex;
            gap: 16px;
            margin-top: 32px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3a8a 0%, #667eea 100%);
            color: white;
            padding: 12px 32px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30,58,138,0.3);
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid #1e3a8a;
            color: #1e3a8a;
            padding: 12px 32px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-secondary:hover {
            background: #1e3a8a;
            color: white;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
        }

        .empty-icon {
            font-size: 64px;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 24px;
            color: #111827;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #6b7280;
            margin-bottom: 24px;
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
        @media (max-width: 768px) {
            .container {
                padding: 24px 20px;
            }
            
            .summary-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .card-value {
                font-size: 28px;
            }
            
            th, td {
                padding: 10px 8px;
                font-size: 12px;
            }
            
            .nav-container {
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo" onclick="window.location.href='home.php'">
                ✨ AI Resume Maker
            </div>
            <div class="nav-buttons">
                <a href="user_profile.php" class="nav-btn nav-dashboard">📊 Dashboard</a>
                <button onclick="logout()" class="nav-btn nav-logout">🚪 Logout</button>
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="container" id="mainContainer">
        <!-- Dynamic content loaded here -->
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>

    <script>
        let earningsChart = null;
        let currentPeriod = 'month';

        // Sample earnings data
        let earningsData = {
            totalEarnings: 124.50,
            thisMonthEarnings: 45.75,
            totalSales: 28,
            pendingEarnings: 12.50,
            monthlyData: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                earnings: [0, 0, 0, 0, 12.50, 18.25, 24.75, 15.50, 28.00, 32.50, 45.75, 124.50],
                sales: [0, 0, 0, 0, 3, 5, 7, 4, 8, 9, 12, 28]
            },
            weeklyData: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                earnings: [32.50, 45.75, 28.00, 18.25],
                sales: [9, 12, 7, 5]
            },
            transactions: [
                { id: 1, template: 'Modern Pro', date: '2024-01-20', amount: 3.50, status: 'completed' },
                { id: 2, template: 'Creative Designer', date: '2024-01-18', amount: 4.99, status: 'completed' },
                { id: 3, template: 'Tech Developer', date: '2024-01-15', amount: 5.99, status: 'completed' },
                { id: 4, template: 'Executive Suite', date: '2024-01-12', amount: 9.99, status: 'pending' },
                { id: 5, template: 'Modern Pro', date: '2024-01-10', amount: 3.50, status: 'completed' },
                { id: 6, template: 'Academic CV', date: '2024-01-08', amount: 7.99, status: 'completed' },
                { id: 7, template: 'Creative Designer', date: '2024-01-05', amount: 4.99, status: 'completed' },
                { id: 8, template: 'Modern Pro', date: '2024-01-03', amount: 3.50, status: 'completed' }
            ]
        };

        // Check auth
        function checkAuth() {
            if (!localStorage.getItem('userLoggedIn') && !localStorage.getItem('user')) {
                window.location.href = 'login.php';
            }
        }

        // Format currency
        function formatCurrency(amount) {
            return `$${amount.toFixed(2)}`;
        }

        // Render summary cards
        function renderSummary() {
            return `
                <div class="summary-grid">
                    <div class="summary-card">
                        <div class="card-label">
                            💰 Total Earnings
                        </div>
                        <div class="card-value">${formatCurrency(earningsData.totalEarnings)}</div>
                        <div class="card-trend-up">📈 +32% from last month</div>
                    </div>
                    <div class="summary-card">
                        <div class="card-label">
                            📅 This Month
                        </div>
                        <div class="card-value">${formatCurrency(earningsData.thisMonthEarnings)}</div>
                        <div class="card-sub">vs $38.50 last month</div>
                    </div>
                    <div class="summary-card">
                        <div class="card-label">
                            📊 Total Sales
                        </div>
                        <div class="card-value">${earningsData.totalSales}</div>
                        <div class="card-sub">templates sold</div>
                    </div>
                    <div class="summary-card">
                        <div class="card-label">
                            ⏳ Pending Earnings
                        </div>
                        <div class="card-value">${formatCurrency(earningsData.pendingEarnings)}</div>
                        <div class="card-sub">awaiting clearance</div>
                    </div>
                </div>
            `;
        }

        // Render chart
        function renderChart() {
            const data = currentPeriod === 'month' ? earningsData.monthlyData : earningsData.weeklyData;
            
            if (earningsChart) {
                earningsChart.destroy();
            }
            
            const ctx = document.getElementById('earningsChart').getContext('2d');
            earningsChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Earnings ($)',
                            data: data.earnings,
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#10b981'
                        },
                        {
                            label: 'Sales',
                            data: data.sales,
                            borderColor: '#667eea',
                            backgroundColor: 'rgba(102, 126, 234, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            pointBackgroundColor: '#667eea',
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    let value = context.raw;
                                    if (context.dataset.label === 'Earnings ($)') {
                                        return `${label}: $${value.toFixed(2)}`;
                                    }
                                    return `${label}: ${value}`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            title: {
                                display: true,
                                text: 'Earnings ($)',
                                color: '#6b7280'
                            },
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value;
                                }
                            }
                        },
                        y1: {
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Sales',
                                color: '#6b7280'
                            },
                            beginAtZero: true,
                            grid: {
                                drawOnChartArea: false,
                            }
                        }
                    }
                }
            });
        }

        // Render transactions table
        function renderTransactions() {
            if (!earningsData.transactions || earningsData.transactions.length === 0) {
                return `
                    <div style="text-align: center; padding: 40px;">
                        <p style="color: #6b7280;">No transactions yet</p>
                    </div>
                `;
            }
            
            return `
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Template Name</th>
                                <th>Date</th>
                                <th>Amount Earned</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${earningsData.transactions.map(transaction => `
                                <tr>
                                    <td>${escapeHtml(transaction.template)}</td>
                                    <td>${formatDate(transaction.date)}</td>
                                    <td class="amount-positive">${formatCurrency(transaction.amount)}</td>
                                    <td>
                                        <span class="status-badge status-${transaction.status}">
                                            ${transaction.status === 'completed' ? '✓ Completed' : '⏳ Pending'}
                                        </span>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            `;
        }

        // Render action buttons
        function renderActions() {
            return `
                <div class="action-buttons">
                    <button class="btn-secondary" onclick="window.location.href='my_templates.php'">
                        📁 View My Templates
                    </button>
                    <button class="btn-primary" onclick="window.location.href='upload_template.php'">
                        ➕ Upload New Template
                    </button>
                </div>
            `;
        }

        // Render empty state
        function renderEmptyState() {
            return `
                <div class="empty-state">
                    <div class="empty-icon">💰</div>
                    <h3>No earnings yet</h3>
                    <p>Start selling your templates to earn money!</p>
                    <button class="btn-primary" onclick="window.location.href='upload_template.php'">
                        ➕ Upload Your First Template
                    </button>
                </div>
            `;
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

        // Change chart period
        function changePeriod(period) {
            currentPeriod = period;
            document.querySelectorAll('.period-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.period === period) {
                    btn.classList.add('active');
                }
            });
            renderChart();
        }

        // Render full page
        function renderPage() {
            const container = document.getElementById('mainContainer');
            
            // Check if user has earnings
            const hasEarnings = earningsData.totalEarnings > 0 || earningsData.transactions.length > 0;
            
            if (!hasEarnings) {
                container.innerHTML = `
                    <div class="page-header">
                        <h1>💰 My Earnings</h1>
                        <p>Track your income from templates</p>
                    </div>
                    ${renderEmptyState()}
                `;
                return;
            }
            
            container.innerHTML = `
                <div class="page-header">
                    <h1>💰 My Earnings</h1>
                    <p>Track your income from templates</p>
                </div>
                
                ${renderSummary()}
                
                <div class="chart-section">
                    <div class="chart-header">
                        <h3>📈 Earnings Overview</h3>
                        <div class="chart-period">
                            <button class="period-btn ${currentPeriod === 'week' ? 'active' : ''}" data-period="week" onclick="changePeriod('week')">Weekly</button>
                            <button class="period-btn ${currentPeriod === 'month' ? 'active' : ''}" data-period="month" onclick="changePeriod('month')">Monthly</button>
                        </div>
                    </div>
                    <canvas id="earningsChart"></canvas>
                </div>
                
                <div class="transactions-section">
                    <div class="transactions-header">
                        <h3>📋 Recent Transactions</h3>
                        <span style="font-size: 12px; color: #6b7280;">Showing last ${earningsData.transactions.length} transactions</span>
                    </div>
                    ${renderTransactions()}
                </div>
                
                ${renderActions()}
            `;
            
            // Initialize chart after DOM update
            setTimeout(() => {
                renderChart();
            }, 100);
        }

        // Logout
        function logout() {
            localStorage.removeItem('userLoggedIn');
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        // Initialize
        function init() {
            checkAuth();
            renderPage();
        }

        init();
    </script>
</body>
</html>