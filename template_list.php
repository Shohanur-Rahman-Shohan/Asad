<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Templates - AI Resume Maker</title>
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

        .nav-login {
            background: transparent;
            border: 1.5px solid #1e3a8a;
            color: #1e3a8a;
        }

        .nav-login:hover {
            background: #1e3a8a;
            color: white;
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
            text-align: center;
            margin-bottom: 40px;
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

        /* ===== FILTER BAR ===== */
        .filter-bar {
            background: white;
            border-radius: 12px;
            padding: 16px 24px;
            margin-bottom: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .filter-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 8px 20px;
            border: 1.5px solid #e5e7eb;
            background: white;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            color: #4b5563;
        }

        .filter-btn:hover {
            border-color: #1e3a8a;
            color: #1e3a8a;
        }

        .filter-btn.active {
            background: #1e3a8a;
            border-color: #1e3a8a;
            color: white;
        }

        .sort-select {
            padding: 8px 16px;
            border: 1.5px solid #e5e7eb;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
            background: white;
            cursor: pointer;
            outline: none;
        }

        .results-count {
            font-size: 14px;
            color: #6b7280;
        }

        /* ===== TEMPLATE GRID ===== */
        .templates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 28px;
        }

        /* Template Card */
        .template-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            cursor: pointer;
        }

        .template-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        /* Template Preview Image */
        .template-preview {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .preview-icon {
            font-size: 80px;
            transition: transform 0.3s;
        }

        .template-card:hover .preview-icon {
            transform: scale(1.05);
        }

        .price-tag {
            position: absolute;
            top: 16px;
            right: 16px;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(5px);
        }

        .price-tag.free {
            background: #10b981;
            color: white;
        }

        .price-tag.paid {
            background: #f59e0b;
            color: white;
        }

        /* Template Info */
        .template-info {
            padding: 20px;
        }

        .template-name {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .template-description {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .template-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            font-size: 12px;
        }

        .template-category {
            background: #f3f4f6;
            padding: 4px 10px;
            border-radius: 20px;
            color: #4b5563;
        }

        .template-sales {
            color: #9ca3af;
        }

        /* Card Buttons */
        .card-buttons {
            display: flex;
            gap: 10px;
            margin-top: 16px;
        }

        .btn-preview {
            flex: 1;
            padding: 10px;
            border: 1.5px solid #e5e7eb;
            background: white;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            color: #4b5563;
        }

        .btn-preview:hover {
            border-color: #1e3a8a;
            color: #1e3a8a;
        }

        .btn-use {
            flex: 1;
            padding: 10px;
            border: none;
            background: linear-gradient(135deg, #1e3a8a 0%, #667eea 100%);
            color: white;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-use:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30,58,138,0.3);
        }

        /* Badge */
        .featured-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background: #ef4444;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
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
                padding: 24px 20px;
            }
            
            .filter-bar {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filter-group {
                justify-content: center;
            }
            
            .sort-select {
                width: 100%;
            }
            
            .templates-grid {
                grid-template-columns: 1fr;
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
            <div class="nav-buttons" id="navButtons">
                <!-- Dynamic nav buttons based on login state -->
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="container">
        
        <!-- Page Header -->
        <div class="page-header">
            <h1>🎨 Browse Templates</h1>
            <p>Choose a design that fits your style</p>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <div class="filter-group">
                <button class="filter-btn active" data-filter="all">All Templates</button>
                <button class="filter-btn" data-filter="free">Free</button>
                <button class="filter-btn" data-filter="paid">Paid</button>
            </div>
            <div class="filter-group">
                <select class="sort-select" id="sortSelect">
                    <option value="popular">🔥 Most Popular</option>
                    <option value="newest">✨ Newest First</option>
                    <option value="price-low">💰 Price: Low to High</option>
                    <option value="price-high">💰 Price: High to Low</option>
                </select>
                <span class="results-count" id="resultsCount">0 templates</span>
            </div>
        </div>

        <!-- Templates Grid -->
        <div id="templatesGrid" class="templates-grid">
            <!-- Templates will be loaded dynamically -->
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>

    <script>
        // Template database
        const templates = [
            {
                id: 1,
                name: "Modern Pro",
                description: "Clean, professional design perfect for corporate jobs. ATS-friendly layout.",
                category: "Resume",
                price: 0,
                sales: 15420,
                featured: true,
                createdAt: "2024-01-15",
                previewIcon: "📘",
                popular: 95
            },
            {
                id: 2,
                name: "Creative Designer",
                description: "Stand out with this creative layout. Perfect for designers & artists.",
                category: "Resume",
                price: 4.99,
                sales: 8920,
                featured: false,
                createdAt: "2024-01-20",
                previewIcon: "🎨",
                popular: 88
            },
            {
                id: 3,
                name: "Executive Suite",
                description: "Premium template for senior professionals and executives.",
                category: "CV",
                price: 9.99,
                sales: 3450,
                featured: true,
                createdAt: "2024-01-10",
                previewIcon: "💼",
                popular: 92
            },
            {
                id: 4,
                name: "Minimalist",
                description: "Simple, elegant, and focused on content. Less is more.",
                category: "Resume",
                price: 0,
                sales: 18700,
                featured: false,
                createdAt: "2023-12-01",
                previewIcon: "✨",
                popular: 90
            },
            {
                id: 5,
                name: "Academic CV",
                description: "Perfect for academia, research positions, and publications.",
                category: "CV",
                price: 7.99,
                sales: 2100,
                featured: false,
                createdAt: "2024-01-05",
                previewIcon: "🎓",
                popular: 75
            },
            {
                id: 6,
                name: "Tech Developer",
                description: "Modern design with tech skills visualization. Perfect for developers.",
                category: "Resume",
                price: 5.99,
                sales: 6300,
                featured: true,
                createdAt: "2024-01-18",
                previewIcon: "💻",
                popular: 85
            },
            {
                id: 7,
                name: "Classic Professional",
                description: "Timeless design that never goes out of style.",
                category: "Resume",
                price: 0,
                sales: 12300,
                featured: false,
                createdAt: "2023-12-15",
                previewIcon: "📄",
                popular: 82
            },
            {
                id: 8,
                name: "Healthcare Pro",
                description: "Specifically designed for medical and healthcare professionals.",
                category: "CV",
                price: 8.99,
                sales: 1800,
                featured: false,
                createdAt: "2024-01-08",
                previewIcon: "🏥",
                popular: 70
            }
        ];

        let currentFilter = 'all';
        let currentSort = 'popular';
        let filteredTemplates = [...templates];

        // Check login state
        function isLoggedIn() {
            return localStorage.getItem('userLoggedIn') === 'true' || localStorage.getItem('user') !== null;
        }

        // Update navbar based on login state
        function updateNavbar() {
            const navButtons = document.getElementById('navButtons');
            const loggedIn = isLoggedIn();
            
            if (loggedIn) {
                navButtons.innerHTML = `
                    <a href="user_profile.php" class="nav-btn nav-dashboard">📊 Dashboard</a>
                    <button onclick="logout()" class="nav-btn nav-logout">🚪 Logout</button>
                `;
            } else {
                navButtons.innerHTML = `
                    <a href="login.php" class="nav-btn nav-login">🔐 Login</a>
                `;
            }
        }

        // Logout function
        function logout() {
            localStorage.removeItem('userLoggedIn');
            localStorage.removeItem('user');
            showToast('Logged out successfully', 'success');
            setTimeout(() => {
                location.reload();
            }, 500);
        }

        // Filter and sort templates
        function filterAndSortTemplates() {
            let result = [...templates];
            
            // Apply filter
            if (currentFilter === 'free') {
                result = result.filter(t => t.price === 0);
            } else if (currentFilter === 'paid') {
                result = result.filter(t => t.price > 0);
            }
            
            // Apply sort
            if (currentSort === 'popular') {
                result.sort((a, b) => b.popular - a.popular);
            } else if (currentSort === 'newest') {
                result.sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt));
            } else if (currentSort === 'price-low') {
                result.sort((a, b) => a.price - b.price);
            } else if (currentSort === 'price-high') {
                result.sort((a, b) => b.price - a.price);
            }
            
            filteredTemplates = result;
            document.getElementById('resultsCount').textContent = `${result.length} template${result.length !== 1 ? 's' : ''}`;
            renderTemplates();
        }

        // Render templates grid
        function renderTemplates() {
            const grid = document.getElementById('templatesGrid');
            
            if (filteredTemplates.length === 0) {
                grid.innerHTML = `
                    <div class="empty-state" style="grid-column: 1/-1;">
                        <div class="empty-icon">🎨</div>
                        <h3>No templates found</h3>
                        <p>Try changing your filter criteria</p>
                    </div>
                `;
                return;
            }
            
            grid.innerHTML = filteredTemplates.map(template => `
                <div class="template-card" data-id="${template.id}">
                    <div class="template-preview">
                        ${template.featured ? '<span class="featured-badge">🔥 Featured</span>' : ''}
                        <div class="preview-icon">${template.previewIcon}</div>
                        <div class="price-tag ${template.price === 0 ? 'free' : 'paid'}">
                            ${template.price === 0 ? 'FREE' : `$${template.price}`}
                        </div>
                    </div>
                    <div class="template-info">
                        <h3 class="template-name">${template.name}</h3>
                        <p class="template-description">${template.description}</p>
                        <div class="template-meta">
                            <span class="template-category">${template.category}</span>
                            <span class="template-sales">📊 ${template.sales.toLocaleString()} uses</span>
                        </div>
                        <div class="card-buttons">
                            <button class="btn-preview" onclick="previewTemplate(${template.id})">👁️ Preview</button>
                            <button class="btn-use" onclick="useTemplate(${template.id})">Use Template →</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Preview template
        function previewTemplate(templateId) {
            const template = templates.find(t => t.id === templateId);
            if (template) {
                localStorage.setItem('previewTemplate', JSON.stringify(template));
                window.location.href = 'template_preview.php';
            }
        }

        // Use template (handle auth and payment)
        function useTemplate(templateId) {
            const template = templates.find(t => t.id === templateId);
            
            if (!template) return;
            
            // Check if logged in
            if (!isLoggedIn()) {
                showToast('Please login to use templates', 'error');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1000);
                return;
            }
            
            // Store selected template
            localStorage.setItem('selectedTemplate', JSON.stringify(template));
            
            // Check if paid template
            if (template.price > 0) {
                showToast('Redirecting to checkout...', 'info');
                setTimeout(() => {
                    window.location.href = 'checkout.php';
                }, 500);
            } else {
                showToast('Free template selected! Redirecting...', 'success');
                setTimeout(() => {
                    window.location.href = 'generate_resume.php';
                }, 500);
            }
        }

        // Show toast notification
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.style.backgroundColor = type === 'error' ? '#ef4444' : type === 'success' ? '#10b981' : '#111827';
            toast.style.display = 'block';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        // Event listeners for filters
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentFilter = btn.dataset.filter;
                filterAndSortTemplates();
            });
        });

        document.getElementById('sortSelect').addEventListener('change', (e) => {
            currentSort = e.target.value;
            filterAndSortTemplates();
        });

        // Initialize page
        function init() {
            updateNavbar();
            filterAndSortTemplates();
        }

        init();
    </script>
</body>
</html>