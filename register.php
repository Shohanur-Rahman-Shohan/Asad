<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - AI Resume Maker</title>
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

        /* ========== NAVBAR (Same as login) ========== */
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

        /* ========== REGISTER CARD (Same style as login) ========== */
        .register-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .register-card {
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

        .register-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .register-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .register-header p {
            color: #6b7280;
            font-size: 14px;
        }

        /* ========== FORM STYLES ========== */
        .form-group {
            margin-bottom: 20px;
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

        /* ========== BUTTONS ========== */
        .register-btn {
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
            margin-top: 8px;
            font-family: 'Inter', sans-serif;
        }

        .register-btn:hover {
            background-color: #152c63;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30,58,138,0.2);
        }

        .register-btn:active {
            transform: translateY(0);
        }

        /* ========== SECONDARY TEXT ========== */
        .login-link {
            text-align: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .login-link p {
            color: #6b7280;
            font-size: 14px;
        }

        .login-link a {
            color: #1e3a8a;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .login-link a:hover {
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
            .register-card {
                padding: 32px 24px;
            }
            
            .nav-container {
                padding: 16px 20px;
            }
            
            .register-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <!-- 1. NAVBAR (Same as login) -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="home.php" class="logo">AI Resume <span>Maker</span></a>
            <div class="nav-links">
                <a href="login.php" class="nav-link btn-outline">Login</a>
            </div>
        </div>
    </nav>

    <!-- 2. REGISTER CARD (Centered) -->
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h1>Create Account</h1>
                <p>Join thousands of professionals building better resumes</p>
            </div>

            <!-- Alert messages container -->
            <div id="alertMessage" class="alert"></div>

            <!-- Registration Form -->
            <form id="registerForm">
                <!-- Full Name -->
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" placeholder="John Doe" autocomplete="name">
                    <span class="error-message" id="fullnameError"></span>
                </div>

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="hello@example.com" autocomplete="email">
                    <span class="error-message" id="emailError"></span>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password">
                    <span class="error-message" id="passwordError"></span>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password">
                    <span class="error-message" id="confirmError"></span>
                </div>

                <!-- Register Button -->
                <button type="submit" class="register-btn">Register →</button>

                <!-- Secondary Text: Login Link -->
                <div class="login-link">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Get form elements
        const registerForm = document.getElementById('registerForm');
        const fullnameInput = document.getElementById('fullname');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirmPassword');
        
        // Error message spans
        const fullnameError = document.getElementById('fullnameError');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const confirmError = document.getElementById('confirmError');
        
        const alertMessage = document.getElementById('alertMessage');

        // Clear all error messages
        function clearErrors() {
            fullnameError.textContent = '';
            emailError.textContent = '';
            passwordError.textContent = '';
            confirmError.textContent = '';
            
            // Remove error class from inputs
            [fullnameInput, emailInput, passwordInput, confirmInput].forEach(input => {
                input.classList.remove('error');
            });
        }

        // Show alert message
        function showAlert(message, type = 'error') {
            alertMessage.textContent = message;
            alertMessage.className = `alert alert-${type}`;
            alertMessage.style.display = 'block';
            
            // Auto-hide after 3 seconds
            setTimeout(() => {
                alertMessage.style.display = 'none';
            }, 3000);
        }

        // Validate email format
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Validate form
        function validateForm() {
            let isValid = true;
            clearErrors();
            
            // Validate Full Name
            if (!fullnameInput.value.trim()) {
                fullnameError.textContent = 'Full name is required';
                fullnameInput.classList.add('error');
                isValid = false;
            } else if (fullnameInput.value.trim().length < 2) {
                fullnameError.textContent = 'Name must be at least 2 characters';
                fullnameInput.classList.add('error');
                isValid = false;
            }
            
            // Validate Email
            if (!emailInput.value.trim()) {
                emailError.textContent = 'Email address is required';
                emailInput.classList.add('error');
                isValid = false;
            } else if (!isValidEmail(emailInput.value.trim())) {
                emailError.textContent = 'Please enter a valid email address';
                emailInput.classList.add('error');
                isValid = false;
            }
            
            // Validate Password
            if (!passwordInput.value) {
                passwordError.textContent = 'Password is required';
                passwordInput.classList.add('error');
                isValid = false;
            } else if (passwordInput.value.length < 6) {
                passwordError.textContent = 'Password must be at least 6 characters';
                passwordInput.classList.add('error');
                isValid = false;
            }
            
            // Validate Confirm Password
            if (!confirmInput.value) {
                confirmError.textContent = 'Please confirm your password';
                confirmInput.classList.add('error');
                isValid = false;
            } else if (passwordInput.value !== confirmInput.value) {
                confirmError.textContent = 'Passwords do not match';
                confirmInput.classList.add('error');
                isValid = false;
            }
            
            return isValid;
        }

        // Handle form submission
        registerForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (validateForm()) {
                
                // Get user data
                const userData = {
                    fullname: fullnameInput.value.trim(),
                    email: emailInput.value.trim(),
                    password: passwordInput.value
                };
                
                try {
                    // Actual API call
                    const response = await fetch('api/register.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(userData)
                    });
                    
                    const result = await response.json();
                    
                    if (result.status === 'success') {
                        // Show success message
                        showAlert('Account created successfully! Redirecting...', 'success');
                        
                        // Redirect to login.php after 1 second
                        setTimeout(() => {
                            window.location.href = 'login.php';
                        }, 1000);
                    } else {
                        showAlert(result.message || 'Registration failed', 'error');
                    }
                } catch (error) {
                    console.error('Error during registration:', error);
                    showAlert('An error occurred during registration. Please try again.', 'error');
                }
            } else {
                showAlert('Please fix the errors above', 'error');
            }
        });
        
        // Real-time validation for confirm password
        confirmInput.addEventListener('input', function() {
            if (passwordInput.value && confirmInput.value) {
                if (passwordInput.value !== confirmInput.value) {
                    confirmError.textContent = 'Passwords do not match';
                    confirmInput.classList.add('error');
                } else {
                    confirmError.textContent = '';
                    confirmInput.classList.remove('error');
                }
            }
        });
        
        // Real-time password strength indicator (optional)
        passwordInput.addEventListener('input', function() {
            if (passwordInput.value && passwordInput.value.length < 6) {
                passwordError.textContent = 'Password must be at least 6 characters';
                passwordInput.classList.add('error');
            } else {
                passwordError.textContent = '';
                passwordInput.classList.remove('error');
            }
            
            // Also check confirm password if it's filled
            if (confirmInput.value) {
                if (passwordInput.value !== confirmInput.value) {
                    confirmError.textContent = 'Passwords do not match';
                    confirmInput.classList.add('error');
                } else {
                    confirmError.textContent = '';
                    confirmInput.classList.remove('error');
                }
            }
        });
    </script>
</body>
</html>