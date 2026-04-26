<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template Preview - AI Resume Maker</title>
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
            max-width: 1400px;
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

        .btn-outline {
            border: 1.5px solid #1e3a8a;
            color: #1e3a8a;
        }

        .btn-outline:hover {
            background-color: #1e3a8a;
            color: white;
        }

        .logout-btn {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .logout-btn:hover {
            background-color: #dc2626;
        }

        /* ========== MAIN CONTAINER ========== */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 32px;
        }

        /* ========== PAGE HEADER ========== */
        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .page-header p {
            font-size: 16px;
            color: #6b7280;
        }

        /* ========== TWO COLUMN LAYOUT ========== */
        .preview-layout {
            display: flex;
            gap: 32px;
            align-items: flex-start;
        }

        /* LEFT SIDE - Large Template Preview */
        .template-preview {
            flex: 2;
            background: #e5e7eb;
            padding: 32px;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .preview-paper {
            background: white;
            width: 100%;
            max-width: 210mm;
            margin: 0 auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .preview-paper:hover {
            transform: scale(1.02);
        }

        /* Template Preview Content */
        .template-content {
            padding: 40px;
            font-family: 'Inter', sans-serif;
        }

        /* Template Type Colors */
        .template-modern .template-header {
            text-align: center;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 30px;
            margin: -40px -40px 30px -40px;
        }

        .template-classic .template-header {
            border-bottom: 3px solid #1e3a8a;
            margin-bottom: 20px;
            padding-bottom: 20px;
        }

        .template-creative .template-header {
            background: #fef3c7;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .template-name {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .template-title {
            font-size: 16px;
            opacity: 0.9;
        }

        .template-contact {
            display: flex;
            justify-content: center;
            gap: 20px;
            font-size: 12px;
            margin-top: 12px;
        }

        .template-section {
            margin-bottom: 20px;
        }

        .template-section-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 10px;
            padding-bottom: 4px;
            border-bottom: 2px solid #e5e7eb;
        }

        .template-skill-tag {
            background: #e5e7eb;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
            margin: 2px;
        }

        /* RIGHT SIDE - Info & Actions */
        .info-panel {
            flex: 1;
            position: sticky;
            top: 100px;
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .template-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .badge-free {
            background: #d1fae5;
            color: #059669;
        }

        .badge-paid {
            background: #fed7aa;
            color: #9a3412;
        }

        .template-name-large {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .template-category {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .price-section {
            margin: 20px 0;
            padding: 16px;
            background: #f9fafb;
            border-radius: 12px;
            text-align: center;
        }

        .price {
            font-size: 32px;
            font-weight: 800;
            color: #1e3a8a;
        }

        .price.free {
            color: #10b981;
        }

        .price-label {
            font-size: 14px;
            color: #6b7280;
            margin-top: 4px;
        }

        /* Author Section */
        .author-section {
            margin: 20px 0;
            padding: 16px;
            background: #fef3c7;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .author-icon {
            width: 48px;
            height: 48px;
            background: #1e3a8a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .author-info h4 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .author-info p {
            font-size: 12px;
            color: #6b7280;
        }

        /* Action Buttons */
        .action-buttons {
            margin: 24px 0;
        }

        .btn-use {
            width: 100%;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 12px;
        }

        .btn-use:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30,58,138,0.3);
        }

        .btn-use.free {
            background: linear-gradient(135deg, #059669, #10b981);
        }

        .btn-back {
            width: 100%;
            background: #f3f4f6;
            color: #4b5563;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: #e5e7eb;
        }

        /* Features List */
        .features-list {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .features-list h4 {
            font-size: 14px;
            margin-bottom: 12px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 8px;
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
            .preview-layout {
                flex-direction: column;
            }
            
            .info-panel {
                position: static;
                width: 100%;
            }
            
            .template-preview {
                padding: 16px;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="home.php" class="logo">AI Resume <span>Maker</span></a>
            <div class="nav-links" id="navLinks">
                <!-- Dynamic nav based on login status -->
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>👁️ Template Preview</h1>
            <p>See how your resume will look with this template</p>
        </div>

        <div class="preview-layout">
            <!-- LEFT SIDE - Large Template Preview -->
            <div class="template-preview">
                <div class="preview-paper" id="templatePreview">
                    <!-- Dynamic template preview based on selected template -->
                </div>
            </div>

            <!-- RIGHT SIDE - Info & Actions -->
            <div class="info-panel" id="infoPanel">
                <!-- Dynamic content based on template -->
            </div>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        // Template database
        const TEMPLATES = {
            1: {
                id: 1,
                name: "Modern Professional",
                category: "Professional / Corporate",
                type: "Resume",
                price: 0,
                isFree: true,
                author: "AI Resume Team",
                authorAvatar: "🤖",
                salesCount: 12453,
                features: ["ATS-friendly", "Clean layout", "Professional fonts", "Print ready"]
            },
            2: {
                id: 2,
                name: "Creative Designer",
                category: "Creative / Artistic",
                type: "Resume",
                price: 8,
                isFree: false,
                author: "Sarah Chen",
                authorAvatar: "🎨",
                salesCount: 3421,
                features: ["Unique design", "Color accents", "Portfolio ready", "Modern layout"]
            },
            3: {
                id: 3,
                name: "Executive Suite",
                category: "Executive / Leadership",
                type: "CV",
                price: 12,
                isFree: false,
                author: "Michael Roberts",
                authorAvatar: "👔",
                salesCount: 2156,
                features: ["Premium design", "Achievement focused", "Executive summary", "High-end finish"]
            },
            4: {
                id: 4,
                name: "Minimalist",
                category: "Clean / Simple",
                type: "Resume",
                price: 0,
                isFree: true,
                author: "AI Resume Team",
                authorAvatar: "✨",
                salesCount: 8921,
                features: ["Clean design", "Focus on content", "Easy to read", "ATS-friendly"]
            },
            5: {
                id: 5,
                name: "Tech Lead",
                category: "Technology / IT",
                type: "Resume",
                price: 10,
                isFree: false,
                author: "David Kim",
                authorAvatar: "💻",
                salesCount: 1876,
                features: ["Tech-focused", "Skills highlight", "Project showcase", "Developer friendly"]
            },
            6: {
                id: 6,
                name: "Academic CV",
                category: "Academic / Research",
                type: "CV",
                price: 0,
                isFree: true,
                author: "AI Resume Team",
                authorAvatar: "📚",
                salesCount: 5432,
                features: ["Publications section", "Research focus", "Citation ready", "Academic format"]
            }
        };

        // Get template ID from URL parameter
        function getTemplateId() {
            const urlParams = new URLSearchParams(window.location.search);
            return parseInt(urlParams.get('id')) || 1;
        }

        let currentTemplate = null;
        let isLoggedIn = false;

        // Check login status
        function checkLoginStatus() {
            const user = localStorage.getItem('user');
            isLoggedIn = !!user;
            updateNavbar();
            return isLoggedIn;
        }

        // Update navbar based on login status
        function updateNavbar() {
            const navLinks = document.getElementById('navLinks');
            if (isLoggedIn) {
                navLinks.innerHTML = `
                    <a href="user_profile.php" class="nav-link">Dashboard</a>
                    <button onclick="handleLogout()" class="logout-btn">Logout</button>
                `;
            } else {
                navLinks.innerHTML = `
                    <a href="login.php" class="nav-link btn-outline">Login</a>
                    <a href="register.php" class="nav-link">Register</a>
                `;
            }
        }

        // Load template data
        function loadTemplate() {
            const id = getTemplateId();
            currentTemplate = TEMPLATES[id] || TEMPLATES[1];
            
            renderTemplatePreview();
            renderInfoPanel();
        }

        // Render template preview (different styles for different templates)
        function renderTemplatePreview() {
            const container = document.getElementById('templatePreview');
            const t = currentTemplate;
            
            // Different preview styles based on template
            let previewHtml = '';
            
            if (t.id === 1) { // Modern Professional
                previewHtml = `
                    <div class="template-content template-modern">
                        <div class="template-header">
                            <div class="template-name">SARAH JOHNSON</div>
                            <div class="template-title">Senior Software Engineer</div>
                            <div class="template-contact">
                                <span>📧 sarah.johnson@email.com</span>
                                <span>📞 (555) 123-4567</span>
                                <span>📍 San Francisco, CA</span>
                            </div>
                        </div>
                        <div class="template-section">
                            <div class="template-section-title">Professional Summary</div>
                            <p style="font-size: 13px; line-height: 1.5;">Results-driven Software Engineer with 8+ years of experience in full-stack development. Expert in React, Node.js, and cloud technologies. Proven track record of delivering scalable solutions.</p>
                        </div>
                        <div class="template-section">
                            <div class="template-section-title">Work Experience</div>
                            <div style="margin-bottom: 12px;">
                                <div><strong>Senior Software Engineer</strong> | Tech Corp</div>
                                <div style="font-size: 11px; color: #6b7280;">2020 - Present</div>
                                <div style="font-size: 12px; margin-top: 4px;">Led development of microservices architecture serving 1M+ users.</div>
                            </div>
                        </div>
                        <div class="template-section">
                            <div class="template-section-title">Education</div>
                            <div><strong>M.S. Computer Science</strong> | Stanford University</div>
                        </div>
                        <div class="template-section">
                            <div class="template-section-title">Skills</div>
                            <div>
                                <span class="template-skill-tag">JavaScript</span>
                                <span class="template-skill-tag">React</span>
                                <span class="template-skill-tag">Node.js</span>
                                <span class="template-skill-tag">Python</span>
                                <span class="template-skill-tag">AWS</span>
                            </div>
                        </div>
                    </div>
                `;
            } else if (t.id === 2) { // Creative Designer
                previewHtml = `
                    <div class="template-content template-creative">
                        <div class="template-header">
                            <div class="template-name">✨ ALEX MORGAN</div>
                            <div class="template-title">Creative Director & Designer</div>
                            <div class="template-contact">alex.morgan@creative.com | @alexdesigns</div>
                        </div>
                        <div class="template-section">
                            <div class="template-section-title">About Me</div>
                            <p>Creative professional with 10+ years of experience in branding and digital design.</p>
                        </div>
                        <div class="template-section">
                            <div class="template-section-title">Portfolio Highlights</div>
                            <div>• Led rebranding for 20+ Fortune 500 companies</div>
                            <div>• Award-winning design portfolio</div>
                        </div>
                    </div>
                `;
            } else if (t.id === 3) { // Executive Suite
                previewHtml = `
                    <div class="template-content template-classic">
                        <div class="template-header">
                            <div class="template-name">ROBERT CHEN</div>
                            <div class="template-title">Chief Technology Officer</div>
                        </div>
                        <div class="template-section">
                            <div class="template-section-title">Executive Summary</div>
                            <p>Visionary technology executive with 15+ years of leadership experience driving digital transformation.</p>
                        </div>
                        <div class="template-section">
                            <div class="template-section-title">Key Achievements</div>
                            <div>• Scaled engineering team from 10 to 200+ employees</div>
                            <div>• Reduced operational costs by 35% through cloud optimization</div>
                        </div>
                    </div>
                `;
            } else {
                // Default preview
                previewHtml = `
                    <div class="template-content">
                        <div class="template-header" style="margin-bottom: 20px;">
                            <div class="template-name" style="font-size: 28px; font-weight: 700;">JOHN DOE</div>
                            <div style="color: #6b7280;">Professional Title</div>
                        </div>
                        <div class="template-section">
                            <div class="template-section-title">Experience</div>
                            <p>Sample content for ${t.name} template preview.</p>
                        </div>
                        <div class="template-section">
                            <div class="template-section-title">Skills</div>
                            <span class="template-skill-tag">Skill 1</span>
                            <span class="template-skill-tag">Skill 2</span>
                        </div>
                    </div>
                `;
            }
            
            container.innerHTML = previewHtml;
        }

        // Render info panel
        function renderInfoPanel() {
            const t = currentTemplate;
            const panel = document.getElementById('infoPanel');
            
            panel.innerHTML = `
                <div class="template-badge ${t.isFree ? 'badge-free' : 'badge-paid'}">
                    ${t.isFree ? '🎉 FREE TEMPLATE' : '💰 PREMIUM TEMPLATE'}
                </div>
                
                <div class="template-name-large">${escapeHtml(t.name)}</div>
                <div class="template-category">
                    📁 ${t.category} | 📄 ${t.type}
                </div>
                
                <div class="price-section">
                    <div class="price ${t.isFree ? 'free' : ''}">
                        ${t.isFree ? 'FREE' : `$${t.price}`}
                    </div>
                    <div class="price-label">One-time purchase • Lifetime access</div>
                </div>
                
                <div class="author-section">
                    <div class="author-icon">${t.authorAvatar}</div>
                    <div class="author-info">
                        <h4>Created by ${escapeHtml(t.author)}</h4>
                        <p>${t.salesCount.toLocaleString()} users have used this template</p>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button class="btn-use ${t.isFree ? 'free' : ''}" onclick="handleUseTemplate()">
                        ${t.isFree ? '✅ Use this Template for Free' : '🛒 Buy Template - $' + t.price}
                    </button>
                    <button class="btn-back" onclick="goBack()">
                        ← Back to Templates
                    </button>
                </div>
                
                <div class="features-list">
                    <h4>✨ Template Features</h4>
                    ${t.features.map(f => `
                        <div class="feature-item">
                            <span>✓</span> ${escapeHtml(f)}
                        </div>
                    `).join('')}
                </div>
            `;
        }

        // Handle template usage
        function handleUseTemplate() {
            // Save selected template
            localStorage.setItem('selected_template', JSON.stringify({
                id: currentTemplate.id,
                name: currentTemplate.name,
                price: currentTemplate.price,
                isFree: currentTemplate.isFree
            }));
            
            if (!isLoggedIn) {
                showToast('Please login to use this template', 'error');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1000);
                return;
            }
            
            if (currentTemplate.isFree) {
                showToast('Template selected! Redirecting to resume builder...', 'success');
                setTimeout(() => {
                    window.location.href = 'generate_resume.php';
                }, 800);
            } else {
                showToast('Redirecting to checkout...', 'info');
                setTimeout(() => {
                    window.location.href = `checkout.php?template=${currentTemplate.id}&price=${currentTemplate.price}`;
                }, 800);
            }
        }

        function goBack() {
            window.location.href = 'template_list.php';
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
            checkLoginStatus();
            loadTemplate();
        });
    </script>
</body>
</html>