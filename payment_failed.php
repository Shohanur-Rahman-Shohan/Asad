<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - AI Resume Maker</title>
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

        /* ========== NAVBAR ========== */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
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

        /* ========== MAIN CONTAINER ========== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 80px);
        }

        /* ========== ERROR CARD ========== */
        .error-card {
            max-width: 550px;
            width: 100%;
            background: white;
            border-radius: 32px;
            padding: 48px 40px;
            text-align: center;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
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

        /* Error Icon */
        .error-icon {
            width: 100px;
            height: 100px;
            background: #fee2e2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .error-icon span {
            font-size: 52px;
        }

        /* Headings */
        .error-card h1 {
            font-size: 32px;
            font-weight: 800;
            color: #dc2626;
            margin-bottom: 12px;
        }

        .error-subtitle {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 32px;
        }

        /* Possible Reasons Section */
        .reasons-section {
            background: #fef2f2;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 32px;
            text-align: left;
        }

        .reasons-title {
            font-size: 14px;
            font-weight: 600;
            color: #991b1b;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .reasons-list {
            list-style: none;
            padding: 0;
        }

        .reasons-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            font-size: 14px;
            color: #7f1d1d;
            border-bottom: 1px solid #fecaca;
        }

        .reasons-list li:last-child {
            border-bottom: none;
        }

        .reason-icon {
            font-size: 18px;
        }

        /* Help Note */
        .help-note {
            background: #f3f4f6;
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: left;
        }

        .help-note span {
            font-size: 24px;
        }

        .help-note p {
            font-size: 14px;
            color: #4b5563;
            line-height: 1.5;
        }

        .help-note strong {
            color: #1e3a8a;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 24px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
            padding: 14px 24px;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(220,38,38,0.3);
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #4b5563;
            padding: 12px 24px;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        .btn-outline {
            background: white;
            color: #1e3a8a;
            padding: 12px 24px;
            border: 2px solid #1e3a8a;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-outline:hover {
            background: #1e3a8a;
            color: white;
        }

        /* Divider */
        .divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
        }

        .divider span {
            background: white;
            padding: 0 12px;
            color: #9ca3af;
            font-size: 13px;
        }

        /* Support Link */
        .support-link {
            margin-top: 24px;
            font-size: 13px;
            color: #9ca3af;
        }

        .support-link a {
            color: #1e3a8a;
            text-decoration: none;
            font-weight: 500;
        }

        .support-link a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 640px) {
            .container {
                padding: 40px 20px;
            }
            
            .error-card {
                padding: 32px 24px;
            }
            
            .error-card h1 {
                font-size: 28px;
            }
            
            .action-buttons {
                gap: 10px;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="home.php" class="logo">AI Resume <span>Maker</span></a>
            <div class="nav-links">
                <a href="user_profile.php" class="nav-link">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="error-card">
            <!-- Error Icon -->
            <div class="error-icon">
                <span>❌</span>
            </div>

            <!-- Headings -->
            <h1>Payment Failed</h1>
            <p class="error-subtitle">We couldn't process your payment at this time.</p>

            <!-- Possible Reasons -->
            <div class="reasons-section">
                <div class="reasons-title">
                    <span>🔍</span>
                    <span>Possible reasons:</span>
                </div>
                <ul class="reasons-list">
                    <li>
                        <span class="reason-icon">💳</span>
                        <span>Incorrect card number, expiry date, or CVV</span>
                    </li>
                    <li>
                        <span class="reason-icon">🏦</span>
                        <span>Insufficient funds or card limit exceeded</span>
                    </li>
                    <li>
                        <span class="reason-icon">🌐</span>
                        <span>Network timeout or connection issue</span>
                    </li>
                    <li>
                        <span class="reason-icon">🔒</span>
                        <span>Bank declined the transaction for security reasons</span>
                    </li>
                </ul>
            </div>

            <!-- Help Note -->
            <div class="help-note">
                <span>💡</span>
                <p><strong>Please check your payment details</strong> and try again. Your card has not been charged.</p>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <button class="btn-primary" onclick="tryAgain()">
                    🔄 Try Again
                </button>
                <button class="btn-secondary" onclick="backToTemplate()">
                    ← Back to Template
                </button>
                <button class="btn-outline" onclick="goToDashboard()">
                    🏠 Go to Dashboard
                </button>
            </div>

            <!-- Divider -->
            <div class="divider">
                <span>Need help?</span>
            </div>

            <!-- Support Link -->
            <div class="support-link">
                <a href="mailto:support@airesumemaker.com">📧 Contact Support</a>
                <span style="margin: 0 8px">|</span>
                <a href="faq.php">❓ FAQ</a>
            </div>
        </div>
    </div>

    <script>
        // Get template info from localStorage
        let failedTemplate = null;
        let templatePrice = 0;

        function loadFailedPaymentInfo() {
            const lastPayment = localStorage.getItem('last_payment');
            if (lastPayment) {
                try {
                    const payment = JSON.parse(lastPayment);
                    failedTemplate = payment.template;
                    templatePrice = payment.amount;
                    
                    // Store the template info for retry
                    if (failedTemplate) {
                        localStorage.setItem('selected_template', JSON.stringify(failedTemplate));
                    }
                } catch(e) {
                    console.log('No payment info found');
                }
            }
        }

        // Try again - redirect to checkout
        function tryAgain() {
            // Ensure template is stored for checkout
            if (failedTemplate) {
                localStorage.setItem('selected_template', JSON.stringify(failedTemplate));
            }
            
            // Animate button feedback
            const btn = event.target;
            btn.style.opacity = '0.7';
            btn.innerHTML = '⟳ Redirecting...';
            
            setTimeout(() => {
                window.location.href = 'checkout.php';
            }, 500);
        }

        // Back to template preview
        function backToTemplate() {
            const btn = event.target;
            btn.style.opacity = '0.7';
            
            setTimeout(() => {
                // If we have template info, go to its preview
                if (failedTemplate && failedTemplate.id) {
                    window.location.href = `template_preview.php?id=${failedTemplate.id}`;
                } else {
                    window.location.href = 'template_list.php';
                }
            }, 300);
        }

        // Go to dashboard
        function goToDashboard() {
            const btn = event.target;
            btn.style.opacity = '0.7';
            
            setTimeout(() => {
                window.location.href = 'user_profile.php';
            }, 300);
        }

        // Optional: Log the failed payment attempt for analytics
        function logFailedAttempt() {
            const failedAttempt = {
                timestamp: new Date().toISOString(),
                template: failedTemplate,
                amount: templatePrice,
                user: localStorage.getItem('user') ? JSON.parse(localStorage.getItem('user')).email : 'unknown'
            };
            
            // Store in local analytics (could be sent to backend)
            let failedPayments = JSON.parse(localStorage.getItem('failed_payments') || '[]');
            failedPayments.push(failedAttempt);
            localStorage.setItem('failed_payments', JSON.stringify(failedPayments));
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadFailedPaymentInfo();
            logFailedAttempt();
        });
    </script>
</body>
</html>