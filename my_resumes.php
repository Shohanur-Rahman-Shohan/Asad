<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Resumes - AI Resume Maker</title>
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
            max-width: 1280px;
            margin: 0 auto;
            padding: 40px 32px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-title h1 {
            font-size: 32px;
            color: white;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .header-title p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
        }

        .btn-create {
            background: white;
            color: #1e3a8a;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* ===== RESUME GRID ===== */
        .resumes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
            margin-top: 20px;
        }

        /* Resume Card */
        .resume-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        .resume-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        /* Card Header */
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .resume-icon {
            font-size: 40px;
        }

        .resume-type {
            background: #e0e7ff;
            color: #1e3a8a;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Resume Title */
        .resume-title {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        /* Resume Meta Info */
        .resume-meta {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 12px;
            color: #6b7280;
        }

        .resume-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Template Badge */
        .template-badge {
            display: inline-block;
            background: #f3f4f6;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            color: #4b5563;
            margin-bottom: 16px;
        }

        /* Action Buttons */
        .card-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }

        .action-btn {
            flex: 1;
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .action-view {
            background: #e0e7ff;
            color: #1e3a8a;
        }

        .action-view:hover {
            background: #1e3a8a;
            color: white;
        }

        .action-edit {
            background: #fef3c7;
            color: #92400e;
        }

        .action-edit:hover {
            background: #f59e0b;
            color: white;
        }

        .action-download {
            background: #d1fae5;
            color: #065f46;
        }

        .action-download:hover {
            background: #10b981;
            color: white;
        }

        .action-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-delete:hover {
            background: #dc2626;
            color: white;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 20px;
            margin-top: 40px;
        }

        .empty-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 24px;
            color: #111827;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #6b7280;
            margin-bottom: 30px;
        }

        .empty-btn {
            background: linear-gradient(135deg, #1e3a8a 0%, #667eea 100%);
            color: white;
            padding: 12px 32px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .empty-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30,58,138,0.3);
        }

        /* ===== TOAST NOTIFICATION ===== */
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

        .toast.success {
            background: #10b981;
        }

        .toast.error {
            background: #ef4444;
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

        /* Confirm Modal */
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
            z-index: 2000;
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

        .modal p {
            margin-bottom: 24px;
            color: #6b7280;
        }

        .modal-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .modal-btn {
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
        }

        .modal-confirm {
            background: #dc2626;
            color: white;
        }

        .modal-cancel {
            background: #e5e7eb;
            color: #374151;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 24px 20px;
            }
            
            .page-header {
                flex-direction: column;
                text-align: center;
            }
            
            .resumes-grid {
                grid-template-columns: 1fr;
            }
            
            .card-actions {
                flex-wrap: wrap;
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
    <div class="container">
        
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-title">
                <h1>📄 My Resumes</h1>
                <p>Manage your saved resumes</p>
            </div>
            <button class="btn-create" onclick="window.location.href='select_resume_cv.php'">
                + Create New Resume
            </button>
        </div>

        <!-- Resumes Grid Container -->
        <div id="resumesGrid" class="resumes-grid">
            <!-- Resumes will be loaded dynamically -->
        </div>
    </div>

    <!-- Empty State Template (hidden) -->
    <template id="emptyStateTemplate">
        <div class="empty-state">
            <div class="empty-icon">📂</div>
            <h3>No resumes yet</h3>
            <p>You haven't created any resumes. Start building your professional career!</p>
            <button class="empty-btn" onclick="window.location.href='select_resume_cv.php'">
                ✨ Create Your First Resume
            </button>
        </div>
    </template>

    <!-- Resume Card Template (hidden) -->
    <template id="resumeCardTemplate">
        <div class="resume-card">
            <div class="card-header">
                <div class="resume-icon">📄</div>
                <span class="resume-type"></span>
            </div>
            <h3 class="resume-title"></h3>
            <div class="resume-meta">
                <span>📅 <span class="created-date"></span></span>
                <span>🕒 Last edited: <span class="edited-date"></span></span>
            </div>
            <div class="template-badge">
                🎨 Template: <span class="template-name"></span>
            </div>
            <div class="card-actions">
                <button class="action-btn action-view" onclick="viewResume(this)">👁️ View</button>
                <button class="action-btn action-edit" onclick="editResume(this)">✏️ Edit</button>
                <button class="action-btn action-download" onclick="downloadResume(this)">📥 Download</button>
                <button class="action-btn action-delete" onclick="deleteResume(this)">🗑️ Delete</button>
            </div>
        </div>
    </template>

    <!-- Confirm Delete Modal -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal">
            <h3>Delete Resume?</h3>
            <p>Are you sure you want to delete "<span id="deleteResumeTitle"></span>"? This action cannot be undone.</p>
            <div class="modal-buttons">
                <button class="modal-btn modal-cancel" onclick="closeDeleteModal()">Cancel</button>
                <button class="modal-btn modal-confirm" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>

    <script>
        // Sample resume data structure
        let resumes = [];
        let deleteTargetId = null;

        // Load resumes from localStorage
        function loadResumes() {
            const saved = localStorage.getItem('userResumes');
            if (saved) {
                resumes = JSON.parse(saved);
            } else {
                // Sample demo data
                resumes = [
                    {
                        id: '1',
                        title: 'Software Engineer Resume',
                        type: 'Resume',
                        template: 'Modern Pro',
                        created: '2024-01-15',
                        lastEdited: '2024-01-20',
                        jobTitle: 'Software Engineer',
                        company: 'Tech Corp',
                        description: 'Experienced software engineer with 5+ years...'
                    },
                    {
                        id: '2',
                        title: 'Product Manager CV',
                        type: 'CV',
                        template: 'Executive',
                        created: '2024-01-10',
                        lastEdited: '2024-01-18',
                        jobTitle: 'Product Manager',
                        company: 'Startup Inc',
                        description: 'Product management professional...'
                    },
                    {
                        id: '3',
                        title: 'Frontend Developer Resume',
                        type: 'Resume',
                        template: 'Creative Designer',
                        created: '2024-01-05',
                        lastEdited: '2024-01-12',
                        jobTitle: 'Frontend Developer',
                        company: 'Web Agency',
                        description: 'React, Vue.js specialist...'
                    }
                ];
                saveResumes();
            }
            renderResumes();
        }

        // Save resumes to localStorage
        function saveResumes() {
            localStorage.setItem('userResumes', JSON.stringify(resumes));
        }

        // Render resumes grid
        function renderResumes() {
            const grid = document.getElementById('resumesGrid');
            
            if (!resumes || resumes.length === 0) {
                // Show empty state
                const template = document.getElementById('emptyStateTemplate');
                const clone = template.content.cloneNode(true);
                grid.innerHTML = '';
                grid.appendChild(clone);
                return;
            }

            // Sort by last edited (newest first)
            const sortedResumes = [...resumes].sort((a, b) => 
                new Date(b.lastEdited) - new Date(a.lastEdited)
            );

            grid.innerHTML = '';
            
            sortedResumes.forEach(resume => {
                const template = document.getElementById('resumeCardTemplate');
                const card = template.content.cloneNode(true);
                
                // Set card data
                card.querySelector('.resume-icon').textContent = resume.type === 'Resume' ? '📄' : '📑';
                card.querySelector('.resume-type').textContent = resume.type;
                card.querySelector('.resume-title').textContent = resume.title;
                card.querySelector('.created-date').textContent = formatDate(resume.created);
                card.querySelector('.edited-date').textContent = formatDate(resume.lastEdited);
                card.querySelector('.template-name').textContent = resume.template;
                
                // Store resume id on card for actions
                const cardElement = card.querySelector('.resume-card');
                cardElement.dataset.id = resume.id;
                
                grid.appendChild(card);
            });
        }

        // Format date for display
        function formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffTime = Math.abs(now - date);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays === 0) return 'Today';
            if (diffDays === 1) return 'Yesterday';
            if (diffDays < 7) return `${diffDays} days ago`;
            
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }

        // View resume
        function viewResume(button) {
            const card = button.closest('.resume-card');
            const resumeId = card.dataset.id;
            const resume = resumes.find(r => r.id === resumeId);
            
            if (resume) {
                localStorage.setItem('currentResumeView', JSON.stringify(resume));
                window.location.href = 'resume_preview.php';
            }
        }

        // Edit resume
        function editResume(button) {
            const card = button.closest('.resume-card');
            const resumeId = card.dataset.id;
            const resume = resumes.find(r => r.id === resumeId);
            
            if (resume) {
                localStorage.setItem('editingResume', JSON.stringify(resume));
                window.location.href = 'edit_resume.php';
            }
        }

        // Download resume (simulate PDF download)
        function downloadResume(button) {
            const card = button.closest('.resume-card');
            const resumeId = card.dataset.id;
            const resume = resumes.find(r => r.id === resumeId);
            
            if (resume) {
                // Simulate PDF generation
                showToast(`Downloading "${resume.title}.pdf"...`, 'success');
                
                // In real implementation, this would generate actual PDF
                setTimeout(() => {
                    const content = `
                        Resume: ${resume.title}
                        Type: ${resume.type}
                        Template: ${resume.template}
                        Job Title: ${resume.jobTitle}
                        Company: ${resume.company}
                        Description: ${resume.description}
                    `;
                    
                    const blob = new Blob([content], { type: 'text/plain' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `${resume.title}.txt`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                    
                    showToast(`✓ ${resume.title} downloaded!`, 'success');
                }, 500);
            }
        }

        // Delete resume (show modal)
        function deleteResume(button) {
            const card = button.closest('.resume-card');
            const resumeId = card.dataset.id;
            const resume = resumes.find(r => r.id === resumeId);
            
            if (resume) {
                deleteTargetId = resumeId;
                document.getElementById('deleteResumeTitle').textContent = resume.title;
                document.getElementById('deleteModal').style.display = 'flex';
            }
        }

        // Confirm delete
        function confirmDelete() {
            if (deleteTargetId) {
                const index = resumes.findIndex(r => r.id === deleteTargetId);
                if (index !== -1) {
                    const deleted = resumes.splice(index, 1)[0];
                    saveResumes();
                    renderResumes();
                    showToast(`✓ "${deleted.title}" deleted`, 'success');
                }
            }
            closeDeleteModal();
        }

        // Close delete modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteTargetId = null;
        }

        // Show toast notification
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = `toast ${type}`;
            toast.style.display = 'block';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        // Logout function
        function logout() {
            localStorage.removeItem('userLoggedIn');
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        // Check authentication
        function checkAuth() {
            if (!localStorage.getItem('userLoggedIn') && !localStorage.getItem('user')) {
                window.location.href = 'login.php';
            }
        }

        // Initialize page
        function init() {
            checkAuth();
            loadResumes();
        }

        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // Start
        init();
    </script>
</body>
</html>