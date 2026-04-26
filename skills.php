<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills - AI Resume Maker</title>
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
            max-width: 800px;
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

        /* ========== SKILLS FORM CARD ========== */
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-bottom: 24px;
        }

        /* Skills Input Area */
        .skills-input-area {
            margin-bottom: 32px;
        }

        .skills-label {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            display: block;
        }

        .skills-input-wrapper {
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px;
            transition: all 0.2s ease;
            background: white;
        }

        .skills-input-wrapper:focus-within {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30,58,138,0.1);
        }

        /* Tags Container */
        .tags-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .skill-tag {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            animation: tagPop 0.2s ease;
        }

        @keyframes tagPop {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .skill-tag:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(30,58,138,0.3);
        }

        .remove-skill {
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            opacity: 0.8;
            transition: opacity 0.2s ease;
            color: white;
        }

        .remove-skill:hover {
            opacity: 1;
            transform: scale(1.1);
        }

        .skill-input {
            width: 100%;
            border: none;
            padding: 8px 0;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            outline: none;
            background: transparent;
        }

        .skill-input::placeholder {
            color: #d1d5db;
        }

        /* Suggested Skills */
        .suggested-skills {
            margin-top: 20px;
        }

        .suggested-title {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .suggested-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .suggested-skill {
            background: #f3f4f6;
            color: #4b5563;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
        }

        .suggested-skill:hover {
            background: #1e3a8a;
            color: white;
            border-color: #1e3a8a;
            transform: translateY(-2px);
        }

        /* Skills Counter */
        .skills-counter {
            margin-top: 16px;
            font-size: 12px;
            color: #9ca3af;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .clear-all {
            color: #ef4444;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .clear-all:hover {
            color: #dc2626;
            text-decoration: underline;
        }

        /* Empty State */
        .empty-skills {
            text-align: center;
            padding: 40px 20px;
            color: #9ca3af;
            font-size: 14px;
            background: #f9fafb;
            border-radius: 12px;
            display: none;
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
            
            .form-card {
                padding: 24px;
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
            
            .suggested-list {
                gap: 6px;
            }
            
            .suggested-skill {
                font-size: 11px;
                padding: 5px 10px;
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
                <a href="user_profile.php" class="nav-link">Dashboard</a>
                <button onclick="handleLogout()" class="logout-btn">Logout</button>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container">
        <!-- PAGE HEADER -->
        <div class="page-header">
            <h1>Step 3: Skills</h1>
            <p>Add your professional and personal skills. Type and press Enter.</p>
        </div>

        <!-- PROGRESS INDICATOR -->
        <div class="progress-container">
            <div class="progress-steps">
                <div class="step completed">
                    <div class="step-circle">✓</div>
                    <div class="step-label">Personal</div>
                </div>
                <div class="step completed">
                    <div class="step-circle">✓</div>
                    <div class="step-label">Education</div>
                </div>
                <div class="step active">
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

        <!-- SKILLS FORM CARD -->
        <div class="form-card">
            <div class="skills-input-area">
                <label class="skills-label">📌 Your Skills</label>
                <div class="skills-input-wrapper">
                    <div class="tags-container" id="tagsContainer">
                        <!-- Skills will appear here as tags -->
                    </div>
                    <input type="text" 
                           id="skillInput" 
                           class="skill-input" 
                           placeholder="Type a skill and press Enter..."
                           autocomplete="off">
                </div>
                
                <!-- Skills Counter -->
                <div class="skills-counter">
                    <span id="skillsCount">0 skills added</span>
                    <span class="clear-all" id="clearAllBtn">Clear all</span>
                </div>
            </div>

            <!-- Suggested Skills -->
            <div class="suggested-skills">
                <div class="suggested-title">
                    💡 Suggested skills
                </div>
                <div class="suggested-list">
                    <span class="suggested-skill" onclick="addSuggestedSkill('JavaScript')">JavaScript</span>
                    <span class="suggested-skill" onclick="addSuggestedSkill('Python')">Python</span>
                    <span class="suggested-skill" onclick="addSuggestedSkill('React')">React</span>
                    <span class="suggested-skill" onclick="addSuggestedSkill('Node.js')">Node.js</span>
                    <span class="suggested-skill" onclick="addSuggestedSkill('Communication')">Communication</span>
                    <span class="suggested-skill" onclick="addSuggestedSkill('Leadership')">Leadership</span>
                    <span class="suggested-skill" onclick="addSuggestedSkill('Problem Solving')">Problem Solving</span>
                    <span class="suggested-skill" onclick="addSuggestedSkill('Teamwork')">Teamwork</span>
                    <span class="suggested-skill" onclick="addSuggestedSkill('Project Management')">Project Management</span>
                    <span class="suggested-skill" onclick="addSuggestedSkill('Data Analysis')">Data Analysis</span>
                </div>
            </div>

            <!-- Empty State (hidden by default) -->
            <div class="empty-skills" id="emptyState">
                ✨ No skills added yet. Start typing above!
            </div>
        </div>

        <!-- BUTTONS -->
        <div class="form-actions">
            <button type="button" class="btn-secondary" onclick="goBack()">← Back</button>
            <button type="button" class="btn-primary" onclick="goNext()">Next →</button>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <p>© 2026 AI Resume Maker. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Skills array
        let skills = [];

        // DOM Elements
        const tagsContainer = document.getElementById('tagsContainer');
        const skillInput = document.getElementById('skillInput');
        const skillsCountSpan = document.getElementById('skillsCount');
        const emptyState = document.getElementById('emptyState');
        const clearAllBtn = document.getElementById('clearAllBtn');

        // Load saved skills from localStorage
        function loadSavedSkills() {
            const savedSkills = localStorage.getItem('skills_list');
            if (savedSkills) {
                skills = JSON.parse(savedSkills);
                renderSkills();
            }
        }

        // Save skills to localStorage
        function saveSkills() {
            localStorage.setItem('skills_list', JSON.stringify(skills));
        }

        // Render all skill tags
        function renderSkills() {
            // Clear container
            tagsContainer.innerHTML = '';
            
            // Show/hide empty state
            if (skills.length === 0) {
                emptyState.style.display = 'block';
                tagsContainer.style.display = 'none';
            } else {
                emptyState.style.display = 'none';
                tagsContainer.style.display = 'flex';
                
                // Add each skill as a tag
                skills.forEach((skill, index) => {
                    const tag = document.createElement('div');
                    tag.className = 'skill-tag';
                    tag.innerHTML = `
                        ${escapeHtml(skill)}
                        <span class="remove-skill" onclick="removeSkill(${index})">×</span>
                    `;
                    tagsContainer.appendChild(tag);
                });
            }
            
            // Update counter
            skillsCountSpan.textContent = `${skills.length} skill${skills.length !== 1 ? 's' : ''} added`;
            
            // Save to localStorage
            saveSkills();
        }

        // Add a new skill
        function addSkill(skill) {
            skill = skill.trim();
            
            // Validation
            if (!skill) return false;
            if (skill.length > 50) {
                alert('Skill name is too long (max 50 characters)');
                return false;
            }
            if (skills.includes(skill)) {
                alert('This skill is already added!');
                return false;
            }
            
            // Add to array
            skills.push(skill);
            renderSkills();
            return true;
        }

        // Add suggested skill
        function addSuggestedSkill(skill) {
            addSkill(skill);
            skillInput.focus();
        }

        // Remove skill by index
        function removeSkill(index) {
            skills.splice(index, 1);
            renderSkills();
            skillInput.focus();
        }

        // Clear all skills
        function clearAllSkills() {
            if (skills.length > 0 && confirm('Are you sure you want to remove all skills?')) {
                skills = [];
                renderSkills();
                skillInput.focus();
            }
        }

        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Handle Enter key in input
        skillInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const skill = this.value;
                if (addSkill(skill)) {
                    this.value = ''; // Clear input
                }
            }
        });

        // Handle paste event (allow multiple skills separated by commas)
        skillInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            const skillsArray = pastedText.split(/[,\n]+/);
            
            skillsArray.forEach(skill => {
                const trimmedSkill = skill.trim();
                if (trimmedSkill) {
                    addSkill(trimmedSkill);
                }
            });
            
            this.value = '';
        });

        // Clear all button
        clearAllBtn.addEventListener('click', clearAllSkills);

        // Navigation functions
        function goBack() {
            saveSkills();
            window.location.href = 'education.php';
        }

        function goNext() {
            if (skills.length === 0) {
                alert('Please add at least one skill before continuing.');
                skillInput.focus();
                return;
            }
            
            saveSkills();
            window.location.href = 'experience.php';
        }

        function handleLogout() {
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadSavedSkills();
            skillInput.focus();
        });
    </script>
</body>
</html>