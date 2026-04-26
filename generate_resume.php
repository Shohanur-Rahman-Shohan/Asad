<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Resume - AI Resume Maker</title>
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
            background-clip: text;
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
            max-width: 1280px;
            margin: 0 auto;
            padding: 40px 32px;
        }

        /* ===== PROGRESS BAR ===== */
        .progress-section {
            background: white;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .step {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 10px;
            background: #f3f4f6;
            color: #9ca3af;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .step.completed {
            background: #10b981;
            color: white;
        }

        .step.completed::after {
            content: " ✓";
            font-weight: bold;
        }

        .step.active {
            background: linear-gradient(135deg, #1e3a8a 0%, #667eea 100%);
            color: white;
            box-shadow: 0 2px 10px rgba(30,58,138,0.3);
        }

        .step-number {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .step-name {
            font-size: 11px;
        }

        /* ===== TWO COLUMN LAYOUT ===== */
        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        /* Left Column - User Summary */
        .summary-card, .template-card, .generate-card {
            background: white;
            border-radius: 20px;
            padding: 28px;
            margin-bottom: 24px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f0f0f0;
        }

        .card-header h3 {
            font-size: 18px;
            color: #111827;
        }

        .edit-link {
            color: #667eea;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .edit-link:hover {
            text-decoration: underline;
        }

        /* User Info */
        .user-info {
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .info-label {
            width: 100px;
            font-weight: 600;
            color: #6b7280;
        }

        .info-value {
            flex: 1;
            color: #111827;
        }

        .skills-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .skill-tag {
            background: #e0e7ff;
            color: #1e3a8a;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Template Preview */
        .template-preview {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            margin-bottom: 20px;
        }

        .preview-icon {
            font-size: 60px;
        }

        .template-details {
            text-align: center;
        }

        .template-name {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .template-type {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 12px;
        }

        .price-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .price-free {
            background: #d1fae5;
            color: #065f46;
        }

        .price-paid {
            background: #fef3c7;
            color: #92400e;
        }

        .price-paid-unlocked {
            background: #10b981;
            color: white;
        }

        .change-template-btn {
            width: 100%;
            padding: 10px;
            background: transparent;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .change-template-btn:hover {
            border-color: #667eea;
            color: #667eea;
        }

        /* Generate Button */
        .generate-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .generate-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        .generate-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .payment-required {
            text-align: center;
            padding: 16px;
            background: #fef3c7;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .payment-required p {
            color: #92400e;
            margin-bottom: 12px;
        }

        .payment-btn {
            padding: 10px 24px;
            background: #f59e0b;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            display: none;
        }

        .loading-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            text-align: center;
            animation: fadeIn 0.3s ease;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #e5e7eb;
            border-top-color: #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Navigation Buttons */
        .nav-buttons-bottom {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: #5a6268;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .two-column {
                grid-template-columns: 1fr;
            }
            .container {
                padding: 24px 20px;
            }
            .nav-container {
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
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

    <div class="container">
        <!-- Progress Indicator -->
        <div class="progress-section">
            <div class="progress-steps">
                <div class="step completed"><div class="step-number">1</div><div class="step-name">Personal</div></div>
                <div class="step completed"><div class="step-number">2</div><div class="step-name">Education</div></div>
                <div class="step completed"><div class="step-number">3</div><div class="step-name">Skills</div></div>
                <div class="step completed"><div class="step-number">4</div><div class="step-name">Experience</div></div>
                <div class="step completed"><div class="step-number">5</div><div class="step-name">Activities</div></div>
                <div class="step active"><div class="step-number">6</div><div class="step-name">Generate</div></div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="two-column">
            <!-- Left Column: User Summary -->
            <div>
                <div class="summary-card">
                    <div class="card-header">
                        <h3>📋 Your Information</h3>
                        <a href="personal_info.php" class="edit-link">✏️ Edit</a>
                    </div>
                    <div class="user-info" id="userInfo">
                        <!-- Dynamic content -->
                    </div>
                </div>

                <div class="summary-card">
                    <div class="card-header">
                        <h3>🎓 Education</h3>
                        <a href="education.php" class="edit-link">✏️ Edit</a>
                    </div>
                    <div id="educationSummary"></div>
                </div>

                <div class="summary-card">
                    <div class="card-header">
                        <h3>💼 Experience</h3>
                        <a href="experience.php" class="edit-link">✏️ Edit</a>
                    </div>
                    <div id="experienceSummary"></div>
                </div>
            </div>

            <!-- Right Column: Template + Generate -->
            <div>
                <div class="template-card">
                    <div class="card-header">
                        <h3>🎨 Selected Template</h3>
                        <a href="template_list.php" class="edit-link">🔄 Change</a>
                    </div>
                    <div id="templateInfo">
                        <!-- Dynamic template content -->
                    </div>
                </div>

                <div class="generate-card">
                    <div class="card-header">
                        <h3>🤖 AI Generation</h3>
                    </div>
                    <div id="paymentWarning"></div>
                    <button class="generate-btn" id="generateBtn">
                        ✨ Generate Resume with AI
                    </button>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="nav-buttons-bottom">
            <button class="btn-back" onclick="goBack()">← Back to Activities</button>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-card">
            <div class="spinner"></div>
            <h3>🤖 AI is creating your resume...</h3>
            <p style="color: #6b7280; margin-top: 12px;">This may take a few seconds</p>
        </div>
    </div>

    <script>
        // Store user data
        let userData = {};
        let selectedTemplate = null;
        let isPaidTemplate = false;
        let isPurchased = false;

        // Check auth
        function checkAuth() {
            if (!localStorage.getItem('userLoggedIn') && !localStorage.getItem('user')) {
                window.location.href = 'login.php';
            }
        }

        // Load all user data
        function loadUserData() {
            // Load personal info
            const personal = localStorage.getItem('personalInfo');
            if (personal) {
                userData.personal = JSON.parse(personal);
            } else {
                userData.personal = { fullName: 'John Doe', email: 'john@example.com', phone: '+1 234 567 8900' };
            }

            // Load skills
            const skills = localStorage.getItem('skillsData');
            if (skills) {
                userData.skills = JSON.parse(skills);
            } else {
                userData.skills = ['JavaScript', 'React', 'Node.js', 'Python'];
            }

            // Load education
            const education = localStorage.getItem('educationData');
            if (education) {
                userData.education = JSON.parse(education);
            } else {
                userData.education = [{ degree: 'BSc Computer Science', institution: 'University of Technology' }];
            }

            // Load experience
            const experience = localStorage.getItem('experienceData');
            if (experience) {
                userData.experience = JSON.parse(experience);
            } else {
                userData.experience = [{ jobTitle: 'Software Engineer', companyName: 'Tech Corp' }];
            }

            // Load selected template
            const template = localStorage.getItem('selectedTemplate');
            if (template) {
                selectedTemplate = JSON.parse(template);
            } else {
                selectedTemplate = { name: 'Modern Pro', price: 0, type: 'resume', id: 1 };
            }

            // Check if paid template is purchased
            isPaidTemplate = selectedTemplate.price > 0;
            const purchasedTemplates = JSON.parse(localStorage.getItem('purchasedTemplates') || '[]');
            isPurchased = purchasedTemplates.includes(selectedTemplate.id);
        }

        // Render user summary
        function renderUserSummary() {
            const container = document.getElementById('userInfo');
            const skills = userData.skills || [];
            const personal = userData.personal || {};
            
            container.innerHTML = `
                <div class="info-row">
                    <span class="info-label">Full Name</span>
                    <span class="info-value">${escapeHtml(personal.fullName || 'Not provided')}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">${escapeHtml(personal.email || 'Not provided')}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone</span>
                    <span class="info-value">${escapeHtml(personal.phone || 'Not provided')}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Top Skills</span>
                    <div class="skills-list">
                        ${skills.slice(0, 5).map(s => `<span class="skill-tag">${escapeHtml(s)}</span>`).join('')}
                        ${skills.length === 0 ? '<span class="skill-tag">No skills added</span>' : ''}
                    </div>
                </div>
            `;
        }

        // Render education summary
        function renderEducationSummary() {
            const container = document.getElementById('educationSummary');
            const education = userData.education || [];
            
            if (education.length === 0) {
                container.innerHTML = '<p style="color: #6b7280; font-size: 14px;">No education added</p>';
                return;
            }
            
            const latest = education[0];
            container.innerHTML = `
                <div class="info-row">
                    <span class="info-label">Latest</span>
                    <span class="info-value"><strong>${escapeHtml(latest.degree || 'Degree')}</strong><br>${escapeHtml(latest.institution || 'Institution')}</span>
                </div>
            `;
        }

        // Render experience summary
        function renderExperienceSummary() {
            const container = document.getElementById('experienceSummary');
            const experience = userData.experience || [];
            
            if (experience.length === 0) {
                container.innerHTML = '<p style="color: #6b7280; font-size: 14px;">No experience added</p>';
                return;
            }
            
            const latest = experience[0];
            container.innerHTML = `
                <div class="info-row">
                    <span class="info-label">Latest</span>
                    <span class="info-value"><strong>${escapeHtml(latest.jobTitle || 'Position')}</strong><br>${escapeHtml(latest.companyName || 'Company')}</span>
                </div>
            `;
        }

        // Render template info
        function renderTemplateInfo() {
            const container = document.getElementById('templateInfo');
            const priceClass = selectedTemplate.price === 0 ? 'price-free' : (isPurchased ? 'price-paid-unlocked' : 'price-paid');
            const priceText = selectedTemplate.price === 0 ? 'FREE' : (isPurchased ? '✓ PURCHASED' : `$${selectedTemplate.price}`);
            
            container.innerHTML = `
                <div class="template-preview">
                    <div class="preview-icon">${selectedTemplate.previewIcon || '📄'}</div>
                </div>
                <div class="template-details">
                    <div class="template-name">${escapeHtml(selectedTemplate.name)}</div>
                    <div class="template-type">${selectedTemplate.type === 'resume' ? '📄 Resume' : '📑 CV'}</div>
                    <div class="price-badge ${priceClass}">${priceText}</div>
                </div>
            `;
        }

        // Render payment warning
        function renderPaymentWarning() {
            const container = document.getElementById('paymentWarning');
            const generateBtn = document.getElementById('generateBtn');
            
            if (isPaidTemplate && !isPurchased) {
                container.innerHTML = `
                    <div class="payment-required">
                        <p>💰 This is a paid template ($${selectedTemplate.price}). Please complete payment first.</p>
                        <button class="payment-btn" onclick="proceedToPayment()">Proceed to Payment →</button>
                    </div>
                `;
                generateBtn.disabled = true;
            } else {
                container.innerHTML = '';
                generateBtn.disabled = false;
            }
        }

        // Proceed to payment
        function proceedToPayment() {
            localStorage.setItem('checkoutTemplate', JSON.stringify(selectedTemplate));
            window.location.href = 'checkout.php';
        }

        // Generate resume with AI
        async function generateResume() {
            // Check if paid and not purchased
            if (isPaidTemplate && !isPurchased) {
                showToast('Please complete payment first', 'error');
                return;
            }

            // Show loading
            const loadingOverlay = document.getElementById('loadingOverlay');
            loadingOverlay.style.display = 'flex';

            try {
                const payload = {
                    title: `${userData.personal?.fullName || 'My'} ${selectedTemplate.type === 'resume' ? 'Resume' : 'CV'}`,
                    templateId: selectedTemplate.id || null,
                    data: {
                        personal: userData.personal,
                        skills: userData.skills,
                        education: userData.education,
                        experience: userData.experience,
                        template: selectedTemplate
                    }
                };
                
                const response = await fetch('api/save_resume.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    // Update localStorage for preview purpose if needed
                    localStorage.setItem('currentResumeView', JSON.stringify({
                        id: result.resume_id,
                        title: payload.title,
                        data: payload.data,
                        template: selectedTemplate.name
                    }));
                    
                    // Hide loading and redirect
                    loadingOverlay.style.display = 'none';
                    window.location.href = 'resume_preview.php';
                } else {
                    loadingOverlay.style.display = 'none';
                    showToast(result.message || 'Error generating resume', 'error');
                }
            } catch (error) {
                loadingOverlay.style.display = 'none';
                console.error('API Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            }
        }

        // Go back
        function goBack() {
            window.location.href = 'activities.php';
        }

        // Logout
        function logout() {
            localStorage.removeItem('userLoggedIn');
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        // Show toast
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.textContent = message;
            toast.style.position = 'fixed';
            toast.style.bottom = '30px';
            toast.style.right = '30px';
            toast.style.backgroundColor = type === 'error' ? '#ef4444' : '#10b981';
            toast.style.color = 'white';
            toast.style.padding = '12px 24px';
            toast.style.borderRadius = '10px';
            toast.style.zIndex = '1000';
            toast.style.animation = 'slideIn 0.3s ease';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        // Escape HTML
        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        // Initialize
        function init() {
            checkAuth();
            loadUserData();
            renderUserSummary();
            renderEducationSummary();
            renderExperienceSummary();
            renderTemplateInfo();
            renderPaymentWarning();
            
            document.getElementById('generateBtn').addEventListener('click', generateResume);
        }

        init();
    </script>
</body>
</html>