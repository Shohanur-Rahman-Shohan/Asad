<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Template - AI Resume Maker</title>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 32px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .page-header h1 {
            font-size: 42px;
            color: white;
            margin-bottom: 12px;
            font-weight: 800;
        }

        .page-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 18px;
        }

        /* ===== CARDS SECTION ===== */
        .cards-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            margin-bottom: 48px;
        }

        .template-card {
            background: white;
            border-radius: 24px;
            padding: 48px 32px;
            width: 360px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            border: 3px solid transparent;
        }

        .template-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.15);
        }

        .template-card.selected {
            border-color: #1e3a8a;
            background: linear-gradient(135deg, #ffffff 0%, #f0f4ff 100%);
        }

        .template-card.selected::before {
            content: "✓";
            position: absolute;
            top: 20px;
            right: 20px;
            background: #1e3a8a;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }

        /* Resume Card specific */
        .resume-card {
            border-bottom: 5px solid #667eea;
        }

        /* CV Card specific */
        .cv-card {
            border-bottom: 5px solid #764ba2;
        }

        /* Card Icon */
        .card-icon {
            font-size: 72px;
            margin-bottom: 24px;
        }

        /* Card Title */
        .card-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #1e3a8a 0%, #667eea 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Card Description */
        .card-description {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 28px;
            font-size: 14px;
        }

        /* Card Button */
        .card-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }

        .resume-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .resume-btn:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .cv-btn {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }

        .cv-btn:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
        }

        /* ===== EARNING INFO ===== */
        .earnings-info {
            background: white;
            border-radius: 20px;
            padding: 32px;
            margin-top: 40px;
            text-align: center;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .earnings-info h3 {
            font-size: 24px;
            color: #1e3a8a;
            margin-bottom: 16px;
        }

        .earnings-stats {
            display: flex;
            justify-content: center;
            gap: 48px;
            margin: 24px 0;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: #10b981;
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
            margin-top: 4px;
        }

        .divider {
            width: 1px;
            background: #e5e7eb;
        }

        .info-text {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        /* ===== ACTION BUTTONS ===== */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 48px;
        }

        .btn-continue {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 14px 48px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-continue:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }

        .btn-continue:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-cancel {
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 14px 32px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-cancel:hover {
            background: white;
            color: #667eea;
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
                padding: 32px 20px;
            }
            
            .page-header h1 {
                font-size: 32px;
            }
            
            .template-card {
                width: 100%;
                max-width: 320px;
                padding: 32px 24px;
            }
            
            .earnings-stats {
                gap: 24px;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-continue, .btn-cancel {
                width: 100%;
                max-width: 280px;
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
            <h1>⬆️ Upload Your Template</h1>
            <p>Share your design and earn money</p>
        </div>

        <!-- Selection Cards -->
        <div class="cards-container">
            
            <!-- Resume Template Card -->
            <div class="template-card resume-card" id="resumeCard">
                <div class="card-icon">📄</div>
                <div class="card-title">Resume Template</div>
                <div class="card-description">
                    Professional resume design<br>
                    Perfect for job seekers<br>
                    1-2 page layout
                </div>
                <button class="card-btn resume-btn" id="selectResumeBtn">Select Resume Template →</button>
            </div>

            <!-- CV Template Card -->
            <div class="template-card cv-card" id="cvCard">
                <div class="card-icon">📑</div>
                <div class="card-title">CV Template</div>
                <div class="card-description">
                    Detailed CV layout<br>
                    Perfect for academia<br>
                    Multi-page format
                </div>
                <button class="card-btn cv-btn" id="selectCvBtn">Select CV Template →</button>
            </div>
        </div>

        <!-- Earnings Info Section -->
        <div class="earnings-info">
            <h3>💰 How You Earn</h3>
            <div class="earnings-stats">
                <div class="stat-item">
                    <div class="stat-value">70%</div>
                    <div class="stat-label">Your Commission</div>
                </div>
                <div class="divider"></div>
                <div class="stat-item">
                    <div class="stat-value">$0.50 - $10</div>
                    <div class="stat-label">Per Sale</div>
                </div>
                <div class="divider"></div>
                <div class="stat-item">
                    <div class="stat-value">Unlimited</div>
                    <div class="stat-label">No Cap on Earnings</div>
                </div>
            </div>
            <p class="info-text">
                ✨ Set your own price ($0.99 - $19.99) • Admin approval required • Get paid monthly via PayPal
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button class="btn-cancel" onclick="goBack()">← Cancel / Back</button>
            <button class="btn-continue" id="continueBtn" disabled>Continue to Upload →</button>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>

    <script>
        let selectedType = null;

        // Check if user is logged in
        function checkAuth() {
            if (!localStorage.getItem('userLoggedIn') && !localStorage.getItem('user')) {
                showToast('Please login to upload templates', 'error');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1000);
                return false;
            }
            return true;
        }

        // Select template type
        function selectTemplate(type) {
            selectedType = type;
            
            // Update UI for Resume Card
            const resumeCard = document.getElementById('resumeCard');
            const cvCard = document.getElementById('cvCard');
            
            if (type === 'resume') {
                resumeCard.classList.add('selected');
                cvCard.classList.remove('selected');
            } else {
                cvCard.classList.add('selected');
                resumeCard.classList.remove('selected');
            }
            
            // Enable continue button
            const continueBtn = document.getElementById('continueBtn');
            continueBtn.disabled = false;
            
            // Store selection
            localStorage.setItem('uploadTemplateType', type);
            
            showToast(`${type === 'resume' ? 'Resume' : 'CV'} template selected`, 'success');
        }

        // Continue to upload details
        function continueToUpload() {
            if (!selectedType) {
                showToast('Please select a template type first', 'error');
                return;
            }
            
            // Store selection one more time
            localStorage.setItem('uploadTemplateType', selectedType);
            localStorage.setItem('uploadStep', 'details');
            
            showToast('Moving to upload details...', 'info');
            setTimeout(() => {
                window.location.href = 'upload_template_details.php';
            }, 300);
        }

        // Go back to dashboard
        function goBack() {
            if (selectedType) {
                if (confirm('Are you sure you want to cancel template upload?')) {
                    localStorage.removeItem('uploadTemplateType');
                    window.location.href = 'user_profile.php';
                }
            } else {
                window.location.href = 'user_profile.php';
            }
        }

        // Logout function
        function logout() {
            localStorage.removeItem('userLoggedIn');
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        // Show toast notification
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.style.backgroundColor = type === 'error' ? '#ef4444' : type === 'success' ? '#10b981' : '#1e3a8a';
            toast.style.display = 'block';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        // Event listeners
        document.getElementById('selectResumeBtn').addEventListener('click', (e) => {
            e.stopPropagation();
            selectTemplate('resume');
        });

        document.getElementById('selectCvBtn').addEventListener('click', (e) => {
            e.stopPropagation();
            selectTemplate('cv');
        });

        // Make entire cards clickable
        document.getElementById('resumeCard').addEventListener('click', (e) => {
            if (e.target.tagName !== 'BUTTON') {
                selectTemplate('resume');
            }
        });

        document.getElementById('cvCard').addEventListener('click', (e) => {
            if (e.target.tagName !== 'BUTTON') {
                selectTemplate('cv');
            }
        });

        document.getElementById('continueBtn').addEventListener('click', continueToUpload);

        // Check auth on page load
        if (!checkAuth()) {
            // Will redirect in checkAuth
        }

        // Check for existing upload in progress
        window.addEventListener('DOMContentLoaded', () => {
            const savedType = localStorage.getItem('uploadTemplateType');
            if (savedType && (savedType === 'resume' || savedType === 'cv')) {
                selectTemplate(savedType);
            }
        });
    </script>
</body>
</html>