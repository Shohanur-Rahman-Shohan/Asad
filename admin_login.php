<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - AI Resume Maker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1e1e2f 0%, #2d2d44 100%);
            min-height: 100vh;
            position: relative;
        }

        /* ===== MINIMAL NAVBAR ===== */
        .navbar {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            cursor: pointer;
            letter-spacing: -0.5px;
        }

        /* ===== MAIN CONTAINER ===== */
        .container {
            max-width: 450px;
            margin: 0 auto;
            padding: 80px 20px;
            min-height: calc(100vh - 70px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== ADMIN LOGIN CARD ===== */
        .admin-card {
            background: white;
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 0.5s ease;
            border-top: 4px solid #ef4444;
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

        /* Card Header */
        .admin-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .admin-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #1e1e2f 0%, #2d2d44 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .admin-icon svg {
            width: 36px;
            height: 36px;
            stroke: white;
        }

        .admin-header h1 {
            font-size: 28px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
        }

        .admin-header p {
            font-size: 14px;
            color: #6b7280;
        }

        .admin-badge {
            display: inline-block;
            background: #fee2e2;
            color: #dc2626;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 30px;
            margin-top: 10px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
        }

        input {
            width: 100%;
            padding: 14px 14px 14px 45px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
            background: white;
        }

        input:focus {
            outline: none;
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        input.error {
            border-color: #ef4444;
        }

        .error-message {
            color: #ef4444;
            font-size: 12px;
            margin-top: 6px;
            display: block;
        }

        /* Login Button */
        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, #1e1e2f 0%, #2d2d44 100%);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 20px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Security Note */
        .security-note {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            margin-top: 8px;
        }

        .security-note p {
            font-size: 12px;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* Forgot Password Link */
        .forgot-link {
            text-align: center;
            margin-top: 16px;
        }

        .forgot-link a {
            color: #6b7280;
            text-decoration: none;
            font-size: 13px;
            transition: color 0.2s;
        }

        .forgot-link a:hover {
            color: #ef4444;
        }

        /* Demo Credentials (Admin Only) */
        .demo-credentials {
            background: #f8fafc;
            border-radius: 12px;
            padding: 12px;
            margin-top: 20px;
            text-align: center;
            border: 1px dashed #cbd5e1;
        }

        .demo-credentials p {
            font-size: 11px;
            color: #64748b;
            margin-bottom: 6px;
        }

        .demo-credentials code {
            background: #e2e8f0;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-family: monospace;
        }

        .auto-login-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            cursor: pointer;
            margin-top: 8px;
            transition: all 0.2s;
        }

        .auto-login-btn:hover {
            background: #dc2626;
        }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 13px;
            display: none;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #059669;
            border-left: 4px solid #059669;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .admin-card {
                padding: 32px 24px;
            }
            
            .nav-container {
                padding: 12px 20px;
            }
            
            .admin-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <!-- ===== MINIMAL NAVBAR ===== -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo" onclick="window.location.href='home.php'">
                ✨ AI Resume Maker
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="container">
        <div class="admin-card">
            <div class="admin-header">
                <div class="admin-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </div>
                <h1>Admin Access</h1>
                <p>Secure login for administrators only</p>
                <span class="admin-badge">🔐 Restricted Area</span>
            </div>

            <!-- Alert Message -->
            <div id="alertMessage" class="alert"></div>

            <!-- Login Form -->
            <form id="adminLoginForm">
                <div class="form-group">
                    <label for="adminEmail">Admin Email / ID</label>
                    <div class="input-group">
                        <span class="input-icon">📧</span>
                        <input type="email" id="adminEmail" name="adminEmail" placeholder="admin@resumemaker.com" autocomplete="off">
                    </div>
                    <span class="error-message" id="emailError"></span>
                </div>

                <div class="form-group">
                    <label for="adminPassword">Password</label>
                    <div class="input-group">
                        <span class="input-icon">🔒</span>
                        <input type="password" id="adminPassword" name="adminPassword" placeholder="Enter your password">
                    </div>
                    <span class="error-message" id="passwordError"></span>
                </div>

                <button type="submit" class="login-btn">🔐 Login to Admin Panel</button>

                <div class="forgot-link">
                    <a href="#" id="forgotPassword">Forgot password? Contact super admin</a>
                </div>
            </form>

            <!-- Demo Credentials (For testing) -->
            <div class="demo-credentials">
                <p>🔐 Demo Admin Credentials</p>
                <code>admin@resumemaker.com</code> / <code>admin123</code>
                <div>
                    <button type="button" class="auto-login-btn" onclick="autoLogin()">⚡ Auto Login (Demo)</button>
                </div>
            </div>

            <div class="security-note">
                <p>🛡️ This area is restricted to authorized personnel only</p>
            </div>
        </div>
    </div>

    <script>
        // Demo Admin Credentials
        const ADMIN_CREDENTIALS = {
            email: 'admin@resumemaker.com',
            password: 'admin123'
        };

        // Show alert message
        function showAlert(message, type = 'error') {
            const alertDiv = document.getElementById('alertMessage');
            alertDiv.textContent = message;
            alertDiv.className = `alert alert-${type}`;
            alertDiv.style.display = 'block';
            
            setTimeout(() => {
                alertDiv.style.display = 'none';
            }, 3000);
        }

        // Clear error messages
        function clearErrors() {
            document.getElementById('emailError').textContent = '';
            document.getElementById('passwordError').textContent = '';
            document.getElementById('adminEmail').classList.remove('error');
            document.getElementById('adminPassword').classList.remove('error');
        }

        // Auto Login (Demo)
        function autoLogin() {
            const emailInput = document.getElementById('adminEmail');
            const passwordInput = document.getElementById('adminPassword');
            
            emailInput.value = ADMIN_CREDENTIALS.email;
            passwordInput.value = ADMIN_CREDENTIALS.password;
            
            clearErrors();
            
            // Auto submit
            performAdminLogin(ADMIN_CREDENTIALS.email, ADMIN_CREDENTIALS.password);
        }

        // Perform Admin Login
        function performAdminLogin(email, password) {
            // In production, this would be an API call
            if (email === ADMIN_CREDENTIALS.email && password === ADMIN_CREDENTIALS.password) {
                // Store admin session
                const adminSession = {
                    isAdmin: true,
                    email: email,
                    name: 'Super Admin',
                    role: 'administrator',
                    loginTime: new Date().toISOString()
                };
                
                localStorage.setItem('adminSession', JSON.stringify(adminSession));
                localStorage.setItem('isAdminLoggedIn', 'true');
                
                showAlert('✓ Login successful! Redirecting to dashboard...', 'success');
                
                setTimeout(() => {
                    window.location.href = 'admin_dashboard.php';
                }, 800);
            } else {
                showAlert('❌ Invalid admin credentials. Access denied.', 'error');
                document.getElementById('adminPassword').classList.add('error');
            }
        }

        // Form submission handler
        document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('adminEmail').value.trim();
            const password = document.getElementById('adminPassword').value;
            
            clearErrors();
            
            // Validation
            if (!email) {
                document.getElementById('emailError').textContent = 'Admin email is required';
                document.getElementById('adminEmail').classList.add('error');
                showAlert('Please enter admin email', 'error');
                return;
            }
            
            if (!password) {
                document.getElementById('passwordError').textContent = 'Password is required';
                document.getElementById('adminPassword').classList.add('error');
                showAlert('Please enter your password', 'error');
                return;
            }
            
            // Email format validation
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                document.getElementById('emailError').textContent = 'Please enter a valid email';
                document.getElementById('adminEmail').classList.add('error');
                showAlert('Please enter a valid email address', 'error');
                return;
            }
            
            performAdminLogin(email, password);
        });

        // Forgot password handler
        document.getElementById('forgotPassword').addEventListener('click', function(e) {
            e.preventDefault();
            showAlert('Contact super administrator to reset password', 'error');
        });

        // Check if already logged in as admin
        window.addEventListener('DOMContentLoaded', function() {
            const isAdminLoggedIn = localStorage.getItem('isAdminLoggedIn');
            if (isAdminLoggedIn === 'true') {
                // Redirect to admin dashboard if already logged in
                window.location.href = 'admin_dashboard.php';
            }
        });

        // Add Enter key support
        document.getElementById('adminPassword').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('adminLoginForm').dispatchEvent(new Event('submit'));
            }
        });
    </script>
</body>
</html>