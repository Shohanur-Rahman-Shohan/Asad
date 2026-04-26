<?php
// session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AI Resume Maker</title>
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
            color: #111827;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background Elements */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Floating Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-100px) rotate(180deg); }
        }

        /* ========== LIGHT BLUE NAVBAR ========== */
        .navbar {
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(255,255,255,0.3);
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
            font-size: 26px;
            font-weight: 800;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-decoration: none;
            letter-spacing: -0.5px;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .nav-links {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .nav-link {
            text-decoration: none;
            color: #0369a1;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #0284c7, #0369a1);
            transition: width 0.3s ease;
        }

        .nav-link:hover::before {
            width: 80%;
        }

        .nav-link:hover {
            color: #0284c7;
            transform: translateY(-2px);
        }

        .logout-btn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 8px 24px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            box-shadow: 0 4px 15px rgba(239,68,68,0.3);
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239,68,68,0.4);
        }

        /* ========== MAIN CONTAINER ========== */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 32px;
            position: relative;
            z-index: 1;
        }

        /* ========== WELCOME SECTION (HERO) ========== */
        .welcome-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 32px;
            padding: 48px;
            margin-bottom: 48px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 60%;
            height: 200%;
            background: linear-gradient(135deg, rgba(2,132,199,0.05), rgba(3,105,161,0.05));
            transform: rotate(25deg);
            pointer-events: none;
        }

        .welcome-badge {
            display: inline-block;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            padding: 6px 16px;
            border-radius: 30px;
            color: white;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .welcome-section h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 12px;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .welcome-section p {
            font-size: 18px;
            color: #6b7280;
            max-width: 600px;
        }

        .stats-row {
            display: flex;
            gap: 32px;
            margin-top: 32px;
            flex-wrap: wrap;
        }

        .stat-bubble {
            background: white;
            padding: 16px 24px;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            min-width: 140px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(2,132,199,0.1);
        }

        .stat-bubble:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border-color: #0284c7;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
            margin-top: 4px;
        }

        /* ========== QUICK ACTIONS ========== */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .section-subtitle {
            color: rgba(255,255,255,0.8);
            font-size: 14px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 48px;
        }

        @keyframes pulse-glow {
            0% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); }
            70% { box-shadow: 0 0 0 20px rgba(255, 255, 255, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }

        .card-glow {
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
        }

        .action-card {
            background: white;
            border-radius: 20px;
            padding: 32px;
            color: #1f2937;
            text-decoration: none;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
            min-height: 240px;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border-color: #3b82f6;
        }

        .action-icon {
            font-size: 32px;
            background: #f3f4f6;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .action-card:hover .action-icon {
            background: #dbeafe;
            transform: scale(1.1);
        }

        .action-card h3 {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .action-card p {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .action-arrow {
            color: #3b82f6;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .action-card:hover .action-arrow {
            gap: 10px;
            color: #2563eb;
        }

        /* Accent colors for icons */
        .card-blue .action-icon { color: #2563eb; }
        .card-purple .action-icon { color: #7c3aed; }
        .card-emerald .action-icon { color: #059669; }
        .card-rose .action-icon { color: #e11d48; }
        .card-amber .action-icon { color: #d97706; }
        .card-cyan .action-icon { color: #0891b2; }

        /* ========== RECENT ACTIVITY ========== */
        .recent-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-top: 16px;
        }

        .recent-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 28px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .recent-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }

        .recent-card h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .recent-card h3 a {
            font-size: 13px;
            color: #e91e63;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .recent-card h3 a:hover {
            color: #0284c7;
        }

        .recent-item {
            padding: 14px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .recent-item:hover {
            transform: translateX(5px);
            background: rgba(2,132,199,0.03);
            padding-left: 8px;
            border-radius: 8px;
        }

        .recent-item-name {
            font-weight: 500;
            font-size: 14px;
            color: #374151;
        }

        .recent-item-date {
            font-size: 12px;
            color: #9ca3af;
            font-weight: 500;
        }

        /* ========== PROGRESS SECTION ========== */
        .progress-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 28px;
            margin-top: 32px;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .progress-title {
            font-size: 16px;
            font-weight: 700;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .progress-percent {
            font-size: 14px;
            font-weight: 600;
            color: #e91e63;
        }

        .progress-bar-container {
            background: rgba(0,0,0,0.05);
            border-radius: 20px;
            height: 10px;
            overflow: hidden;
        }

        .progress-bar-fill {
            width: 65%;
            height: 100%;
            background: linear-gradient(90deg, #0284c7, #0369a1);
            border-radius: 20px;
            animation: fillBar 1.5s ease-out;
        }

        @keyframes fillBar {
            from { width: 0; }
            to { width: 65%; }
        }

        /* ========== FOOTER ========== */
        .footer {
            background: rgba(17, 24, 39, 0.95);
            backdrop-filter: blur(10px);
            color: #9ca3af;
            padding: 40px 0 32px;
            margin-top: 60px;
            position: relative;
            z-index: 1;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-links {
            display: flex;
            gap: 32px;
        }

        .footer-links a {
            color: #9ca3af;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: #e91e63;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .welcome-section {
                padding: 32px;
            }
            
            .welcome-section h1 {
                font-size: 32px;
            }
            
            .recent-grid {
                grid-template-columns: 1fr;
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-row {
                gap: 16px;
            }
            
            .stat-bubble {
                min-width: 120px;
                padding: 12px 16px;
            }
            
            .stat-number {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <!-- Floating Particles -->
    <div class="particles" id="particles"></div>

    <!-- LIGHT BLUE NAVBAR -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="home.php" class="logo">✨ AI Resume <span style="background: linear-gradient(135deg, #0284c7, #0369a1); -webkit-background-clip: text; background-clip: text; color: transparent;">Maker</span></a>
            <div class="nav-links">
                <a href="user_profile.php" class="nav-link" style="color: #0284c7; font-weight: 600;">Dashboard</a>
                <button onclick="handleLogout()" class="logout-btn">🚪 Logout</button>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container">
        <!-- WELCOME SECTION -->
        <div class="welcome-section">
            <div class="welcome-badge">✨ PREMIUM MEMBER</div>
            <h1>Welcome back, <span id="userName">Sarah</span>! 👋</h1>
            <p>Your career journey continues here. Create stunning resumes, earn from your designs, and land your dream job.</p>
            
            <div class="stats-row">
                <div class="stat-bubble">
                    <div class="stat-number" id="statResumes">0</div>
                    <div class="stat-label">Resumes Created</div>
                </div>
                <div class="stat-bubble">
                    <div class="stat-number" id="statTemplates">0</div>
                    <div class="stat-label">Templates</div>
                </div>
                <div class="stat-bubble">
                    <div class="stat-number" id="statEarnings">$0</div>
                    <div class="stat-label">Total Earnings</div>
                </div>
                <div class="stat-bubble">
                    <div class="stat-number" id="statDownloads">0</div>
                    <div class="stat-label">Downloads</div>
                </div>
            </div>
        </div>

        <!-- QUICK ACTIONS -->
        <div class="section-header">
            <div>
                <div class="section-title">⚡ Quick Actions</div>
                <div class="section-subtitle">Everything you need, one click away</div>
            </div>
        </div>
        
        <div class="actions-grid">
            <a href="select_resume_cv.php" class="action-card card-blue">
                <div class="action-icon">✨</div>
                <div class="card-content">
                    <h3>Create New Resume</h3>
                    <p>AI-powered resume builder that writes professional content for you</p>
                    <div class="action-arrow">Start Creating →</div>
                </div>
            </a>

            <a href="my_resumes.php" class="action-card card-purple">
                <div class="action-icon">📄</div>
                <div class="card-content">
                    <h3>My Resumes</h3>
                    <p>Access, edit, and download all your saved resumes</p>
                    <div class="action-arrow">View All →</div>
                </div>
            </a>

            <a href="template_list.php" class="action-card card-emerald">
                <div class="action-icon">🎨</div>
                <div class="card-content">
                    <h3>Browse Templates</h3>
                    <p>200+ professional designs curated by experts</p>
                    <div class="action-arrow">Explore →</div>
                </div>
            </a>

            <a href="upload_template.php" class="action-card card-rose">
                <div class="action-icon">💰</div>
                <div class="card-content">
                    <h3>Sell Templates</h3>
                    <p>Upload your designs and earn 80% commission on every sale</p>
                    <div class="action-arrow">Start Earning →</div>
                </div>
            </a>

            <a href="my_templates.php" class="action-card card-amber">
                <div class="action-icon">📁</div>
                <div class="card-content">
                    <h3>My Templates</h3>
                    <p>Track sales, earnings, and manage your uploaded templates</p>
                    <div class="action-arrow">Manage →</div>
                </div>
            </a>

            <a href="earnings.php" class="action-card card-cyan">
                <div class="action-icon">📊</div>
                <div class="card-content">
                    <h3>Analytics</h3>
                    <p>Deep insights into your resume and template performance</p>
                    <div class="action-arrow">View Stats →</div>
                </div>
            </a>
        </div>

        <!-- RECENT ACTIVITY -->
        <div class="section-header">
            <div>
                <div class="section-title">📋 Recent Activity</div>
                <div class="section-subtitle">Your latest updates at a glance</div>
            </div>
        </div>
        
        <div class="recent-grid">
            <div class="recent-card">
                <h3>
                    📝 Recent Resumes
                    <a href="my_resumes.php">View all →</a>
                </h3>
                <div id="recentResumesList">
                    <div class="recent-item">
                        <span class="recent-item-name">✨ Frontend Developer Resume</span>
                        <span class="recent-item-date">2 days ago</span>
                    </div>
                    <div class="recent-item">
                        <span class="recent-item-name">🚀 Product Manager CV</span>
                        <span class="recent-item-date">5 days ago</span>
                    </div>
                    <div class="recent-item">
                        <span class="recent-item-name">📊 Data Analyst Resume</span>
                        <span class="recent-item-date">1 week ago</span>
                    </div>
                </div>
            </div>

            <div class="recent-card">
                <h3>
                    🎨 Template Activity
                    <a href="my_templates.php">View all →</a>
                </h3>
                <div id="recentTemplatesList">
                    <div class="recent-item">
                        <span class="recent-item-name">Modern Blue Template</span>
                        <span class="recent-item-date">3 sales • $45</span>
                    </div>
                    <div class="recent-item">
                        <span class="recent-item-name">Minimalist Design</span>
                        <span class="recent-item-date">1 sale • $8</span>
                    </div>
                    <div class="recent-item">
                        <span class="recent-item-name">Executive Suite</span>
                        <span class="recent-item-date">Under Review</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- PROFILE COMPLETION SECTION -->
        <div class="progress-section">
            <div class="progress-header">
                <div class="progress-title">🎯 Profile Completion</div>
                <div class="progress-percent" id="completionPercent">65%</div>
            </div>
            <div class="progress-bar-container">
                <div class="progress-bar-fill" id="progressFill"></div>
            </div>
            <div style="margin-top: 16px; font-size: 13px; color: #6b7280;">
                💡 Complete your profile to unlock personalized resume suggestions
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-copyright">
                © 2026 AI Resume Maker. Crafted with ❤️ for your career
            </div>
            <div class="footer-links">
                <a href="home.php">Home</a>
                <a href="template_list.php">Templates</a>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            </div>
        </div>
    </footer>

    <script>
        // Generate floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                const size = Math.random() * 8 + 2;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                particle.style.animationDelay = `${Math.random() * 20}s`;
                particle.style.animationDuration = `${Math.random() * 15 + 10}s`;
                particlesContainer.appendChild(particle);
            }
        }

        // Get user data
        let currentUser = null;
        let userStats = {
            resumes: 3,
            templates: 2,
            earnings: 53,
            downloads: 12
        };

        try {
            const userData = localStorage.getItem('user');
            if (userData) {
                currentUser = JSON.parse(userData);
            }
            
            // Load saved stats
            const savedStats = localStorage.getItem('user_stats');
            if (savedStats) {
                userStats = JSON.parse(savedStats);
            }
        } catch(e) {
            console.log('Using default stats');
        }
        
        // Display user name
        const userNameSpan = document.getElementById('userName');
        if (currentUser && currentUser.name) {
            userNameSpan.textContent = currentUser.name.split(' ')[0];
        } else {
            userNameSpan.textContent = 'Sarah';
        }
        
        // Update stats
        document.getElementById('statResumes').textContent = userStats.resumes;
        document.getElementById('statTemplates').textContent = userStats.templates;
        document.getElementById('statEarnings').textContent = `$${userStats.earnings}`;
        document.getElementById('statDownloads').textContent = userStats.downloads;
        
        // Update progress bar based on profile completion
        const completion = 65;
        document.getElementById('completionPercent').textContent = `${completion}%`;
        document.getElementById('progressFill').style.width = `${completion}%`;
        
        // Handle logout
        function handleLogout() {
            if (confirm('Are you sure you want to logout?')) {
                localStorage.removeItem('user');
                localStorage.removeItem('userLoggedIn');
                sessionStorage.removeItem('user');
                window.location.href = 'home.php';
            }
        }

        // Auth Guard
        function checkAuth() {
            const isLoggedIn = localStorage.getItem('userLoggedIn');
            if (isLoggedIn !== 'true') {
                window.location.href = 'login.php';
            }
        }
        
        // Animate stats on load
        function animateStats() {
            const stats = document.querySelectorAll('.stat-number');
            stats.forEach(stat => {
                const finalValue = stat.innerText;
                if (finalValue.startsWith('$')) {
                    const num = parseFloat(finalValue.slice(1));
                    animateNumber(stat, 0, num, true);
                } else if (!isNaN(parseInt(finalValue))) {
                    const num = parseInt(finalValue);
                    animateNumber(stat, 0, num, false);
                }
            });
        }
        
        function animateNumber(element, start, end, isCurrency) {
            let current = start;
            const increment = end / 30;
            const timer = setInterval(() => {
                current += increment;
                if (current >= end) {
                    element.innerText = isCurrency ? `$${end}` : Math.floor(end);
                    clearInterval(timer);
                } else {
                    element.innerText = isCurrency ? `$${Math.floor(current)}` : Math.floor(current);
                }
            }, 30);
        }
        
        // Load recent data from localStorage
        function loadRecentData() {
            const savedResumes = JSON.parse(localStorage.getItem('saved_resumes') || '[]');
            const resumeContainer = document.getElementById('recentResumesList');
            
            if (savedResumes.length > 0) {
                const recent = savedResumes.slice(0, 3);
                resumeContainer.innerHTML = recent.map(r => `
                    <div class="recent-item">
                        <span class="recent-item-name">✨ ${escapeHtml(r.name || 'Untitled Resume')}</span>
                        <span class="recent-item-date">${formatDate(r.date)}</span>
                    </div>
                `).join('');
            }
        }
        
        function formatDate(dateStr) {
            if (!dateStr) return 'Recently';
            const date = new Date(dateStr);
            const now = new Date();
            const diffDays = Math.floor((now - date) / (1000 * 60 * 60 * 24));
            
            if (diffDays === 0) return 'Today';
            if (diffDays === 1) return 'Yesterday';
            if (diffDays < 7) return `${diffDays} days ago`;
            return date.toLocaleDateString();
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            checkAuth();
            createParticles();
            animateStats();
            loadRecentData();
        });
    </script>
</body>
</html>