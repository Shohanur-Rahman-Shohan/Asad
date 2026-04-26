<?php
// session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Resume or CV - AI Resume Maker</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .logo:hover {
            opacity: 0.8;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .nav-btn {
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            font-size: 14px;
        }

        .nav-dashboard {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .nav-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .nav-logout {
            background: transparent;
            border: 2px solid #ff4757;
            color: #ff4757;
        }

        .nav-logout:hover {
            background: #ff4757;
            color: white;
        }

        /* ===== MAIN CONTAINER ===== */
        .container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            text-align: center;
            margin-bottom: 50px;
            animation: fadeInDown 0.6s ease;
        }

        .page-header h1 {
            font-size: 42px;
            color: white;
            margin-bottom: 15px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .page-header p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
        }

        /* ===== CARDS SECTION ===== */
        .cards-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
            animation: fadeInUp 0.6s ease;
        }

        .card {
            background: white;
            border-radius: 24px;
            padding: 48px;
            width: 360px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: #3b82f6;
        }

        .card-icon {
            font-size: 48px;
            margin-bottom: 24px;
            background: #f3f4f6;
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .card:hover .card-icon {
            background: #dbeafe;
            transform: scale(1.1);
        }

        .card-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 16px;
            color: #111827;
        }

        .card-description {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 32px;
            font-size: 15px;
        }

        .card-btn {
            padding: 14px 28px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
            background: #3b82f6;
            color: white;
        }

        .card-btn:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }

        .resume-card .card-icon { color: #2563eb; }
        .cv-card .card-icon { color: #7c3aed; }
        .cv-card .card-btn { background: #7c3aed; }
        .cv-card .card-btn:hover { background: #6d28d9; }

        /* ===== BACK BUTTON ===== */
        .back-section {
            margin-top: 50px;
            text-align: center;
        }

        .back-btn {
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: white;
            color: #667eea;
            transform: translateY(-2px);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .navbar {
                padding: 12px 20px;
                flex-direction: column;
                gap: 12px;
            }

            .page-header h1 {
                font-size: 32px;
            }

            .page-header p {
                font-size: 16px;
            }

            .cards-container {
                gap: 25px;
            }

            .card {
                width: 280px;
                padding: 30px 20px;
            }

            .card-title {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .card {
                width: 100%;
                max-width: 320px;
            }
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <div class="navbar">
        <div class="logo" onclick="window.location.href='home.php'">
            ✨ AI Resume Maker
        </div>
        <div class="nav-buttons">
            <a href="user_profile.php" class="nav-btn nav-dashboard">📊 Dashboard</a>
            <button onclick="logout()" class="nav-btn nav-logout">🚪 Logout</button>
        </div>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="container">
        
        <!-- Page Header -->
        <div class="page-header">
            <h1>📄 What do you want to create?</h1>
            <p>Choose the type to get started with AI-powered content generation</p>
        </div>

        <!-- Selection Cards -->
        <div class="cards-container">
            
            <!-- Resume Card -->
            <div class="card resume-card" id="resumeCard">
                <div class="card-icon">📄</div>
                <div class="card-title">Resume</div>
                <div class="card-description">
                    Short, job-focused document<br>
                    Perfect for corporate & industry jobs<br>
                    1-2 pages maximum
                </div>
                <button class="card-btn" id="selectResumeBtn">Select Resume →</button>
            </div>

            <!-- CV Card -->
            <div class="card cv-card" id="cvCard">
                <div class="card-icon">📑</div>
                <div class="card-title">Curriculum Vitae</div>
                <div class="card-description">
                    Detailed academic history<br>
                    Perfect for academia & research<br>
                    Multiple pages allowed
                </div>
                <button class="card-btn" id="selectCvBtn">Select CV →</button>
            </div>
        </div>

        <!-- Back to Dashboard Button -->
        <div class="back-section">
            <button class="back-btn" onclick="window.location.href='user_profile.php'">
                ← Back to Dashboard
            </button>
        </div>
    </div>

    <script>
        // Auth Guard
        function checkAuth() {
            const isLoggedIn = localStorage.getItem('userLoggedIn');
            if (isLoggedIn !== 'true') {
                window.location.href = 'login.php';
            }
        }
        checkAuth();

        // Function to handle resume type selection
        function selectResumeType(type) {
            // Store the selection in localStorage for later use
            localStorage.setItem('resumeType', type);
            localStorage.setItem('resumeTypeSelected', 'true');
            
            // Add timestamp for tracking
            localStorage.setItem('resumeTypeSelectedAt', new Date().toISOString());
            
            // Redirect to personal info page
            window.location.href = 'personal_info.php';
        }

        // Event listeners for Resume selection
        document.getElementById('selectResumeBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            selectResumeType('resume');
        });

        // Event listeners for CV selection
        document.getElementById('selectCvBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            selectResumeType('cv');
        });

        // Make entire cards clickable too
        document.getElementById('resumeCard').addEventListener('click', function(e) {
            // Don't trigger if button was clicked (already handled)
            if (e.target.tagName !== 'BUTTON') {
                selectResumeType('resume');
            }
        });

        document.getElementById('cvCard').addEventListener('click', function(e) {
            if (e.target.tagName !== 'BUTTON') {
                selectResumeType('cv');
            }
        });

        // Logout function
        function logout() {
            localStorage.removeItem('userLoggedIn');
            localStorage.removeItem('userEmail');
            localStorage.removeItem('resumeType');
            localStorage.removeItem('resumeTypeSelected');
            window.location.href = 'home.php';
        }

        // Optional: Add keyboard navigation (1 for Resume, 2 for CV)
        document.addEventListener('keydown', function(e) {
            if (e.key === '1') {
                selectResumeType('resume');
            } else if (e.key === '2') {
                selectResumeType('cv');
            }
        });

        // Display welcome message with stored data
        console.log('Page loaded. Previously selected type:', localStorage.getItem('resumeType'));
    </script>
</body>
</html>