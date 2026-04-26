<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Information - AI Resume Maker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
            color: #111827;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        .logout-btn {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
        }

        .logout-btn:hover {
            background-color: #dc2626;
        }

        /* ========== MAIN CONTAINER ========== */
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 32px;
            flex: 1;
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

        /* ========== PROGRESS INDICATOR ========== */
        .progress-container {
            margin-bottom: 40px;
            background: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            background: #e5e7eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            font-weight: 700;
            color: #6b7280;
            transition: all 0.3s ease;
        }

        .step.active .step-circle {
            background: #1e3a8a;
            color: white;
            box-shadow: 0 4px 10px rgba(30,58,138,0.3);
        }

        .step.completed .step-circle {
            background: #10b981;
            color: white;
        }

        .step-label {
            font-size: 12px;
            font-weight: 500;
            color: #6b7280;
        }

        .step.active .step-label {
            color: #1e3a8a;
            font-weight: 600;
        }

        .step.completed .step-label {
            color: #10b981;
        }

        /* ========== FORM SECTION ========== */
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-bottom: 24px;
        }

        .form-section {
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title .icon {
            font-size: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 16px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #374151;
            font-size: 14px;
        }

        .form-group label .optional {
            color: #9ca3af;
            font-weight: 400;
            font-size: 12px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30,58,138,0.1);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #d1d5db;
        }

        /* ========== BUTTONS ========== */
        .form-actions {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-top: 24px;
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
            flex: 1;
        }

        .btn-primary:hover {
            background-color: #152c63;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30,58,138,0.2);
        }

        .btn-secondary {
            background-color: #f3f4f6;
            color: #4b5563;
            padding: 14px 32px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            flex: 1;
        }

        .btn-secondary:hover {
            background-color: #e5e7eb;
        }

        /* ========== FOOTER ========== */
        .footer {
            background-color: #111827;
            color: #9ca3af;
            padding: 32px 0 24px;
            margin-top: 48px;
        }

        .footer-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
            text-align: center;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-container {
                padding: 16px 20px;
            }
            
            .container {
                padding: 24px 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .form-group.full-width {
                grid-column: span 1;
            }
            
            .progress-steps {
                gap: 8px;
            }
            
            .step-label {
                font-size: 10px;
            }
            
            .step-circle {
                width: 32px;
                height: 32px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

    <!-- 1. NAVBAR -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="home.php" class="logo">AI Resume <span>Maker</span></a>
            <div class="nav-links">
                <a href="user_profile.php" class="nav-link">Dashboard</a>
                <button onclick="handleLogout()" class="logout-btn">Logout</button>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container">
        <!-- 2. PAGE HEADER -->
        <div class="page-header">
            <h1>Step 1: Personal Information</h1>
            <p>Fill in your basic details to get started with your professional resume</p>
        </div>

        <!-- 3. PROGRESS INDICATOR -->
        <div class="progress-container">
            <div class="progress-steps">
                <div class="step active">
                    <div class="step-circle">1</div>
                    <div class="step-label">Personal</div>
                </div>
                <div class="step">
                    <div class="step-circle">2</div>
                    <div class="step-label">Education</div>
                </div>
                <div class="step">
                    <div class="step-circle">3</div>
                    <div class="step-label">Skills</div>
                </div>
                <div class="step">
                    <div class="step-circle">4</div>
                    <div class="step-label">Experience</div>
                </div>
                <div class="step">
                    <div class="step-circle">5</div>
                    <div class="step-label">Activities</div>
                </div>
                <div class="step">
                    <div class="step-circle">6</div>
                    <div class="step-label">Generate</div>
                </div>
            </div>
        </div>

        <!-- 4. FORM SECTION -->
        <form id="personalForm">
            <div class="form-card">
                <!-- Basic Info -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="icon">👤</span>
                        <span>Basic Information</span>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" id="fullName" placeholder="e.g., John Doe" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" id="email" placeholder="hello@example.com" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" id="phone" placeholder="+1 234 567 8900" required>
                        </div>
                        <div class="form-group">
                            <label>Date of Birth</label>
                            <input type="date" id="dob" placeholder="YYYY-MM-DD">
                        </div>
                    </div>
                </div>

                <!-- Personal Details -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="icon">📋</span>
                        <span>Personal Details</span>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Gender</label>
                            <select id="gender">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                                <option value="Prefer not to say">Prefer not to say</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nationality</label>
                            <input type="text" id="nationality" placeholder="e.g., American, British">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Religion <span class="optional">(Optional)</span></label>
                            <input type="text" id="religion" placeholder="Optional">
                        </div>
                        <div class="form-group">
                            <label>Age</label>
                            <input type="number" id="age" placeholder="e.g., 25" min="16" max="100">
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="icon">📍</span>
                        <span>Address Information</span>
                    </div>
                    <div class="form-group">
                        <label>Present Address</label>
                        <input type="text" id="presentAddress" placeholder="Street, City, State, ZIP">
                    </div>
                    <div class="form-group">
                        <label>Permanent Address</label>
                        <input type="text" id="permanentAddress" placeholder="Street, City, State, ZIP">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Division / City</label>
                            <input type="text" id="city" placeholder="e.g., Dhaka, New York, London">
                        </div>
                        <div class="form-group">
                            <label>Postal Code</label>
                            <input type="text" id="postalCode" placeholder="e.g., 10001">
                        </div>
                    </div>
                </div>

                <!-- Professional Links -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="icon">🔗</span>
                        <span>Professional Links</span>
                    </div>
                    <div class="form-group">
                        <label>LinkedIn URL</label>
                        <input type="url" id="linkedin" placeholder="https://linkedin.com/in/username">
                    </div>
                    <div class="form-group">
                        <label>Portfolio / Website <span class="optional">(Optional)</span></label>
                        <input type="url" id="portfolio" placeholder="https://yourportfolio.com">
                    </div>
                </div>

                <!-- Extra (Hobbies) -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="icon">🎯</span>
                        <span>Interests & Hobbies</span>
                    </div>
                    <div class="form-group">
                        <label>Hobbies <span class="optional">(Optional)</span></label>
                        <textarea id="hobbies" rows="2" placeholder="e.g., Reading, Traveling, Photography, Chess"></textarea>
                    </div>
                </div>
            </div>

            <!-- 5. BUTTONS -->
            <div class="form-actions">
                <button type="button" class="btn-secondary" onclick="goBack()">← Back</button>
                <button type="submit" class="btn-primary">Next →</button>
            </div>
        </form>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <p>© 2026 AI Resume Maker. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Load saved data from localStorage if exists
        function loadSavedData() {
            const savedData = {
                fullName: localStorage.getItem('personal_fullName'),
                email: localStorage.getItem('personal_email'),
                phone: localStorage.getItem('personal_phone'),
                dob: localStorage.getItem('personal_dob'),
                gender: localStorage.getItem('personal_gender'),
                nationality: localStorage.getItem('personal_nationality'),
                religion: localStorage.getItem('personal_religion'),
                age: localStorage.getItem('personal_age'),
                presentAddress: localStorage.getItem('personal_presentAddress'),
                permanentAddress: localStorage.getItem('personal_permanentAddress'),
                city: localStorage.getItem('personal_city'),
                postalCode: localStorage.getItem('personal_postalCode'),
                linkedin: localStorage.getItem('personal_linkedin'),
                portfolio: localStorage.getItem('personal_portfolio'),
                hobbies: localStorage.getItem('personal_hobbies')
            };
            
            // Populate form fields if data exists
            for (const [key, value] of Object.entries(savedData)) {
                if (value && document.getElementById(key)) {
                    document.getElementById(key).value = value;
                }
            }
        }

        // Save data to localStorage
        function saveFormData() {
            const formData = {
                fullName: document.getElementById('fullName').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                dob: document.getElementById('dob').value,
                gender: document.getElementById('gender').value,
                nationality: document.getElementById('nationality').value,
                religion: document.getElementById('religion').value,
                age: document.getElementById('age').value,
                presentAddress: document.getElementById('presentAddress').value,
                permanentAddress: document.getElementById('permanentAddress').value,
                city: document.getElementById('city').value,
                postalCode: document.getElementById('postalCode').value,
                linkedin: document.getElementById('linkedin').value,
                portfolio: document.getElementById('portfolio').value,
                hobbies: document.getElementById('hobbies').value
            };
            
            // Save each field to localStorage
            for (const [key, value] of Object.entries(formData)) {
                localStorage.setItem(`personal_${key}`, value);
            }
            
            return formData;
        }

        // Validate required fields
        function validateForm() {
            const fullName = document.getElementById('fullName').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            
            if (!fullName) {
                alert('Please enter your full name');
                document.getElementById('fullName').focus();
                return false;
            }
            
            if (!email) {
                alert('Please enter your email address');
                document.getElementById('email').focus();
                return false;
            }
            
            // Basic email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Please enter a valid email address');
                document.getElementById('email').focus();
                return false;
            }
            
            if (!phone) {
                alert('Please enter your phone number');
                document.getElementById('phone').focus();
                return false;
            }
            
            return true;
        }

        // Handle form submission
        document.getElementById('personalForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (validateForm()) {
                saveFormData();
                // Redirect to education page
                window.location.href = 'education.php';
            }
        });

        // Go back to select_resume_cv.html
        function goBack() {
            // Save current data before going back
            saveFormData();
            window.location.href = 'select_resume_cv.php';
        }

        // Handle logout
        function handleLogout() {
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        // Auto-save on input change (optional feature)
        const formInputs = document.querySelectorAll('#personalForm input, #personalForm select, #personalForm textarea');
        formInputs.forEach(input => {
            input.addEventListener('change', function() {
                saveFormData();
            });
        });

        // Load saved data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadSavedData();
        });
    </script>
</body>
</html>