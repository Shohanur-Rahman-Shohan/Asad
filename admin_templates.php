<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Templates - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: #1e3a8a;
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
            margin-top: 4px;
        }

        /* Search & Filter Bar */
        .filter-bar {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
        }

        .search-box {
            flex: 2;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 16px 12px 40px;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
        }

        .search-box::before {
            content: "🔍";
            position: absolute;
            left: 14px;
            top: 12px;
            font-size: 14px;
        }

        .filter-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-select {
            padding: 10px 16px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            background: white;
            cursor: pointer;
        }

        /* Templates Table */
        .templates-table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .templates-table {
            width: 100%;
            border-collapse: collapse;
        }

        .templates-table th {
            text-align: left;
            padding: 16px 20px;
            background: #f9fafb;
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
        }

        .templates-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
            vertical-align: middle;
        }

        .templates-table tr:hover {
            background: #f9fafb;
        }

        /* Template Preview Image */
        .template-thumb {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* Price Badge */
        .price-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .price-free {
            background: #d1fae5;
            color: #059669;
        }

        .price-paid {
            background: #fed7aa;
            color: #9a3412;
        }

        /* Type Badge */
        .type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            background: #e5e7eb;
            color: #4b5563;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .action-view {
            background: #e5e7eb;
            color: #4b5563;
        }

        .action-view:hover {
            background: #d1d5db;
        }

        .action-edit {
            background: #1e3a8a;
            color: white;
        }

        .action-edit:hover {
            background: #152c63;
        }

        .action-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-delete:hover {
            background: #fecaca;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .page-btn {
            padding: 8px 14px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .page-btn:hover {
            background: #f3f4f6;
        }

        .page-btn.active {
            background: #1e3a8a;
            color: white;
            border-color: #1e3a8a;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px;
            color: #9ca3af;
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #1f2937;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .toast.show {
            transform: translateX(0);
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
            
            .templates-table th,
            .templates-table td {
                padding: 12px;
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
                    <a href="admin_templates.php" class="nav-link active">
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
            <div class="top-bar">
                <div class="page-title">
                    <h1>Manage Templates</h1>
                    <p>View, edit, and manage all approved templates</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid" id="statsGrid">
                <div class="stat-card">
                    <div class="stat-value" id="totalTemplates">0</div>
                    <div class="stat-label">Total Templates</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="freeTemplates">0</div>
                    <div class="stat-label">Free Templates</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="paidTemplates">0</div>
                    <div class="stat-label">Paid Templates</div>
                </div>
            </div>

            <!-- Search & Filter Bar -->
            <div class="filter-bar">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search by template name...">
                </div>
                <div class="filter-group">
                    <select id="priceFilter" class="filter-select">
                        <option value="all">All Prices</option>
                        <option value="free">Free</option>
                        <option value="paid">Paid</option>
                    </select>
                    <select id="typeFilter" class="filter-select">
                        <option value="all">All Types</option>
                        <option value="resume">Resume</option>
                        <option value="cv">CV</option>
                    </select>
                </div>
            </div>

            <!-- Templates Table -->
            <div class="templates-table-container">
                <table class="templates-table">
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Template Name</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Uploaded By</th>
                            <th>Date</th>
                            <th>Sales</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="templatesTableBody">
                        <!-- Templates will be loaded here -->
                    </tbody>
                </table>
                <div class="pagination" id="pagination">
                    <!-- Pagination will be loaded here -->
                </div>
            </div>
        </main>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        // Template data
        let allTemplates = [];
        let filteredTemplates = [];
        let currentPage = 1;
        const itemsPerPage = 10;

        // Load template data
        function loadTemplates() {
            // Load from various sources
            const approvedTemplates = JSON.parse(localStorage.getItem('approved_templates') || '[]');
            const allTemplatesList = JSON.parse(localStorage.getItem('all_templates') || '[]');
            const pendingTemplates = JSON.parse(localStorage.getItem('pending_templates') || '[]');
            
            // Combine and filter only approved ones
            const combined = [...approvedTemplates, ...allTemplatesList];
            
            // Demo templates if empty
            if (combined.length === 0) {
                allTemplates = getDemoTemplates();
            } else {
                allTemplates = combined.filter(t => t.status === 'approved' || t.isApproved);
            }
            
            updateStats();
            applyFilters();
        }

        // Demo templates for initial display
        function getDemoTemplates() {
            return [
                { id: 1, name: "Modern Professional", type: "resume", price: 0, isFree: true, uploader: "AI Resume Team", date: "2026-03-15", salesCount: 12453, preview: "📄" },
                { id: 2, name: "Creative Designer", type: "resume", price: 8, isFree: false, uploader: "Sarah Chen", date: "2026-03-20", salesCount: 3421, preview: "🎨" },
                { id: 3, name: "Executive Suite", type: "cv", price: 12, isFree: false, uploader: "Michael Roberts", date: "2026-03-25", salesCount: 2156, preview: "👔" },
                { id: 4, name: "Minimalist", type: "resume", price: 0, isFree: true, uploader: "AI Resume Team", date: "2026-04-01", salesCount: 8921, preview: "✨" },
                { id: 5, name: "Tech Lead", type: "resume", price: 10, isFree: false, uploader: "David Kim", date: "2026-04-05", salesCount: 1876, preview: "💻" },
                { id: 6, name: "Academic CV", type: "cv", price: 0, isFree: true, uploader: "AI Resume Team", date: "2026-04-10", salesCount: 5432, preview: "📚" },
                { id: 7, name: "Startup Founder", type: "resume", price: 15, isFree: false, uploader: "Emily Chen", date: "2026-04-12", salesCount: 892, preview: "🚀" },
                { id: 8, name: "Healthcare Professional", type: "cv", price: 0, isFree: true, uploader: "Dr. James Wilson", date: "2026-04-14", salesCount: 2341, preview: "🏥" },
                { id: 9, name: "Legal Counsel", type: "resume", price: 12, isFree: false, uploader: "Lisa Anderson", date: "2026-04-16", salesCount: 567, preview: "⚖️" },
                { id: 10, name: "Sales Executive", type: "resume", price: 0, isFree: true, uploader: "Mark Thompson", date: "2026-04-18", salesCount: 1876, preview: "📊" }
            ];
        }

        // Update stats
        function updateStats() {
            const total = allTemplates.length;
            const free = allTemplates.filter(t => t.isFree).length;
            const paid = total - free;
            
            document.getElementById('totalTemplates').textContent = total;
            document.getElementById('freeTemplates').textContent = free;
            document.getElementById('paidTemplates').textContent = paid;
        }

        // Apply filters
        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const priceFilter = document.getElementById('priceFilter').value;
            const typeFilter = document.getElementById('typeFilter').value;
            
            filteredTemplates = allTemplates.filter(template => {
                // Search filter
                const matchesSearch = template.name.toLowerCase().includes(searchTerm);
                
                // Price filter
                let matchesPrice = true;
                if (priceFilter === 'free') matchesPrice = template.isFree === true;
                if (priceFilter === 'paid') matchesPrice = template.isFree === false;
                
                // Type filter
                let matchesType = true;
                if (typeFilter === 'resume') matchesType = template.type === 'resume';
                if (typeFilter === 'cv') matchesType = template.type === 'cv';
                
                return matchesSearch && matchesPrice && matchesType;
            });
            
            currentPage = 1;
            renderTable();
        }

        // Render table
        function renderTable() {
            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            const pageTemplates = filteredTemplates.slice(start, end);
            
            const tbody = document.getElementById('templatesTableBody');
            
            if (pageTemplates.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="empty-state">No templates found</td>
                    </tr>
                `;
                document.getElementById('pagination').innerHTML = '';
                return;
            }
            
            tbody.innerHTML = pageTemplates.map(template => `
                <tr>
                    <td>
                        <div class="template-thumb">${template.preview || '📄'}</div>
                    </td>
                    <td><strong>${escapeHtml(template.name)}</strong></td>
                    <td><span class="type-badge">${template.type === 'resume' ? 'Resume' : 'CV'}</span></td>
                    <td>
                        <span class="price-badge ${template.isFree ? 'price-free' : 'price-paid'}">
                            ${template.isFree ? 'FREE' : `$${template.price}`}
                        </span>
                    </td>
                    <td>${escapeHtml(template.uploader)}</td>
                    <td>${formatDate(template.date)}</td>
                    <td>${template.salesCount || 0}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn action-view" onclick="viewTemplate(${template.id})">👁️ View</button>
                            <button class="action-btn action-edit" onclick="editTemplate(${template.id})">✏️ Edit</button>
                            <button class="action-btn action-delete" onclick="deleteTemplate(${template.id})">🗑️ Delete</button>
                        </div>
                    </td>
                </tr>
            `).join('');
            
            renderPagination();
        }

        // Render pagination
        function renderPagination() {
            const totalPages = Math.ceil(filteredTemplates.length / itemsPerPage);
            const pagination = document.getElementById('pagination');
            
            if (totalPages <= 1) {
                pagination.innerHTML = '';
                return;
            }
            
            let pages = [];
            for (let i = 1; i <= totalPages; i++) {
                pages.push(`<button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="goToPage(${i})">${i}</button>`);
            }
            
            pagination.innerHTML = pages.join('');
        }

        function goToPage(page) {
            currentPage = page;
            renderTable();
        }

        // View template
        function viewTemplate(id) {
            const template = allTemplates.find(t => t.id === id);
            if (template) {
                localStorage.setItem('preview_template', JSON.stringify(template));
                window.location.href = `template_preview.php?id=${id}`;
            }
        }

        // Edit template
        function editTemplate(id) {
            const template = allTemplates.find(t => t.id === id);
            if (template) {
                localStorage.setItem('editing_template', JSON.stringify(template));
                window.location.href = 'upload_template_details.php';
            }
        }

        // Delete template
        function deleteTemplate(id) {
            if (confirm('Are you sure you want to delete this template? This action cannot be undone.')) {
                allTemplates = allTemplates.filter(t => t.id !== id);
                
                // Update localStorage
                localStorage.setItem('approved_templates', JSON.stringify(allTemplates));
                localStorage.setItem('all_templates', JSON.stringify(allTemplates));
                
                updateStats();
                applyFilters();
                showToast('Template deleted successfully', 'success');
            }
        }

        // Format date
        function formatDate(dateStr) {
            if (!dateStr) return 'N/A';
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }

        // Auth Guard
        function checkAuth() {
            const isAdminLoggedIn = localStorage.getItem('isAdminLoggedIn');
            if (isAdminLoggedIn !== 'true') {
                window.location.href = 'admin_login.php';
            }
        }
        checkAuth();

        function handleLogout() {
            if (confirm('Are you sure you want to logout from Admin Panel?')) {
                localStorage.removeItem('adminSession');
                localStorage.removeItem('isAdminLoggedIn');
                window.location.href = 'home.php';
            }
        }

        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Event listeners
        function setupEventListeners() {
            document.getElementById('searchInput').addEventListener('input', applyFilters);
            document.getElementById('priceFilter').addEventListener('change', applyFilters);
            document.getElementById('typeFilter').addEventListener('change', applyFilters);
        }

        // Check admin auth
        function checkAdminAuth() {
            const isAdmin = localStorage.getItem('isAdminLoggedIn');
            return isAdmin === 'true';
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            if (!checkAdminAuth()) return;
            loadTemplates();
            setupEventListeners();
        });
    </script>
</body>
</html>