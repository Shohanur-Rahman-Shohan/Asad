<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experience - AI Resume Maker</title>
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 36px;
            color: white;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .page-header p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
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

        @media (max-width: 768px) {
            .step-name { display: none; }
            .step { min-width: 50px; }
        }

        /* ===== SKIP NOTE ===== */
        .skip-note {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .skip-note p {
            color: #92400e;
            font-size: 13px;
        }

        /* ===== EXPERIENCE CARDS ===== */
        .experience-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
        }

        .experience-card:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f0f0f0;
        }

        .card-title {
            font-size: 18px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .remove-btn {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 6px 14px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .remove-btn:hover {
            background: #dc2626;
            color: white;
            transform: scale(1.02);
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #374151;
            font-size: 13px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30,58,138,0.1);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        /* Checkbox Styles */
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
        }

        .checkbox-group input {
            width: auto;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .checkbox-group label {
            margin-bottom: 0;
            cursor: pointer;
            font-weight: 500;
        }

        /* Add More Button */
        .add-more-btn {
            background: transparent;
            border: 2px dashed #1e3a8a;
            color: #1e3a8a;
            padding: 14px 24px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            margin: 20px 0;
            transition: all 0.3s;
        }

        .add-more-btn:hover {
            background: #1e3a8a;
            color: white;
            border: 2px solid #1e3a8a;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: space-between;
            gap: 20px;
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
            transform: translateY(-2px);
        }

        .btn-next {
            background: linear-gradient(135deg, #1e3a8a 0%, #667eea 100%);
            color: white;
            padding: 12px 40px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30,58,138,0.4);
        }

        .btn-skip {
            background: transparent;
            border: 1.5px solid #f59e0b;
            color: #f59e0b;
            padding: 12px 30px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-skip:hover {
            background: #f59e0b;
            color: white;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 16px;
            color: #9ca3af;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-group.full-width {
                grid-column: span 1;
            }
            .action-buttons {
                flex-direction: column;
            }
            .btn-back, .btn-next, .btn-skip {
                width: 100%;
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
            <h1>💼 Step 4: Experience</h1>
            <p>Add your work experience (if any)</p>
        </div>

        <!-- Progress Indicator -->
        <div class="progress-section">
            <div class="progress-steps">
                <div class="step completed">
                    <div class="step-number">1</div>
                    <div class="step-name">Personal Info</div>
                </div>
                <div class="step completed">
                    <div class="step-number">2</div>
                    <div class="step-name">Education</div>
                </div>
                <div class="step completed">
                    <div class="step-number">3</div>
                    <div class="step-name">Skills</div>
                </div>
                <div class="step active">
                    <div class="step-number">4</div>
                    <div class="step-name">Experience</div>
                </div>
                <div class="step">
                    <div class="step-number">5</div>
                    <div class="step-name">Activities</div>
                </div>
                <div class="step">
                    <div class="step-number">6</div>
                    <div class="step-name">Generate</div>
                </div>
            </div>
        </div>

        <!-- Skip Note for Freshers -->
        <div class="skip-note">
            <p>✨ <strong>No experience yet?</strong> You can skip this step and continue. Click "Skip & Continue" below.</p>
        </div>

        <!-- Experience Forms Container -->
        <div id="experienceContainer">
            <!-- Experience entries will be added dynamically -->
        </div>

        <!-- Add More Button -->
        <button class="add-more-btn" id="addMoreBtn">
            + Add Another Experience
        </button>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button class="btn-back" onclick="goBack()">← Back to Skills</button>
            <button class="btn-skip" onclick="skipAndContinue()">⏭️ Skip & Continue</button>
            <button class="btn-next" onclick="saveAndContinue()">Next: Activities →</button>
        </div>
    </div>

    <script>
        // Check if user is logged in
        if (!localStorage.getItem('userLoggedIn') && !localStorage.getItem('user')) {
            window.location.href = 'login.php';
        }

        // Check if resume type is selected
        if (!localStorage.getItem('resumeTypeSelected')) {
            window.location.href = 'select_resume_cv.php';
        }

        let experienceCounter = 0;
        let experienceData = [];

        // Generate year options for date selects
        function generateYearOptions(selectedYear) {
            const currentYear = new Date().getFullYear();
            let options = '';
            for (let year = currentYear; year >= 1980; year--) {
                const selected = (selectedYear == year) ? 'selected' : '';
                options += `<option value="${year}" ${selected}>${year}</option>`;
            }
            return options;
        }

        // Generate month options
        function generateMonthOptions(selectedMonth) {
            const months = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];
            let options = '';
            months.forEach((month, index) => {
                const selected = (selectedMonth === month) ? 'selected' : '';
                options += `<option value="${month}" ${selected}>${month}</option>`;
            });
            return options;
        }

        // Add a new experience entry
        function addExperienceEntry(savedData = null, index = null) {
            const container = document.getElementById('experienceContainer');
            const entryId = `exp_${Date.now()}_${Math.random()}`;
            
            const experienceDiv = document.createElement('div');
            experienceDiv.className = 'experience-card';
            experienceDiv.id = entryId;
            
            const entryNumber = document.querySelectorAll('.experience-card').length + 1;
            
            experienceDiv.innerHTML = `
                <div class="card-header">
                    <span class="card-title">💼 Experience Entry ${entryNumber}</span>
                    <button class="remove-btn" onclick="removeExperience('${entryId}')">Remove</button>
                </div>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Job Title *</label>
                        <input type="text" class="jobTitle" placeholder="e.g., Senior Software Engineer" value="${savedData ? escapeHtml(savedData.jobTitle) : ''}">
                    </div>
                    <div class="form-group full-width">
                        <label>Company Name *</label>
                        <input type="text" class="companyName" placeholder="e.g., Google, Microsoft, Startup Inc." value="${savedData ? escapeHtml(savedData.companyName) : ''}">
                    </div>
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" class="location" placeholder="e.g., New York, NY (Remote)" value="${savedData ? escapeHtml(savedData.location) : ''}">
                    </div>
                    <div class="form-group">
                        <label>Start Date</label>
                        <select class="startMonth">
                            <option value="">Month</option>
                            ${generateMonthOptions(savedData ? savedData.startMonth : '')}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <select class="startYear">
                            <option value="">Year</option>
                            ${generateYearOptions(savedData ? savedData.startYear : '')}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>End Date</label>
                        <select class="endMonth" id="endMonth_${entryId}" ${savedData && savedData.currentlyWorking ? 'disabled' : ''}>
                            <option value="">Month</option>
                            ${generateMonthOptions(savedData ? savedData.endMonth : '')}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <select class="endYear" id="endYear_${entryId}" ${savedData && savedData.currentlyWorking ? 'disabled' : ''}>
                            <option value="">Year</option>
                            ${generateYearOptions(savedData ? savedData.endYear : '')}
                            <option value="Present" ${savedData && savedData.endYear === 'Present' ? 'selected' : ''}>Present</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <div class="checkbox-group">
                            <input type="checkbox" class="currentWorkCheckbox" id="currentWork_${entryId}" ${savedData && savedData.currentlyWorking ? 'checked' : ''}>
                            <label for="currentWork_${entryId}">I currently work here</label>
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <label>Job Description</label>
                        <textarea class="jobDescription" placeholder="Describe your responsibilities, achievements, and key projects...&#10;&#10;Example:&#10;• Led a team of 5 developers to deliver project ahead of schedule&#10;• Increased user engagement by 40% through UI improvements&#10;• Implemented CI/CD pipeline reducing deployment time by 60%">${savedData ? escapeHtml(savedData.jobDescription) : ''}</textarea>
                    </div>
                </div>
            `;
            
            container.appendChild(experienceDiv);
            
            // Add event listener for current work checkbox
            const checkbox = experienceDiv.querySelector('.currentWorkCheckbox');
            const endMonthSelect = experienceDiv.querySelector('.endMonth');
            const endYearSelect = experienceDiv.querySelector('.endYear');
            
            checkbox.addEventListener('change', function() {
                const isChecked = this.checked;
                endMonthSelect.disabled = isChecked;
                endYearSelect.disabled = isChecked;
                if (isChecked) {
                    endYearSelect.value = 'Present';
                    endMonthSelect.value = '';
                } else {
                    endYearSelect.value = '';
                }
            });
        }

        // Remove an experience entry
        function removeExperience(entryId) {
            const entry = document.getElementById(entryId);
            if (entry) {
                entry.remove();
                updateEntryNumbers();
            }
        }

        // Update entry numbers in headers
        function updateEntryNumbers() {
            const cards = document.querySelectorAll('.experience-card');
            cards.forEach((card, idx) => {
                const titleSpan = card.querySelector('.card-title');
                if (titleSpan) {
                    titleSpan.textContent = `💼 Experience Entry ${idx + 1}`;
                }
            });
        }

        // Save all experience data
        function saveExperienceData() {
            const cards = document.querySelectorAll('.experience-card');
            const experienceEntries = [];
            
            cards.forEach(card => {
                const jobTitle = card.querySelector('.jobTitle').value.trim();
                const companyName = card.querySelector('.companyName').value.trim();
                
                // Only save if at least job title or company is provided
                if (jobTitle || companyName) {
                    experienceEntries.push({
                        jobTitle: jobTitle,
                        companyName: companyName,
                        location: card.querySelector('.location').value.trim(),
                        startMonth: card.querySelector('.startMonth').value,
                        startYear: card.querySelector('.startYear').value,
                        endMonth: card.querySelector('.endMonth').value,
                        endYear: card.querySelector('.endYear').value,
                        currentlyWorking: card.querySelector('.currentWorkCheckbox').checked,
                        jobDescription: card.querySelector('.jobDescription').value.trim()
                    });
                }
            });
            
            experienceData = experienceEntries;
            localStorage.setItem('experienceData', JSON.stringify(experienceData));
            return experienceEntries;
        }

        // Load saved experience data
        function loadSavedExperience() {
            const saved = localStorage.getItem('experienceData');
            if (saved) {
                experienceData = JSON.parse(saved);
                experienceData.forEach((exp) => {
                    addExperienceEntry(exp);
                });
            }
            
            // If no entries, add one empty entry
            if (experienceData.length === 0) {
                addExperienceEntry();
            }
        }

        // Skip and continue (keep existing data or empty)
        function skipAndContinue() {
            if (confirm("Do you want to skip adding experience? You can always add it later.")) {
                window.location.href = 'activities.php';
            }
        }

        // Save and continue to activities
        function saveAndContinue() {
            saveExperienceData();
            window.location.href = 'activities.php';
        }

        // Go back to skills
        function goBack() {
            saveExperienceData();
            window.location.href = 'skills.php';
        }

        // Logout function
        function logout() {
            localStorage.removeItem('userLoggedIn');
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        // Escape HTML to prevent XSS
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        // Add more button event listener
        document.getElementById('addMoreBtn').addEventListener('click', function() {
            addExperienceEntry();
        });

        // Load saved data on page load
        loadSavedExperience();
    </script>
</body>
</html>