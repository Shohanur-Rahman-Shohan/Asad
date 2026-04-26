<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Templates - AI Resume Maker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
            color: #111827;
            min-height: 100vh;
        }

        /* ========== NAVBAR ========== */
        .navbar {
            background: white;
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
            color: #1e3a8a;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .logo span {
            color: #e91e63;
        }

        .nav-links {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .nav-link {
            text-decoration: none;
            color: #4b5563;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background-color: #f3f4f6;
            color: #1e3a8a;
        }

        .logout-btn {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
        }

        .logout-btn:hover {
            background-color: #dc2626;
        }

        /* ========== MAIN CONTAINER ========== */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 40px 32px;
        }

        /* ========== PAGE HEADER ========== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .header-left h1 {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }

        .header-left p {
            font-size: 16px;
            color: #6b7280;
        }

        .btn-upload {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-upload:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30,58,138,0.2);
        }

        /* ========== FILTER TABS ========== */
        .filter-tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 32px;
            flex-wrap: wrap;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 12px;
        }

        .filter-tab {
            background: none;
            border: none;
            padding: 8px 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border-radius: 20px;
            transition: all 0.2s ease;
            color: #6b7280;
        }

        .filter-tab:hover {
            background: #f3f4f6;
        }

        .filter-tab.active {
            background: #1e3a8a;
            color: white;
        }

        /* ========== TEMPLATES GRID ========== */
        .templates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        /* Template Card */
        .template-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }

        .template-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }

        /* Template Preview Area */
        .template-preview {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .template-preview.default-1 { background: linear-gradient(135deg, #1e3a8a, #3b82f6); }
        .template-preview.default-2 { background: linear-gradient(135deg, #0f766e, #14b8a6); }
        .template-preview.default-3 { background: linear-gradient(135deg, #b45309, #f59e0b); }
        .template-preview.default-4 { background: linear-gradient(135deg, #be123c, #f43f5e); }
        .template-preview.default-5 { background: linear-gradient(135deg, #4c1d95, #8b5cf6); }

        .preview-label {
            background: rgba(255,255,255,0.9);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            color: #1e3a8a;
        }

        /* Template Info */
        .template-info {
            padding: 20px;
        }

        .template-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .template-name {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
        }

        .template-category {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .template-meta {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .meta-item {
            font-size: 12px;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-approved {
            background: #d1fae5;
            color: #059669;
        }

        .status-rejected {
            background: #fee2e2;
            color: #dc2626;
        }

        /* Price Tag */
        .price-tag {
            font-size: 16px;
            font-weight: 700;
        }

        .price-free {
            color: #10b981;
        }

        .price-paid {
            color: #1e3a8a;
        }

        /* Action Buttons */
        .card-actions {
            display: flex;
            gap: 8px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }

        .action-btn {
            flex: 1;
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .action-view {
            background: #f3f4f6;
            color: #4b5563;
        }

        .action-view:hover {
            background: #e5e7eb;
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

        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: white;
            border-radius: 20px;
            border: 2px dashed #e5e7eb;
        }

        .empty-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #374151;
        }

        .empty-state p {
            font-size: 14px;
            color: #9ca3af;
            margin-bottom: 24px;
        }

        .empty-btn {
            background: #1e3a8a;
            color: white;
            padding: 12px 28px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* ========== STATS SUMMARY ========== */
        .stats-summary {
            display: flex;
            gap: 20px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: white;
            padding: 16px 24px;
            border-radius: 16px;
            flex: 1;
            min-width: 120px;
            border: 1px solid #e5e7eb;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: #1e3a8a;
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
            margin-top: 4px;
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
        @media (max-width: 768px) {
            .container {
                padding: 24px 20px;
            }
            
            .templates-grid {
                grid-template-columns: 1fr;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .stats-summary {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="home.php" class="logo">AI Resume <span>Maker</span></a>
            <div class="nav-links">
                <a href="user_profile.php" class="nav-link">Dashboard</a>
                <button onclick="handleLogout()" class="logout-btn">Logout</button>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <div class="header-left">
                <h1>📁 My Templates</h1>
                <p>Manage your uploaded templates and track their status</p>
            </div>
            <button class="btn-upload" onclick="uploadNew()">
                ➕ Upload New Template
            </button>
        </div>

        <!-- Stats Summary -->
        <div class="stats-summary" id="statsSummary">
            <div class="stat-card">
                <div class="stat-number" id="totalCount">0</div>
                <div class="stat-label">Total Templates</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="pendingCount">0</div>
                <div class="stat-label">Pending Approval</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="approvedCount">0</div>
                <div class="stat-label">Approved</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="earningsTotal">$0</div>
                <div class="stat-label">Total Earnings</div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <button class="filter-tab active" data-filter="all">All Templates</button>
            <button class="filter-tab" data-filter="pending">⏳ Pending</button>
            <button class="filter-tab" data-filter="approved">✅ Approved</button>
            <button class="filter-tab" data-filter="rejected">❌ Rejected</button>
        </div>

        <!-- Templates Grid -->
        <div id="templatesGrid" class="templates-grid">
            <!-- Templates will be dynamically inserted here -->
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        let allTemplates = [];
        let currentFilter = 'all';
        let currentUser = null;

        // Load user data
        function loadUser() {
            const user = localStorage.getItem('user');
            if (user) {
                currentUser = JSON.parse(user);
            } else {
                window.location.href = 'login.php';
            }
        }

        // Load templates
        function loadTemplates() {
            // Load from user_uploaded_templates
            const userTemplates = JSON.parse(localStorage.getItem('user_uploaded_templates') || '[]');
            
            // Also load from pending_templates for this user
            const pendingTemplates = JSON.parse(localStorage.getItem('pending_templates') || '[]');
            
            // Merge templates (user_uploaded_templates takes precedence)
            allTemplates = [...userTemplates];
            
            // Add pending templates not already in userTemplates
            pendingTemplates.forEach(pending => {
                if (!allTemplates.some(t => t.id === pending.id)) {
                    allTemplates.push(pending);
                }
            });
            
            // Sort by date (newest first)
            allTemplates.sort((a, b) => new Date(b.submittedAt) - new Date(a.submittedAt));
            
            updateStats();
            renderTemplates();
        }

        // Update stats
        function updateStats() {
            const total = allTemplates.length;
            const pending = allTemplates.filter(t => t.status === 'pending').length;
            const approved = allTemplates.filter(t => t.status === 'approved').length;
            const totalEarnings = allTemplates.reduce((sum, t) => sum + (t.earnings || 0), 0);
            
            document.getElementById('totalCount').textContent = total;
            document.getElementById('pendingCount').textContent = pending;
            document.getElementById('approvedCount').textContent = approved;
            document.getElementById('earningsTotal').textContent = `$${totalEarnings.toFixed(2)}`;
        }

        // Render templates based on filter
        function renderTemplates() {
            const grid = document.getElementById('templatesGrid');
            let filteredTemplates = allTemplates;
            
            if (currentFilter !== 'all') {
                filteredTemplates = allTemplates.filter(t => t.status === currentFilter);
            }
            
            if (filteredTemplates.length === 0) {
                grid.innerHTML = `
                    <div class="empty-state" style="grid-column: 1/-1;">
                        <div class="empty-icon">📭</div>
                        <h3>No templates found</h3>
                        <p>${currentFilter === 'all' ? "You haven't uploaded any templates yet." : `No ${currentFilter} templates.`}</p>
                        <button class="empty-btn" onclick="uploadNew()">➕ Upload Your First Template</button>
                    </div>
                `;
                return;
            }
            
            grid.innerHTML = filteredTemplates.map(template => createTemplateCard(template)).join('');
        }

        // Create template card HTML
        function createTemplateCard(template) {
            const statusClass = template.status === 'pending' ? 'status-pending' : 
                               template.status === 'approved' ? 'status-approved' : 'status-rejected';
            const statusText = template.status === 'pending' ? '⏳ Pending' :
                              template.status === 'approved' ? '✅ Approved' : '❌ Rejected';
            const statusIcon = template.status === 'pending' ? '⏳' :
                              template.status === 'approved' ? '✅' : '❌';
            
            const priceClass = template.isFree ? 'price-free' : 'price-paid';
            const priceText = template.isFree ? 'FREE' : `$${template.price}`;
            
            const date = new Date(template.submittedAt);
            const formattedDate = `${date.getMonth()+1}/${date.getDate()}/${date.getFullYear()}`;
            
            // Random preview color based on template ID
            const previewClass = `default-${(parseInt(template.id?.slice(-1)) || 1) % 5 + 1}`;
            
            return `
                <div class="template-card" data-id="${template.id}">
                    <div class="template-preview ${previewClass}">
                        <div class="preview-label">${escapeHtml(template.name || 'Template')}</div>
                    </div>
                    <div class="template-info">
                        <div class="template-header">
                            <div class="template-name">${escapeHtml(template.name || 'Untitled')}</div>
                            <div class="status-badge ${statusClass}">${statusIcon} ${statusText}</div>
                        </div>
                        <div class="template-category">📁 ${escapeHtml(template.category || 'Uncategorized')}</div>
                        <div class="template-meta">
                            <div class="meta-item">📅 ${formattedDate}</div>
                            <div class="meta-item price-tag ${priceClass}">💰 ${priceText}</div>
                            ${!template.isFree ? `<div class="meta-item">📊 ${template.salesCount || 0} sales</div>` : ''}
                        </div>
                        <div class="card-actions">
                            <button class="action-btn action-view" onclick="viewTemplate('${template.id}')">
                                👁️ View
                            </button>
                            <button class="action-btn action-edit" onclick="editTemplate('${template.id}')">
                                ✏️ Edit
                            </button>
                            <button class="action-btn action-delete" onclick="deleteTemplate('${template.id}')">
                                🗑️ Delete
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }

        // View template
        function viewTemplate(templateId) {
            const template = allTemplates.find(t => t.id === templateId);
            if (template) {
                // Store template data for preview
                localStorage.setItem('preview_template', JSON.stringify(template));
                window.location.href = `template_preview.php?id=${template.id}`;
            }
        }

        // Edit template
        function editTemplate(templateId) {
            const template = allTemplates.find(t => t.id === templateId);
            if (template) {
                localStorage.setItem('editing_template', JSON.stringify(template));
                window.location.href = 'upload_template_details.php';
            }
        }

        // Delete template
        function deleteTemplate(templateId) {
            if (confirm('Are you sure you want to delete this template? This action cannot be undone.')) {
                // Remove from user_uploaded_templates
                let userTemplates = JSON.parse(localStorage.getItem('user_uploaded_templates') || '[]');
                userTemplates = userTemplates.filter(t => t.id !== templateId);
                localStorage.setItem('user_uploaded_templates', JSON.stringify(userTemplates));
                
                // Remove from pending_templates
                let pendingTemplates = JSON.parse(localStorage.getItem('pending_templates') || '[]');
                pendingTemplates = pendingTemplates.filter(t => t.id !== templateId);
                localStorage.setItem('pending_templates', JSON.stringify(pendingTemplates));
                
                // Remove from allTemplates
                allTemplates = allTemplates.filter(t => t.id !== templateId);
                
                updateStats();
                renderTemplates();
                showToast('Template deleted successfully', 'success');
            }
        }

        // Upload new template
        function uploadNew() {
            window.location.href = 'upload_template.php';
        }

        // Filter templates
        function setupFilters() {
            const tabs = document.querySelectorAll('.filter-tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    currentFilter = tab.dataset.filter;
                    renderTemplates();
                });
            });
        }

        function handleLogout() {
            localStorage.removeItem('user');
            window.location.href = 'home.php';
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

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadUser();
            loadTemplates();
            setupFilters();
        });
    </script>
</body>
</html>