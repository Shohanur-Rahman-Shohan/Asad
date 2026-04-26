<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AI Resume Maker</title>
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
            display: flex;
            flex-direction: column;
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

        /* ========== LOGIN CARD ========== */
        .login-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 440px;
            padding: 48px 40px;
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

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #6b7280;
            font-size: 14px;
        }

        /* ========== FORM STYLES ========== */
        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #374151;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-group input:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30,58,138,0.1);
        }

        .form-group input.error {
            border-color: #ef4444;
        }

        .error-message {
            color: #ef4444;
            font-size: 12px;
            margin-top: 6px;
            display: block;
        }

        /* ========== DEMO BUTTONS SECTION ========== */
        .demo-section {
            margin-bottom: 24px;
        }

        .demo-title {
            font-size: 13px;
            font-weight: 500;
            color: #6b7280;
            text-align: center;
            margin-bottom: 12px;
        }

        .demo-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .demo-btn {
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
            padding: 10px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
            color: #374151;
        }

        .demo-btn:hover {
            background-color: #1e3a8a;
            border-color: #1e3a8a;
            color: white;
            transform: translateY(-2px);
        }

        .demo-btn.admin {
            background-color: #fef3c7;
            border-color: #f59e0b;
            color: #92400e;
        }

        .demo-btn.admin:hover {
            background-color: #f59e0b;
            color: white;
        }

        /* ========== BUTTONS ========== */
        .login-btn {
            width: 100%;
            background-color: #1e3a8a;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 16px;
            font-family: 'Inter', sans-serif;
        }

        .login-btn:hover {
            background-color: #152c63;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30,58,138,0.2);
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .register-link p {
            color: #6b7280;
            font-size: 14px;
        }

        .register-link a {
            color: #1e3a8a;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .register-link a:hover {
            color: #e91e63;
            text-decoration: underline;
        }

        /* Alert messages */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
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
            .login-card {
                padding: 32px 24px;
            }
            
            .nav-container {
                padding: 16px 20px;
            }
            
            .demo-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="home.php" class="logo">AI Resume <span>Maker</span></a>
            <div class="nav-links">
                <a href="register.php" class="nav-link btn-outline">Register</a>
            </div>
        </div>
    </nav>

    <!-- LOGIN CARD -->
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>Welcome Back</h1>
                <p>Login to access your dashboard</p>
            </div>

            <!-- Alert message container -->
            <div id="alertMessage" class="alert"></div>

            <!-- Demo Credentials Section - ONE CLICK LOGIN -->
            <div class="demo-section">
                <div class="demo-title">⚡ Quick Login (Demo)</div>
                <div class="demo-buttons">
                    <button type="button" class="demo-btn" onclick="loginAsUser()">
                        👤 Demo User
                    </button>
                    <button type="button" class="demo-btn admin" onclick="loginAsAdmin()">
                        👑 Demo Admin
                    </button>
                </div>
            </div>

            <!-- OR Divider -->
            <div style="text-align: center; margin: 20px 0; position: relative;">
                <div style="border-top: 1px solid #e5e7eb; position: relative; top: 10px;"></div>
                <span style="background: white; padding: 0 10px; color: #9ca3af; font-size: 12px; position: relative;">OR login with email</span>
            </div>

            <!-- Login Form -->
            <form id="loginForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="hello@example.com" autocomplete="email">
                    <span class="error-message" id="emailError"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password">
                    <span class="error-message" id="passwordError"></span>
                </div>

                <button type="submit" class="login-btn">Login →</button>

                <div class="register-link">
                    <p>Don't have an account? <a href="register.php">Create one here</a></p>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Demo User Credentials
        const DEMO_USERS = {
            user: {
                email: "demo@example.com",
                password: "demo123",
                name: "Sarah Johnson",
                role: "user"
            },
            admin: {
                email: "admin@resumemaker.com",
                password: "admin123",
                name: "Admin User",
                role: "admin"
            }
        };

        // Function to show alert messages
        function showAlert(message, type = 'error') {
            const alertDiv = document.getElementById('alertMessage');
            alertDiv.textContent = message;
            alertDiv.className = `alert alert-${type}`;
            alertDiv.style.display = 'block';
            
            setTimeout(() => {
                alertDiv.style.display = 'none';
            }, 3000);
        }

        // Function to handle login
        function performLogin(email, password, userData) {
            // Store user session
            const sessionUser = {
                email: email,
                name: userData.name,
                role: userData.role,
                isLoggedIn: true,
                loginTime: new Date().toISOString()
            };
            
            localStorage.setItem('user', JSON.stringify(sessionUser));
            sessionStorage.setItem('user', JSON.stringify(sessionUser));
            
            // Set consistent login flags
            if (userData.role === 'admin') {
                localStorage.setItem('isAdminLoggedIn', 'true');
                localStorage.setItem('adminSession', JSON.stringify(sessionUser));
            } else {
                localStorage.setItem('userLoggedIn', 'true');
            }
            
            showAlert(`Welcome back, ${userData.name}! Redirecting...`, 'success');
            
            // Redirect based on role
            setTimeout(() => {
                if (userData.role === 'admin') {
                    window.location.href = 'admin_dashboard.php';
                } else {
                    window.location.href = 'user_profile.php';
                }
            }, 800);
        }

        // ONE CLICK LOGIN - Demo User
        function loginAsUser() {
            const user = DEMO_USERS.user;
            
            // Auto-fill the form (visual feedback)
            document.getElementById('email').value = user.email;
            document.getElementById('password').value = user.password;
            
            // Clear any errors
            clearErrors();
            
            // Show loading feedback
            const btn = event.target;
            const originalText = btn.textContent;
            btn.textContent = '✓ Logging in...';
            btn.style.opacity = '0.7';
            
            // Perform login
            setTimeout(() => {
                performLogin(user.email, user.password, {
                    name: user.name,
                    role: user.role
                });
                btn.textContent = originalText;
                btn.style.opacity = '1';
            }, 300);
        }

        // ONE CLICK LOGIN - Demo Admin
        function loginAsAdmin() {
            const admin = DEMO_USERS.admin;
            
            // Auto-fill the form (visual feedback)
            document.getElementById('email').value = admin.email;
            document.getElementById('password').value = admin.password;
            
            // Clear any errors
            clearErrors();
            
            // Show loading feedback
            const btn = event.target;
            const originalText = btn.textContent;
            btn.textContent = '✓ Logging in as Admin...';
            btn.style.opacity = '0.7';
            
            // Perform login
            setTimeout(() => {
                performLogin(admin.email, admin.password, {
                    name: admin.name,
                    role: admin.role
                });
                btn.textContent = originalText;
                btn.style.opacity = '1';
            }, 300);
        }

        // Clear error messages
        function clearErrors() {
            document.getElementById('emailError').textContent = '';
            document.getElementById('passwordError').textContent = '';
            document.getElementById('email').classList.remove('error');
            document.getElementById('password').classList.remove('error');
        }

        // Validate and handle form submission
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            
            clearErrors();
            
            // Basic validation
            if (!email) {
                document.getElementById('emailError').textContent = 'Email is required';
                document.getElementById('email').classList.add('error');
                showAlert('Please enter your email', 'error');
                return;
            }
            
            if (!password) {
                document.getElementById('passwordError').textContent = 'Password is required';
                document.getElementById('password').classList.add('error');
                showAlert('Please enter your password', 'error');
                return;
            }
            
            try {
                const response = await fetch('api/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    performLogin(email, password, {
                        name: result.user.fullname,
                        role: result.user.role
                    });
                } else {
                    showAlert(result.message || 'Invalid email or password.', 'error');
                    document.getElementById('password').classList.add('error');
                }
            } catch (error) {
                console.error('Error during login:', error);
                showAlert('An error occurred during login. Please try again.', 'error');
            }
        });

        // Auto-fill demo credentials on page load (optional - makes it even faster)
        document.addEventListener('DOMContentLoaded', function() {
            // Pre-fill with demo user credentials
            const savedPrefill = localStorage.getItem('prefill_demo');
            if (savedPrefill !== 'false') {
                document.getElementById('email').value = DEMO_USERS.user.email;
                document.getElementById('password').value = DEMO_USERS.user.password;
            }
        });
    </script>
</body>
</html>