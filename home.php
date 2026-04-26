<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Resume Maker - Create Professional Resumes with AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #1a1a1a;
            line-height: 1.5;
        }

        /* Container */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* ========== 1. NAVBAR ========== */
        .navbar {
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 20px 32px;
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
            gap: 12px;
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

        .btn-primary-nav {
            background-color: #1e3a8a;
            color: white;
        }

        .btn-primary-nav:hover {
            background-color: #152c63;
            color: white;
        }

        /* ========== 2. HERO SECTION ========== */
        .hero {
            padding: 80px 0 100px;
            text-align: center;
        }

        .hero h1 {
            font-size: 56px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 24px;
            color: #111827;
            letter-spacing: -1px;
        }

        .hero h1 .highlight {
            color: #1e3a8a;
            position: relative;
            display: inline-block;
        }

        .hero p {
            font-size: 20px;
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto 40px;
            font-weight: 400;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
        }

        .btn-primary {
            background-color: #1e3a8a;
            color: white;
            padding: 14px 32px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            background-color: #152c63;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30,58,138,0.2);
        }

        .btn-secondary {
            background-color: white;
            color: #1e3a8a;
            padding: 14px 32px;
            border: 2px solid #1e3a8a;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            background-color: #f3f4f6;
            transform: translateY(-2px);
        }

        /* ========== 3. TEMPLATE PREVIEW SECTION ========== */
        .templates-section {
            padding: 60px 0;
            background-color: #f9fafb;
        }

        .section-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .section-header h2 {
            font-size: 36px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 12px;
        }

        .section-header p {
            font-size: 18px;
            color: #6b7280;
        }

        .template-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 32px;
        }

        .template-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .template-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 30px rgba(0,0,0,0.12);
        }

        .template-image {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 240px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
        }

        /* Different colors for each template image */
        .template-card:nth-child(1) .template-image { background: linear-gradient(135deg, #1e3a8a, #3b82f6); }
        .template-card:nth-child(2) .template-image { background: linear-gradient(135deg, #0f766e, #14b8a6); }
        .template-card:nth-child(3) .template-image { background: linear-gradient(135deg, #b45309, #f59e0b); }
        .template-card:nth-child(4) .template-image { background: linear-gradient(135deg, #be123c, #f43f5e); }
        .template-card:nth-child(5) .template-image { background: linear-gradient(135deg, #4c1d95, #8b5cf6); }
        .template-card:nth-child(6) .template-image { background: linear-gradient(135deg, #1e40af, #06b6d4); }

        .template-info {
            padding: 20px;
        }

        .template-name {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #111827;
        }

        .template-price {
            font-size: 14px;
            color: #10b981;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .preview-btn {
            width: 100%;
            padding: 10px;
            background-color: #f3f4f6;
            border: none;
            border-radius: 8px;
            color: #1e3a8a;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .preview-btn:hover {
            background-color: #1e3a8a;
            color: white;
        }

        /* ========== 4. FEATURES SECTION ========== */
        .features-section {
            padding: 80px 0;
            background-color: white;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            margin-top: 20px;
        }

        .feature-card {
            text-align: center;
            padding: 32px 24px;
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #111827;
        }

        .feature-card p {
            color: #6b7280;
            font-size: 16px;
        }

        /* ========== 5. CTA SECTION ========== */
        .cta-section {
            padding: 60px 0 80px;
            background-color: #f9fafb;
        }

        .cta-card {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border-radius: 24px;
            padding: 64px 48px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(30,58,138,0.2);
        }

        .cta-card h2 {
            font-size: 36px;
            font-weight: 700;
            color: white;
            margin-bottom: 16px;
        }

        .cta-card p {
            font-size: 18px;
            color: rgba(255,255,255,0.9);
            margin-bottom: 32px;
        }

        .cta-btn-white {
            background-color: white;
            color: #1e3a8a;
            padding: 14px 36px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* ========== 6. FOOTER ========== */
        .footer {
            background-color: #111827;
            color: #9ca3af;
            padding: 48px 0 24px;
        }

        .footer-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-logo {
            font-size: 20px;
            font-weight: 800;
            color: white;
            text-decoration: none;
            margin-bottom: 16px;
            display: inline-block;
        }

        .footer-links {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        .footer-links-column {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links-column a {
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-links-column a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 24px;
            border-top: 1px solid #1f2937;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 36px; }
            .container { padding: 0 20px; }
            .nav-container { padding: 16px 20px; }
            .cta-card { padding: 40px 24px; }
            .cta-card h2 { font-size: 28px; }
            .template-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- 1. NAVBAR -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="home.php" class="logo">AI Resume <span>Maker</span></a>
            <div class="nav-links">
                <a href="template_list.php" class="nav-link">Templates</a>
                <a href="login.php" class="nav-link btn-outline">Login</a>
                <a href="register.php" class="nav-link btn-primary-nav">Register</a>
            </div>
        </div>
    </nav>

    <!-- 2. HERO SECTION -->
    <section class="hero">
        <div class="container">
            <h1>
                Create Professional<br>
                <span class="highlight">Resumes with AI</span>
            </h1>
            <p>Build, edit, and download stunning resumes in minutes. Let our AI help you land your dream job.</p>
            <div class="hero-buttons">
                <a href="javascript:void(0)" onclick="handleStartBuilding()" class="btn-primary">Get Started</a>
                <a href="template_list.php" class="btn-secondary">Browse Templates</a>
            </div>
        </div>
    </section>

    <!-- 3. TEMPLATE PREVIEW SECTION -->
    <section class="templates-section">
        <div class="container">
            <div class="section-header">
                <h2>Professional Templates</h2>
                <p>Choose from 200+ ATS-friendly designs</p>
            </div>
            <div class="template-grid">
                <!-- Template Card 1 -->
                <div class="template-card">
                    <div class="template-image">Modern Professional</div>
                    <div class="template-info">
                        <div class="template-name">Modern Pro</div>
                        <div class="template-price">FREE</div>
                        <a href="template_preview.php" class="preview-btn">Preview Template →</a>
                    </div>
                </div>
                <!-- Template Card 2 -->
                <div class="template-card">
                    <div class="template-image">Creative Designer</div>
                    <div class="template-info">
                        <div class="template-name">Creative Designer</div>
                        <div class="template-price">$8.00</div>
                        <a href="template_preview.php" class="preview-btn">Preview Template →</a>
                    </div>
                </div>
                <!-- Template Card 3 -->
                <div class="template-card">
                    <div class="template-image">Executive Suite</div>
                    <div class="template-info">
                        <div class="template-name">Executive Suite</div>
                        <div class="template-price">$12.00</div>
                        <a href="template_preview.php" class="preview-btn">Preview Template →</a>
                    </div>
                </div>
                <!-- Template Card 4 -->
                <div class="template-card">
                    <div class="template-image">Minimalist</div>
                    <div class="template-info">
                        <div class="template-name">Minimalist</div>
                        <div class="template-price">FREE</div>
                        <a href="template_preview.php" class="preview-btn">Preview Template →</a>
                    </div>
                </div>
                <!-- Template Card 5 -->
                <div class="template-card">
                    <div class="template-image">Tech Lead</div>
                    <div class="template-info">
                        <div class="template-name">Tech Lead</div>
                        <div class="template-price">$10.00</div>
                        <a href="template_preview.php" class="preview-btn">Preview Template →</a>
                    </div>
                </div>
                <!-- Template Card 6 -->
                <div class="template-card">
                    <div class="template-image">Academic CV</div>
                    <div class="template-info">
                        <div class="template-name">Academic CV</div>
                        <div class="template-price">FREE</div>
                        <a href="template_preview.php" class="preview-btn">Preview Template →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. FEATURES SECTION -->
    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose AI Resume Maker?</h2>
                <p>Everything you need to create a standout resume</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">✍️</div>
                    <h3>AI Resume Generator</h3>
                    <p>Our AI writes professional content tailored to your industry and experience level.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h3>Professional Templates</h3>
                    <p>200+ ATS-friendly templates designed by hiring experts.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Earn by Uploading</h3>
                    <p>Upload your own templates and earn money every time someone buys them.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. CALL-TO-ACTION SECTION -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-card">
                <h2>Start building your resume now</h2>
                <p>Join thousands of professionals who landed their dream jobs with our AI-powered resumes</p>
                <a href="javascript:void(0)" onclick="handleStartBuilding()" class="cta-btn-white">Create Resume →</a>
            </div>
        </div>
    </section>

    <!-- 6. FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div>
                <a href="home.php" class="footer-logo">AI Resume Maker</a>
                <p style="margin-top: 12px; max-width: 250px;">Create professional resumes with the power of AI.</p>
            </div>
            <div class="footer-links">
                <div class="footer-links-column">
                    <a href="home.php">Home</a>
                    <a href="template_list.php">Templates</a>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 AI Resume Maker. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Check login status from localStorage
        const userLoggedIn = localStorage.getItem('userLoggedIn') === 'true' || localStorage.getItem('isAdminLoggedIn') === 'true';
        const isAdmin = localStorage.getItem('isAdminLoggedIn') === 'true';

        // Update navbar based on login status
        function updateNavbar() {
            const navLinks = document.querySelector('.nav-links');
            if (userLoggedIn) {
                navLinks.innerHTML = `
                    <a href="template_list.php" class="nav-link">Templates</a>
                    <a href="${isAdmin ? 'admin_dashboard.php' : 'user_profile.php'}" class="nav-link">${isAdmin ? 'Admin Panel' : 'Dashboard'}</a>
                    <a href="javascript:void(0)" onclick="handleLogout()" class="nav-link btn-outline">Logout</a>
                `;
            }
        }

        // Handle Start Building logic
        function handleStartBuilding() {
            if (userLoggedIn) {
                window.location.href = 'select_resume_cv.php';
            } else {
                window.location.href = 'login.php';
            }
        }

        // Handle Logout
        function handleLogout() {
            if (confirm('Are you sure you want to logout?')) {
                localStorage.removeItem('userLoggedIn');
                localStorage.removeItem('isAdminLoggedIn');
                localStorage.removeItem('user');
                localStorage.removeItem('adminSession');
                window.location.href = 'home.php';
            }
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            updateNavbar();
        });
    </script>
</body>
</html>