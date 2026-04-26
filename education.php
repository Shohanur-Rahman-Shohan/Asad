<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education - AI Resume Maker</title>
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
            cursor: pointer;
        }

        .nav-logout:hover {
            background: #ff4757;
            color: white;
        }

        /* ===== MAIN CONTAINER ===== */
        .container {
            max-width: 900px;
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
        }

        .page-header p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
        }

        /* ===== PROGRESS BAR ===== */
        .progress-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
            background: #f0f0f0;
            color: #999;
            font-size: 13px;
            font-weight: 600;
            position: relative;
        }

        .step.completed {
            background: #4caf50;
            color: white;
        }

        .step.completed::after {
            content: " ✓";
            font-weight: bold;
        }

        .step.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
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

        /* ===== EDUCATION CARDS ===== */
        .education-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            transition: all 0.3s;
        }

        .education-card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .card-title {
            font-size: 18px;
            font-weight: bold;
            color: #667eea;
        }

        .remove-btn {
            background: #ff4757;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .remove-btn:hover {
            background: #e33e4d;
            transform: scale(1.05);
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #555;
            font-size: 13px;
        }

        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        /* Add More Button */
        .add-more-btn {
            background: transparent;
            border: 2px dashed #667eea;
            color: #667eea;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            margin: 20px 0;
            transition: all 0.3s;
        }

        .add-more-btn:hover {
            background: #667eea;
            color: white;
            border: 2px solid #667eea;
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
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .btn-next {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 40px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 15px;
            color: #999;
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
            .btn-back, .btn-next {
                width: 100%;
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
            <h1>🎓 Step 2: Education</h1>
            <p>Add your academic qualifications</p>
        </div>

        <!-- Progress Indicator -->
        <div class="progress-section">
            <div class="progress-steps">
                <div class="step completed">
                    <div class="step-number">1</div>
                    <div class="step-name">Personal Info</div>
                </div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <div class="step-name">Education</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-name">Skills</div>
                </div>
                <div class="step">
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

        <!-- Education Forms Container -->
        <div id="educationContainer">
            <!-- Education entries will be added here dynamically -->
        </div>

        <!-- Add More Button -->
        <button class="add-more-btn" id="addMoreBtn">
            + Add Another Education
        </button>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button class="btn-back" onclick="goBack()">← Back</button>
            <button class="btn-next" onclick="saveAndContinue()">Next: Skills →</button>
        </div>
    </div>

    <script>
        // Check if user is logged in
        if (!localStorage.getItem('userLoggedIn')) {
            window.location.href = 'login.php';
        }

        // Check if resume type is selected
        if (!localStorage.getItem('resumeTypeSelected')) {
            window.location.href = 'select_resume_cv.php';
        }

        let educationCounter = 0;
        let educationData = [];

        // Load saved education data from localStorage
        function loadSavedEducation() {
            const saved = localStorage.getItem('educationData');
            if (saved) {
                educationData = JSON.parse(saved);
                educationData.forEach((edu, index) => {
                    addEducationEntry(edu, index);
                });
                educationCounter = educationData.length;
            }
            
            // If no entries, add one empty entry
            if (educationData.length === 0) {
                addEducationEntry();
            }
        }

        // Add a new education entry
        function addEducationEntry(savedData = null, index = null) {
            const container = document.getElementById('educationContainer');
            const entryId = index !== null ? index : educationCounter;
            const uniqueId = `edu_${Date.now()}_${entryId}`;
            
            const educationDiv = document.createElement('div');
            educationDiv.className = 'education-card';
            educationDiv.id = uniqueId;
            
            educationDiv.innerHTML = `
                <div class="card-header">
                    <span class="card-title">📘 Education Entry ${educationData.length + 1}</span>
                    <button class="remove-btn" onclick="removeEducation('${uniqueId}')">Remove</button>
                </div>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Degree / Qualification *</label>
                        <input type="text" class="degree" placeholder="e.g., Bachelor of Science in Computer Science" value="${savedData ? escapeHtml(savedData.degree) : ''}">
                    </div>
                    <div class="form-group full-width">
                        <label>Institution Name *</label>
                        <input type="text" class="institution" placeholder="e.g., Stanford University" value="${savedData ? escapeHtml(savedData.institution) : ''}">
                    </div>
                    <div class="form-group">
                        <label>Board / University</label>
                        <input type="text" class="board" placeholder="e.g., University of London" value="${savedData ? escapeHtml(savedData.board) : ''}">
                    </div>
                    <div class="form-group">
                        <label>Result / GPA</label>
                        <input type="text" class="result" placeholder="e.g., 3.8/4.0 or First Class" value="${savedData ? escapeHtml(savedData.result) : ''}">
                    </div>
                    <div class="form-group">
                        <label>Start Year</label>
                        <select class="startYear">
                            <option value="">Select Year</option>
                            ${generateYearOptions(savedData ? savedData.startYear : '')}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>End Year</label>
                        <select class="endYear">
                            <option value="">Select Year</option>
                            ${generateYearOptions(savedData ? savedData.endYear : '')}
                            <option value="Present">Present</option>
                        </select>
                    </div>
                </div>
            `;
            
            container.appendChild(educationDiv);
            
            if (index === null) {
                educationCounter++;
                // Update the display numbers
                updateEntryNumbers();
            }
        }

        // Generate year options
        function generateYearOptions(selectedYear) {
            const currentYear = new Date().getFullYear();
            let options = '';
            for (let year = currentYear; year >= 1970; year--) {
                const selected = (selectedYear == year) ? 'selected' : '';
                options += `<option value="${year}" ${selected}>${year}</option>`;
            }
            return options;
        }

        // Remove an education entry
        function removeEducation(entryId) {
            const entry = document.getElementById(entryId);
            if (entry) {
                entry.remove();
                updateEntryNumbers();
            }
        }

        // Update entry numbers in headers
        function updateEntryNumbers() {
            const cards = document.querySelectorAll('.education-card');
            cards.forEach((card, idx) => {
                const titleSpan = card.querySelector('.card-title');
                if (titleSpan) {
                    titleSpan.textContent = `📘 Education Entry ${idx + 1}`;
                }
            });
        }

        // Save all education data
        function saveEducationData() {
            const cards = document.querySelectorAll('.education-card');
            const educationEntries = [];
            
            cards.forEach(card => {
                const degree = card.querySelector('.degree').value.trim();
                const institution = card.querySelector('.institution').value.trim();
                const board = card.querySelector('.board').value.trim();
                const result = card.querySelector('.result').value.trim();
                const startYear = card.querySelector('.startYear').value;
                const endYear = card.querySelector('.endYear').value;
                
                // Only save if at least degree and institution are provided
                if (degree || institution) {
                    educationEntries.push({
                        degree: degree,
                        institution: institution,
                        board: board,
                        result: result,
                        startYear: startYear,
                        endYear: endYear
                    });
                }
            });
            
            educationData = educationEntries;
            localStorage.setItem('educationData', JSON.stringify(educationData));
            return educationEntries.length > 0;
        }

        // Validate before continuing
        function validateEducation() {
            const cards = document.querySelectorAll('.education-card');
            let hasError = false;
            
            cards.forEach((card, idx) => {
                const degree = card.querySelector('.degree').value.trim();
                const institution = card.querySelector('.institution').value.trim();
                
                if (!degree && !institution) {
                    // Skip validation for empty entries
                    return;
                }
                
                if (!degree) {
                    alert(`Please enter Degree/Qualification for Entry ${idx + 1}`);
                    card.querySelector('.degree').focus();
                    hasError = true;
                } else if (!institution) {
                    alert(`Please enter Institution Name for Entry ${idx + 1}`);
                    card.querySelector('.institution').focus();
                    hasError = true;
                }
            });
            
            return !hasError;
        }

        // Save and continue to skills
        function saveAndContinue() {
            if (validateEducation()) {
                const hasData = saveEducationData();
                if (!hasData) {
                    if (confirm("You haven't added any education. Are you sure you want to continue?")) {
                        window.location.href = 'skills.php';
                    }
                } else {
                    window.location.href = 'skills.php';
                }
            }
        }

        // Go back to personal info
        function goBack() {
            saveEducationData();
            window.location.href = 'personal_info.php';
        }

        // Logout function
        function logout() {
            localStorage.removeItem('userLoggedIn');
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
            addEducationEntry();
        });

        // Load saved data on page load
        loadSavedEducation();
    </script>
</body>
</html>