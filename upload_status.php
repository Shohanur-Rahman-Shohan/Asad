<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template Upload Status - AI Resume Maker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
            max-width: 700px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 36px;
            color: white;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .page-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
        }

        /* ===== STATUS CARD ===== */
        .status-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Status Icon */
        .status-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 48px;
        }

        .status-icon.pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-icon.approved {
            background: #d1fae5;
            color: #059669;
        }

        .status-icon.rejected {
            background: #fee2e2;
            color: #dc2626;
        }

        /* Status Title */
        .status-title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .status-title.pending {
            color: #d97706;
        }

        .status-title.approved {
            color: #059669;
        }

        .status-title.rejected {
            color: #dc2626;
        }

        .status-message {
            color: #6b7280;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        /* Template Info Section */
        .template-info {
            background: #f9fafb;
            border-radius: 16px;
            padding: 24px;
            margin: 24px 0;
            text-align: left;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #374151;
        }

        .info-value {
            color: #6b7280;
        }

        .rejection-reason {
            background: #fee2e2;
            border-left: 4px solid #dc2626;
            padding: 16px;
            border-radius: 12px;
            margin-top: 20px;
        }

        .rejection-reason h4 {
            color: #dc2626;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .rejection-reason p {
            color: #991b1b;
            font-size: 14px;
        }

        /* Progress Bar for Pending */
        .progress-section {
            margin: 24px 0;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 12px;
            color: #6b7280;
        }

        .progress-bar {
            background: #e5e7eb;
            border-radius: 20px;
            height: 8px;
            overflow: hidden;
        }

        .progress-fill {
            background: linear-gradient(90deg, #f59e0b, #d97706);
            width: 65%;
            height: 100%;
            border-radius: 20px;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .estimate-text {
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
            margin-top: 12px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            margin-top: 32px;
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
            text-decoration: none;
            display: inline-block;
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

        /* Toast Notification */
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
                padding: 40px 16px;
            }
            
            .status-card {
                padding: 32px 24px;
            }
            
            .status-title {
                font-size: 24px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-primary, .btn-secondary {
                width: 100%;
                text-align: center;
            }
            
            .nav-container {
                padding: 12px 20px;
            }
            
            .info-row {
                flex-direction: column;
                gap: 4px;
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
    <div class="container">
        
        <!-- Page Header -->
        <div class="page-header">
            <h1>⏳ Template Upload Status</h1>
            <p>Track your submission status</p>
        </div>

        <!-- Status Card (will be populated dynamically) -->
        <div id="statusCard" class="status-card">
            <!-- Dynamic content loaded here -->
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>

    <script>
        // Get template data from localStorage
        let templateData = null;

        // Status configuration
        const statusConfig = {
            pending: {
                icon: '⏳',
                title: 'Under Review',
                message: 'Your template is being reviewed by our admin team.',
                note: 'You will be notified once a decision is made.',
                buttonText: 'View My Templates',
                buttonLink: 'my_templates.php'
            },
            approved: {
                icon: '✅',
                title: 'Template Approved!',
                message: 'Your template has been approved and is now live!',
                note: 'Users can now use or purchase your template.',
                buttonText: 'View My Templates',
                buttonLink: 'my_templates.php'
            },
            rejected: {
                icon: '❌',
                title: 'Template Rejected',
                message: 'Your template did not meet our quality guidelines.',
                note: 'Please review the reason below and resubmit.',
                buttonText: 'Try Again',
                buttonLink: 'upload_template.php'
            }
        };

        // Load template data
        function loadTemplateData() {
            const saved = localStorage.getItem('submittedTemplate');
            if (saved) {
                templateData = JSON.parse(saved);
            } else {
                // Demo data for testing
                templateData = {
                    name: 'Modern Professional',
                    type: 'resume',
                    price: '$4.99',
                    category: 'Resume',
                    submissionDate: new Date().toISOString(),
                    status: 'pending', // pending, approved, rejected
                    rejectionReason: 'Template dimensions are incorrect. Please ensure 8.5"x11" format.'
                };
            }
            renderStatusCard();
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Get status configuration
        function getStatusConfig(status) {
            return statusConfig[status] || statusConfig.pending;
        }

        // Get status icon class
        function getStatusIconClass(status) {
            switch(status) {
                case 'approved': return 'approved';
                case 'rejected': return 'rejected';
                default: return 'pending';
            }
        }

        // Get status title class
        function getStatusTitleClass(status) {
            switch(status) {
                case 'approved': return 'approved';
                case 'rejected': return 'rejected';
                default: return 'pending';
            }
        }

        // Render status card
        function renderStatusCard() {
            if (!templateData) {
                document.getElementById('statusCard').innerHTML = `
                    <div style="text-align: center; padding: 40px;">
                        <div style="font-size: 48px; margin-bottom: 16px;">⚠️</div>
                        <h3>No template data found</h3>
                        <p style="color: #6b7280; margin-top: 12px;">Please upload a template first.</p>
                        <button class="btn-primary" onclick="window.location.href='upload_template.php'" style="margin-top: 24px;">
                            Upload Template →
                        </button>
                    </div>
                `;
                return;
            }

            const status = templateData.status || 'pending';
            const config = getStatusConfig(status);
            const iconClass = getStatusIconClass(status);
            const titleClass = getStatusTitleClass(status);
            const templateType = templateData.type === 'resume' ? '📄 Resume' : '📑 CV';

            let rejectionHtml = '';
            if (status === 'rejected' && templateData.rejectionReason) {
                rejectionHtml = `
                    <div class="rejection-reason">
                        <h4>📋 Rejection Reason</h4>
                        <p>${templateData.rejectionReason}</p>
                    </div>
                `;
            }

            let progressHtml = '';
            if (status === 'pending') {
                progressHtml = `
                    <div class="progress-section">
                        <div class="progress-label">
                            <span>Review Progress</span>
                            <span>In Queue</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill"></div>
                        </div>
                        <div class="estimate-text">
                            ⏰ Estimated review time: 24-48 hours
                        </div>
                    </div>
                `;
            }

            const cardHtml = `
                <div class="status-icon ${iconClass}">
                    ${config.icon}
                </div>
                <div class="status-title ${titleClass}">
                    ${config.title}
                </div>
                <div class="status-message">
                    ${config.message}
                </div>

                <div class="template-info">
                    <div class="info-row">
                        <span class="info-label">📝 Template Name</span>
                        <span class="info-value">${escapeHtml(templateData.name)}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">📂 Type</span>
                        <span class="info-value">${templateType}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">💰 Price</span>
                        <span class="info-value">${templateData.price || 'Free'}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">📅 Submission Date</span>
                        <span class="info-value">${formatDate(templateData.submissionDate)}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">🆔 Template ID</span>
                        <span class="info-value">#${templateData.id || 'TMP' + Math.floor(Math.random()*10000)}</span>
                    </div>
                </div>

                ${progressHtml}
                ${rejectionHtml}

                <div class="action-buttons">
                    <button class="btn-secondary" onclick="goToDashboard()">
                        🏠 Back to Dashboard
                    </button>
                    <button class="btn-primary" onclick="navigateTo('${config.buttonLink}')">
                        📂 ${config.buttonText}
                    </button>
                </div>
            `;

            document.getElementById('statusCard').innerHTML = cardHtml;
        }

        // Navigation functions
        function goToDashboard() {
            window.location.href = 'user_profile.php';
        }

        function navigateTo(link) {
            window.location.href = link;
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
        function logout() {
            localStorage.removeItem('userLoggedIn');
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        // Check auth
        function checkAuth() {
            if (!localStorage.getItem('userLoggedIn') && !localStorage.getItem('user')) {
                window.location.href = 'login.php';
            }
        }

        // Simulate status update (for demo - in real app, this would come from server)
        function simulateStatusUpdate() {
            // Uncomment to test different statuses
            // templateData.status = 'approved';
            // templateData.status = 'rejected';
            // localStorage.setItem('submittedTemplate', JSON.stringify(templateData));
        }

        // Initialize
        function init() {
            checkAuth();
            loadTemplateData();
            // simulateStatusUpdate(); // Uncomment to test other statuses
        }

        init();
    </script>
</body>
</html>