<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - AI Resume Maker</title>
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

        /* ===== MAIN CONTAINER ===== */
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        /* ===== SUCCESS CARD ===== */
        .success-card {
            background: white;
            border-radius: 32px;
            padding: 48px 40px;
            text-align: center;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            animation: fadeInUp 0.6s ease;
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

        /* Success Icon */
        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            animation: scaleIn 0.5s ease 0.2s both;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }

        .success-icon svg {
            width: 50px;
            height: 50px;
            stroke: white;
            stroke-width: 2;
        }

        /* Titles */
        .success-title {
            font-size: 32px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 12px;
        }

        .success-subtitle {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 32px;
        }

        /* ===== ORDER INFO ===== */
        .order-info {
            background: #f9fafb;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 32px;
            text-align: left;
        }

        .order-header {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e5e7eb;
        }

        .order-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .order-row:last-child {
            border-bottom: none;
        }

        .order-label {
            font-weight: 500;
            color: #6b7280;
            font-size: 14px;
        }

        .order-value {
            font-weight: 600;
            color: #111827;
            font-size: 14px;
        }

        .order-value.amount {
            color: #10b981;
            font-size: 18px;
        }

        /* ===== CONFIRMATION NOTE ===== */
        .confirmation-note {
            background: #ecfdf5;
            border-left: 4px solid #10b981;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 32px;
            text-align: left;
        }

        .confirmation-note p {
            color: #065f46;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ===== ACTION BUTTONS ===== */
        .action-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 14px 32px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid #1e3a8a;
            color: #1e3a8a;
            padding: 14px 32px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-secondary:hover {
            background: #1e3a8a;
            color: white;
        }

        /* ===== CONFETTI EFFECT ===== */
        .confetti {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1000;
        }

        .confetti-piece {
            position: absolute;
            width: 10px;
            height: 10px;
            animation: fall 3s linear forwards;
        }

        @keyframes fall {
            to {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 640px) {
            .success-card {
                padding: 32px 24px;
            }
            
            .success-title {
                font-size: 28px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-primary, .btn-secondary {
                width: 100%;
                justify-content: center;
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
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="container">
        <div class="success-card" id="successCard">
            <!-- Dynamic content loaded here -->
        </div>
    </div>

    <!-- Confetti Canvas -->
    <div class="confetti" id="confetti"></div>

    <script>
        let purchaseData = null;

        // Load purchase data
        function loadPurchaseData() {
            const saved = localStorage.getItem('lastPurchase');
            if (saved) {
                purchaseData = JSON.parse(saved);
            } else {
                // Demo data for testing
                purchaseData = {
                    templateName: 'Executive Suite',
                    templateId: 3,
                    amount: 9.99,
                    date: new Date().toISOString(),
                    paymentMethod: 'Credit Card',
                    transactionId: 'TXN_' + Math.random().toString(36).substr(2, 9).toUpperCase()
                };
            }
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

        // Format currency
        function formatCurrency(amount) {
            return `$${amount.toFixed(2)}`;
        }

        // Mark template as purchased
        function markTemplateAsPurchased() {
            const purchasedTemplates = JSON.parse(localStorage.getItem('purchasedTemplates') || '[]');
            if (purchaseData && !purchasedTemplates.includes(purchaseData.templateId)) {
                purchasedTemplates.push(purchaseData.templateId);
                localStorage.setItem('purchasedTemplates', JSON.stringify(purchasedTemplates));
            }
        }

        // Generate confetti effect
        function createConfetti() {
            const confettiContainer = document.getElementById('confetti');
            const colors = ['#10b981', '#059669', '#34d399', '#6ee7b7', '#a7f3d0', '#1e3a8a', '#667eea'];
            
            for (let i = 0; i < 150; i++) {
                const piece = document.createElement('div');
                piece.classList.add('confetti-piece');
                piece.style.left = Math.random() * 100 + '%';
                piece.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                piece.style.width = Math.random() * 8 + 4 + 'px';
                piece.style.height = Math.random() * 8 + 4 + 'px';
                piece.style.animationDelay = Math.random() * 2 + 's';
                piece.style.animationDuration = Math.random() * 2 + 2 + 's';
                confettiContainer.appendChild(piece);
                
                // Remove after animation
                setTimeout(() => {
                    piece.remove();
                }, 4000);
            }
        }

        // Render success card
        function renderSuccessCard() {
            const card = document.getElementById('successCard');
            
            card.innerHTML = `
                <div class="success-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                
                <h1 class="success-title">Payment Successful! 🎉</h1>
                <p class="success-subtitle">Your template is now ready to use</p>
                
                <div class="order-info">
                    <div class="order-header">📋 Order Summary</div>
                    <div class="order-row">
                        <span class="order-label">📄 Template Name</span>
                        <span class="order-value">${escapeHtml(purchaseData.templateName)}</span>
                    </div>
                    <div class="order-row">
                        <span class="order-label">💰 Amount Paid</span>
                        <span class="order-value amount">${formatCurrency(purchaseData.amount)}</span>
                    </div>
                    <div class="order-row">
                        <span class="order-label">📅 Date</span>
                        <span class="order-value">${formatDate(purchaseData.date)}</span>
                    </div>
                    <div class="order-row">
                        <span class="order-label">🆔 Transaction ID</span>
                        <span class="order-value">${purchaseData.transactionId}</span>
                    </div>
                    <div class="order-row">
                        <span class="order-label">💳 Payment Method</span>
                        <span class="order-value">${purchaseData.paymentMethod || 'Credit Card'}</span>
                    </div>
                </div>
                
                <div class="confirmation-note">
                    <p>
                        🔒 <strong>Thank you for your purchase!</strong> You can now use this template anytime.
                    </p>
                </div>
                
                <div class="action-buttons">
                    <button class="btn-secondary" onclick="goToDashboard()">
                        📂 Go to Dashboard
                    </button>
                    <button class="btn-primary" onclick="useTemplate()">
                        ✨ Use Template Now →
                    </button>
                </div>
            `;
        }

        // Use template (redirect to generate)
        function useTemplate() {
            // Store selected template for generation
            if (purchaseData) {
                const template = {
                    id: purchaseData.templateId,
                    name: purchaseData.templateName,
                    price: purchaseData.amount,
                    purchased: true
                };
                localStorage.setItem('selectedTemplate', JSON.stringify(template));
            }
            
            // Redirect to generate resume
            window.location.href = 'generate_resume.php';
        }

        // Go to dashboard
        function goToDashboard() {
            window.location.href = 'user_profile.php';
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

        // Check auth
        function checkAuth() {
            if (!localStorage.getItem('userLoggedIn') && !localStorage.getItem('user')) {
                window.location.href = 'login.php';
            }
        }

        // Play success sound (optional - just visual confetti)
        function playSuccessEffect() {
            createConfetti();
        }

        // Initialize
        function init() {
            checkAuth();
            loadPurchaseData();
            markTemplateAsPurchased();
            renderSuccessCard();
            playSuccessEffect();
            
            // Clear purchase data after showing (optional)
            // localStorage.removeItem('lastPurchase');
        }

        init();
    </script>
</body>
</html>