<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Templates - Admin Panel</title>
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
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(180deg, #1e1e2f 0%, #2d2d44 100%);
            color: white;
            padding: 24px 0;
            z-index: 100;
            transition: all 0.3s;
        }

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
            margin-left: 280px;
            padding: 24px 32px;
        }

        /* Page Header */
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

        /* Templates Table */
        .templates-table-container {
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

        /* Template Preview */
        .template-preview {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            font-size: 12px;
            font-weight: 500;
        }

        .price-free {
            background: #d1fae5;
            color: #065f46;
        }

        .price-paid {
            background: #fef3c7;
            color: #92400e;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .action-preview {
            background: #e0e7ff;
            color: #1e3a8a;
        }

        .action-approve {
            background: #d1fae5;
            color: #065f46;
        }

        .action-reject {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-btn:hover {
            transform: translateY(-1px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-icon {
            font-size: 64px;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 20px;
            color: #111827;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #6b7280;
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
            max-width: 450px;
            width: 90%;
        }

        .modal h3 {
            margin-bottom: 16px;
        }

        .modal textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            margin: 16px 0;
            resize: vertical;
        }

        .modal-buttons {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .modal-confirm {
            background: #dc2626;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .modal-cancel {
            background: #e5e7eb;
            color: #374151;
            padding: 10px 20px;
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
            .action-buttons {
                flex-direction: column;
            }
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
                <a href="admin_pending_templates.php" class="nav-link active">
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
            <h1>⏳ Pending Templates</h1>
            <p>Review and approve user submissions</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Pending Review</div>
                <div class="stat-value" id="pendingCount">0</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Awaiting Approval</div>
                <div class="stat-value" id="awaitingCount">0</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">This Week</div>
                <div class="stat-value" id="weekCount">0</div>
            </div>
        </div>

        <!-- Templates Table -->
        <div class="templates-table-container">
            <table>
                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>Template Name</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Uploaded By</th>
                        <th>Submission Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="pendingTemplatesBody">
                    <!-- Dynamic content -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Reject Reason Modal -->
    <div id="rejectModal" class="modal-overlay">
        <div class="modal">
            <h3>❌ Reject Template</h3>
            <p>Please provide a reason for rejection (will be shown to the user):</p>
            <textarea id="rejectReason" rows="4" placeholder="e.g., Template dimensions are incorrect, Poor design quality, Missing required sections..."></textarea>
            <div class="modal-buttons">
                <button class="modal-cancel" onclick="closeRejectModal()">Cancel</button>
                <button class="modal-confirm" onclick="confirmReject()">Confirm Reject</button>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast"></div>

    <script>
        // Sample pending templates data
        let pendingTemplates = [
            {
                id: 101,
                name: 'Modern Tech Resume',
                type: 'resume',
                price: 4.99,
                uploadedBy: 'Sarah Johnson',
                uploaderEmail: 'sarah@example.com',
                submissionDate: '2024-01-18',
                previewIcon: '💻'
            },
            {
                id: 102,
                name: 'Academic CV Pro',
                type: 'cv',
                price: 7.99,
                uploadedBy: 'Michael Chen',
                uploaderEmail: 'michael@example.com',
                submissionDate: '2024-01-17',
                previewIcon: '🎓'
            },
            {
                id: 103,
                name: 'Minimalist Clean',
                type: 'resume',
                price: 0,
                uploadedBy: 'Emma Williams',
                uploaderEmail: 'emma@example.com',
                submissionDate: '2024-01-16',
                previewIcon: '✨'
            },
            {
                id: 104,
                name: 'Creative Portfolio',
                type: 'resume',
                price: 5.99,
                uploadedBy: 'Lisa Davis',
                uploaderEmail: 'lisa@example.com',
                submissionDate: '2024-01-15',
                previewIcon: '🎨'
            },
            {
                id: 105,
                name: 'Executive Leadership',
                type: 'cv',
                price: 12.99,
                uploadedBy: 'James Brown',
                uploaderEmail: 'james@example.com',
                submissionDate: '2024-01-14',
                previewIcon: '💼'
            }
        ];

        let rejectTargetId = null;

        // Update stats
        function updateStats() {
            const pendingCount = pendingTemplates.length;
            const thisWeek = pendingTemplates.filter(t => {
                const date = new Date(t.submissionDate);
                const now = new Date();
                const diffTime = Math.abs(now - date);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                return diffDays <= 7;
            }).length;
            
            document.getElementById('pendingCount').textContent = pendingCount;
            document.getElementById('awaitingCount').textContent = pendingCount;
            document.getElementById('weekCount').textContent = thisWeek;
        }

        // Render templates table
        function renderTemplates() {
            const tbody = document.getElementById('pendingTemplatesBody');
            
            if (pendingTemplates.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 60px;">
                            <div class="empty-state">
                                <div class="empty-icon">✅</div>
                                <h3>No pending templates</h3>
                                <p>All templates have been reviewed</p>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }
            
            tbody.innerHTML = pendingTemplates.map(template => `
                <tr>
                    <td>
                        <div class="template-preview">${template.previewIcon}</div>
                    </td>
                    <td><strong>${escapeHtml(template.name)}</strong></td>
                    <td>${template.type === 'resume' ? '📄 Resume' : '📑 CV'}</td>
                    <td>
                        <span class="price-badge ${template.price === 0 ? 'price-free' : 'price-paid'}">
                            ${template.price === 0 ? 'FREE' : `$${template.price}`}
                        </span>
                    </td>
                    <td>
                        <div>${escapeHtml(template.uploadedBy)}</div>
                        <div style="font-size: 11px; color: #9ca3af;">${template.uploaderEmail}</div>
                    </td>
                    <td>${formatDate(template.submissionDate)}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn action-preview" onclick="previewTemplate(${template.id})">
                                👁️ Preview
                            </button>
                            <button class="action-btn action-approve" onclick="approveTemplate(${template.id})">
                                ✅ Approve
                            </button>
                            <button class="action-btn action-reject" onclick="openRejectModal(${template.id})">
                                ❌ Reject
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Preview template
        function previewTemplate(templateId) {
            const template = pendingTemplates.find(t => t.id === templateId);
            if (template) {
                localStorage.setItem('previewTemplate', JSON.stringify(template));
                window.location.href = 'template_preview.php';
            }
        }

        // Approve template
        function approveTemplate(templateId) {
            const index = pendingTemplates.findIndex(t => t.id === templateId);
            if (index !== -1) {
                const approved = pendingTemplates.splice(index, 1)[0];
                
                // Add to approved templates in localStorage
                const approvedTemplates = JSON.parse(localStorage.getItem('approvedTemplates') || '[]');
                approvedTemplates.push({
                    ...approved,
                    status: 'approved',
                    approvedAt: new Date().toISOString()
                });
                localStorage.setItem('approvedTemplates', JSON.stringify(approvedTemplates));
                
                // Also add to main templates list
                const allTemplates = JSON.parse(localStorage.getItem('allTemplates') || '[]');
                allTemplates.push(approved);
                localStorage.setItem('allTemplates', JSON.stringify(allTemplates));
                
                updateStats();
                renderTemplates();
                showToast(`✓ "${approved.name}" has been approved and is now live`, 'success');
            }
        }

        // Open reject modal
        function openRejectModal(templateId) {
            rejectTargetId = templateId;
            document.getElementById('rejectModal').style.display = 'flex';
            document.getElementById('rejectReason').value = '';
        }

        // Close reject modal
        function closeRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
            rejectTargetId = null;
        }

        // Confirm reject
        function confirmReject() {
            const reason = document.getElementById('rejectReason').value.trim();
            if (!reason) {
                showToast('Please provide a reason for rejection', 'error');
                return;
            }
            
            if (rejectTargetId) {
                const index = pendingTemplates.findIndex(t => t.id === rejectTargetId);
                if (index !== -1) {
                    const rejected = pendingTemplates.splice(index, 1)[0];
                    
                    // Store rejected template with reason
                    const rejectedTemplates = JSON.parse(localStorage.getItem('rejectedTemplates') || '[]');
                    rejectedTemplates.push({
                        ...rejected,
                        status: 'rejected',
                        rejectionReason: reason,
                        rejectedAt: new Date().toISOString()
                    });
                    localStorage.setItem('rejectedTemplates', JSON.stringify(rejectedTemplates));
                    
                    // Update user's template status
                    const userTemplates = JSON.parse(localStorage.getItem('userUploadedTemplates') || '[]');
                    const userTemplateIndex = userTemplates.findIndex(t => t.id === rejected.id);
                    if (userTemplateIndex !== -1) {
                        userTemplates[userTemplateIndex].status = 'rejected';
                        userTemplates[userTemplateIndex].rejectionReason = reason;
                        localStorage.setItem('userUploadedTemplates', JSON.stringify(userTemplates));
                    }
                    
                    updateStats();
                    renderTemplates();
                    showToast(`❌ "${rejected.name}" has been rejected`, 'info');
                }
            }
            closeRejectModal();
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

        // Auth Guard
        function checkAuth() {
            const isAdminLoggedIn = localStorage.getItem('isAdminLoggedIn');
            if (isAdminLoggedIn !== 'true') {
                window.location.href = 'admin_login.php';
            }
        }
        checkAuth();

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
        }

        // Initialize
        function init() {
            checkAdminAuth();
            updateStats();
            renderTemplates();
        }

        init();
    </script>
</body>
</html>