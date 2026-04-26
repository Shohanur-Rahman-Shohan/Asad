<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resume - AI Resume Maker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            color: #111827;
            height: 100vh;
            overflow: hidden;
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
            max-width: 100%;
            margin: 0 auto;
            padding: 12px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: #1e3a8a;
            text-decoration: none;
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
            padding: 6px 14px;
            border-radius: 8px;
        }

        .nav-link:hover {
            background-color: #f3f4f6;
        }

        .logout-btn {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 6px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        /* ========== MAIN EDITOR LAYOUT ========== */
        .editor-container {
            display: flex;
            height: calc(100vh - 60px);
            overflow: hidden;
        }

        /* LEFT SIDE - Form Editor */
        .form-editor {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
            background: #f9fafb;
        }

        /* RIGHT SIDE - Live Preview */
        .live-preview {
            flex: 1;
            background: #e5e7eb;
            padding: 24px;
            overflow-y: auto;
            border-left: 1px solid #d1d5db;
        }

        .preview-paper {
            background: white;
            max-width: 210mm;
            margin: 0 auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .preview-content {
            padding: 32px;
            font-family: 'Inter', sans-serif;
        }

        /* ========== PAGE HEADER ========== */
        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .page-header p {
            font-size: 14px;
            color: #6b7280;
        }

        /* ========== FORM SECTIONS ========== */
        .edit-section {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e5e7eb;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e3a8a;
        }

        .add-btn {
            background: #f3f4f6;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            color: #1e3a8a;
        }

        .add-btn:hover {
            background: #1e3a8a;
            color: white;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 4px;
            color: #374151;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px 12px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #1e3a8a;
            outline: none;
        }

        /* Entry Card */
        .entry-card {
            background: #f9fafb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
            position: relative;
            border: 1px solid #e5e7eb;
        }

        .entry-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .entry-title {
            font-weight: 600;
            font-size: 14px;
            color: #1e3a8a;
        }

        .remove-entry {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            font-size: 18px;
            padding: 0 6px;
        }

        /* Skills Tags */
        .skills-editor {
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px;
        }

        .skills-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .skill-tag {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .skill-tag button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .skill-input {
            width: 100%;
            border: none;
            padding: 8px 0;
            font-size: 13px;
            outline: none;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn-save {
            background: #10b981;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            flex: 1;
        }

        .btn-regenerate {
            background: #1e3a8a;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            flex: 1;
        }

        .btn-download {
            background: #6b7280;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            flex: 1;
        }

        .btn-cancel {
            background: #f3f4f6;
            color: #4b5563;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            flex: 1;
        }

        .btn-save:hover, .btn-regenerate:hover, .btn-download:hover {
            transform: translateY(-1px);
        }

        /* Preview Styles */
        .preview-name {
            font-size: 28px;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        .preview-contact {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .preview-section {
            margin-bottom: 16px;
        }

        .preview-section-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e3a8a;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 4px;
            margin-bottom: 10px;
        }

        .preview-skill-tag {
            background: #e5e7eb;
            padding: 2px 10px;
            border-radius: 16px;
            font-size: 11px;
            display: inline-block;
            margin: 2px;
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #1f2937;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 13px;
            transform: translateX(400px);
            transition: transform 0.3s;
            z-index: 1000;
        }

        .toast.show {
            transform: translateX(0);
        }

        @media (max-width: 900px) {
            .editor-container {
                flex-direction: column;
            }
            .live-preview {
                display: none;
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
                <button onclick="handleLogout()" class="logout-btn">Logout</button>
            </div>
        </div>
    </nav>

    <div class="editor-container">
        <!-- LEFT SIDE - Form Editor -->
        <div class="form-editor">
            <div class="page-header">
                <h1>✏️ Edit Your Resume</h1>
                <p>Update your information - changes appear instantly on the right</p>
            </div>

            <form id="editForm">
                <!-- Personal Info Section -->
                <div class="edit-section">
                    <div class="section-header">
                        <div class="section-title">👤 Personal Information</div>
                    </div>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" id="fullName" placeholder="Full Name">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="email" placeholder="Email">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" id="phone" placeholder="Phone">
                    </div>
                    <div class="form-group">
                        <label>Location / City</label>
                        <input type="text" id="city" placeholder="City, State">
                    </div>
                    <div class="form-group">
                        <label>Professional Title / Headline</label>
                        <input type="text" id="jobTitle" placeholder="e.g., Senior Software Engineer">
                    </div>
                    <div class="form-group">
                        <label>Professional Summary</label>
                        <textarea id="summary" rows="3" placeholder="Brief summary of your professional background..."></textarea>
                    </div>
                </div>

                <!-- Skills Section -->
                <div class="edit-section">
                    <div class="section-header">
                        <div class="section-title">⚡ Skills</div>
                    </div>
                    <div class="skills-editor">
                        <div class="skills-tags" id="skillsTagsContainer"></div>
                        <input type="text" id="skillInput" class="skill-input" placeholder="Type a skill and press Enter">
                    </div>
                </div>

                <!-- Education Section -->
                <div class="edit-section">
                    <div class="section-header">
                        <div class="section-title">🎓 Education</div>
                        <button type="button" class="add-btn" onclick="addEducation()">+ Add Education</button>
                    </div>
                    <div id="educationContainer"></div>
                </div>

                <!-- Experience Section -->
                <div class="edit-section">
                    <div class="section-header">
                        <div class="section-title">💼 Work Experience</div>
                        <button type="button" class="add-btn" onclick="addExperience()">+ Add Experience</button>
                    </div>
                    <div id="experienceContainer"></div>
                </div>

                <!-- Activities Section -->
                <div class="edit-section">
                    <div class="section-header">
                        <div class="section-title">🏆 Activities & Achievements</div>
                        <button type="button" class="add-btn" onclick="addActivity()">+ Add Activity</button>
                    </div>
                    <div id="activitiesContainer"></div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button type="button" class="btn-save" onclick="saveChanges()">💾 Save Changes</button>
                    <button type="button" class="btn-regenerate" onclick="regenerateWithAI()">🤖 Regenerate with AI</button>
                    <button type="button" class="btn-download" onclick="downloadResume()">📥 Download</button>
                    <button type="button" class="btn-cancel" onclick="cancelEdit()">❌ Cancel</button>
                </div>
            </form>
        </div>

        <!-- RIGHT SIDE - Live Preview -->
        <div class="live-preview">
            <div class="preview-paper">
                <div class="preview-content" id="livePreview">
                    <div style="text-align:center; padding:40px;">Loading preview...</div>
                </div>
            </div>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        // Data stores
        let skills = [];
        let education = [];
        let experience = [];
        let activities = [];
        let personal = {};

        // Load resume data from localStorage
        function loadResumeData() {
            // Try to load from edit session
            let resumeToEdit = localStorage.getItem('resume_to_edit');
            
            if (resumeToEdit) {
                const resume = JSON.parse(resumeToEdit);
                personal = resume.personalInfo || {};
                skills = resume.skills || [];
                education = resume.education || [];
                experience = resume.experience || [];
                activities = resume.activities || [];
                localStorage.removeItem('resume_to_edit');
            } else {
                // Load from individual storage
                personal = JSON.parse(localStorage.getItem('personalInfo') || '{}');
                skills = JSON.parse(localStorage.getItem('skills_list') || '[]');
                education = JSON.parse(localStorage.getItem('education_list') || '[]');
                experience = JSON.parse(localStorage.getItem('experience_list') || '[]');
                activities = JSON.parse(localStorage.getItem('activities_list') || '[]');
            }
            
            // Add user name if missing
            const user = JSON.parse(localStorage.getItem('user') || '{}');
            if (!personal.fullName && user.name) personal.fullName = user.name;
            
            renderAllForms();
            updatePreview();
        }

        // Render all forms
        function renderAllForms() {
            // Personal Info
            document.getElementById('fullName').value = personal.fullName || '';
            document.getElementById('email').value = personal.email || '';
            document.getElementById('phone').value = personal.phone || '';
            document.getElementById('city').value = personal.city || '';
            document.getElementById('jobTitle').value = personal.jobTitle || '';
            document.getElementById('summary').value = personal.summary || '';
            
            // Skills
            renderSkillsTags();
            
            // Education
            renderEducation();
            
            // Experience
            renderExperience();
            
            // Activities
            renderActivities();
        }

        // Skills tags
        function renderSkillsTags() {
            const container = document.getElementById('skillsTagsContainer');
            container.innerHTML = skills.map((skill, i) => `
                <span class="skill-tag">
                    ${escapeHtml(skill)}
                    <button onclick="removeSkill(${i})">×</button>
                </span>
            `).join('');
        }

        function addSkill(skill) {
            skill = skill.trim();
            if (skill && !skills.includes(skill)) {
                skills.push(skill);
                renderSkillsTags();
                updatePreview();
                document.getElementById('skillInput').value = '';
            }
        }

        function removeSkill(index) {
            skills.splice(index, 1);
            renderSkillsTags();
            updatePreview();
        }

        // Education functions
        function renderEducation() {
            const container = document.getElementById('educationContainer');
            container.innerHTML = education.map((edu, i) => `
                <div class="entry-card">
                    <div class="entry-header">
                        <div class="entry-title">Education #${i+1}</div>
                        <button type="button" class="remove-entry" onclick="removeEducation(${i})">🗑️</button>
                    </div>
                    <div class="form-group">
                        <label>Degree / Certificate</label>
                        <input type="text" value="${escapeHtml(edu.degree || '')}" onchange="updateEducation(${i}, 'degree', this.value)">
                    </div>
                    <div class="form-group">
                        <label>Institution / School</label>
                        <input type="text" value="${escapeHtml(edu.institution || '')}" onchange="updateEducation(${i}, 'institution', this.value)">
                    </div>
                    <div class="form-group">
                        <label>Year</label>
                        <input type="text" value="${escapeHtml(edu.year || '')}" onchange="updateEducation(${i}, 'year', this.value)">
                    </div>
                    <div class="form-group">
                        <label>Description (Optional)</label>
                        <textarea rows="2" onchange="updateEducation(${i}, 'description', this.value)">${escapeHtml(edu.description || '')}</textarea>
                    </div>
                </div>
            `).join('');
        }

        function addEducation() {
            education.push({ degree: '', institution: '', year: '', description: '' });
            renderEducation();
            updatePreview();
        }

        function removeEducation(index) {
            education.splice(index, 1);
            renderEducation();
            updatePreview();
        }

        function updateEducation(index, field, value) {
            education[index][field] = value;
            updatePreview();
        }

        // Experience functions
        function renderExperience() {
            const container = document.getElementById('experienceContainer');
            container.innerHTML = experience.map((exp, i) => `
                <div class="entry-card">
                    <div class="entry-header">
                        <div class="entry-title">Experience #${i+1}</div>
                        <button type="button" class="remove-entry" onclick="removeExperience(${i})">🗑️</button>
                    </div>
                    <div class="form-group">
                        <label>Job Title</label>
                        <input type="text" value="${escapeHtml(exp.jobTitle || '')}" onchange="updateExperience(${i}, 'jobTitle', this.value)">
                    </div>
                    <div class="form-group">
                        <label>Company / Organization</label>
                        <input type="text" value="${escapeHtml(exp.company || '')}" onchange="updateExperience(${i}, 'company', this.value)">
                    </div>
                    <div class="form-group">
                        <label>Duration / Year</label>
                        <input type="text" value="${escapeHtml(exp.year || '')}" onchange="updateExperience(${i}, 'year', this.value)">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea rows="2" onchange="updateExperience(${i}, 'description', this.value)">${escapeHtml(exp.description || '')}</textarea>
                    </div>
                </div>
            `).join('');
        }

        function addExperience() {
            experience.push({ jobTitle: '', company: '', year: '', description: '' });
            renderExperience();
            updatePreview();
        }

        function removeExperience(index) {
            experience.splice(index, 1);
            renderExperience();
            updatePreview();
        }

        function updateExperience(index, field, value) {
            experience[index][field] = value;
            updatePreview();
        }

        // Activities functions
        function renderActivities() {
            const container = document.getElementById('activitiesContainer');
            container.innerHTML = activities.map((act, i) => `
                <div class="entry-card">
                    <div class="entry-header">
                        <div class="entry-title">Activity #${i+1}</div>
                        <button type="button" class="remove-entry" onclick="removeActivity(${i})">🗑️</button>
                    </div>
                    <div class="form-group">
                        <label>Title / Activity Name</label>
                        <input type="text" value="${escapeHtml(act.title || '')}" onchange="updateActivity(${i}, 'title', this.value)">
                    </div>
                    <div class="form-group">
                        <label>Organization</label>
                        <input type="text" value="${escapeHtml(act.organization || '')}" onchange="updateActivity(${i}, 'organization', this.value)">
                    </div>
                    <div class="form-group">
                        <label>Year</label>
                        <input type="text" value="${escapeHtml(act.year || '')}" onchange="updateActivity(${i}, 'year', this.value)">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea rows="2" onchange="updateActivity(${i}, 'description', this.value)">${escapeHtml(act.description || '')}</textarea>
                    </div>
                </div>
            `).join('');
        }

        function addActivity() {
            activities.push({ title: '', organization: '', year: '', description: '' });
            renderActivities();
            updatePreview();
        }

        function removeActivity(index) {
            activities.splice(index, 1);
            renderActivities();
            updatePreview();
        }

        function updateActivity(index, field, value) {
            activities[index][field] = value;
            updatePreview();
        }

        // Update live preview
        function updatePreview() {
            const preview = document.getElementById('livePreview');
            preview.innerHTML = `
                <div class="preview-name">${escapeHtml(personal.fullName || 'Your Name')}</div>
                <div class="preview-contact">
                    ${personal.email ? `📧 ${escapeHtml(personal.email)}` : ''}
                    ${personal.phone ? ` | 📞 ${escapeHtml(personal.phone)}` : ''}
                    ${personal.city ? ` | 📍 ${escapeHtml(personal.city)}` : ''}
                </div>
                ${personal.jobTitle ? `<div style="margin-bottom:16px;"><strong>${escapeHtml(personal.jobTitle)}</strong></div>` : ''}
                ${personal.summary ? `
                <div class="preview-section">
                    <div class="preview-section-title">Professional Summary</div>
                    <div style="font-size:13px;">${escapeHtml(personal.summary)}</div>
                </div>
                ` : ''}
                ${skills.length ? `
                <div class="preview-section">
                    <div class="preview-section-title">Skills</div>
                    <div>${skills.map(s => `<span class="preview-skill-tag">${escapeHtml(s)}</span>`).join('')}</div>
                </div>
                ` : ''}
                ${experience.length ? `
                <div class="preview-section">
                    <div class="preview-section-title">Work Experience</div>
                    ${experience.map(exp => `
                        <div style="margin-bottom:12px;">
                            <div><strong>${escapeHtml(exp.jobTitle || 'Position')}</strong>${exp.company ? ` at ${escapeHtml(exp.company)}` : ''}</div>
                            ${exp.year ? `<div style="font-size:11px; color:#6b7280;">${escapeHtml(exp.year)}</div>` : ''}
                            ${exp.description ? `<div style="font-size:12px; margin-top:4px;">${escapeHtml(exp.description)}</div>` : ''}
                        </div>
                    `).join('')}
                </div>
                ` : ''}
                ${education.length ? `
                <div class="preview-section">
                    <div class="preview-section-title">Education</div>
                    ${education.map(edu => `
                        <div style="margin-bottom:12px;">
                            <div><strong>${escapeHtml(edu.degree || 'Degree')}</strong>${edu.institution ? ` - ${escapeHtml(edu.institution)}` : ''}</div>
                            ${edu.year ? `<div style="font-size:11px; color:#6b7280;">${escapeHtml(edu.year)}</div>` : ''}
                        </div>
                    `).join('')}
                </div>
                ` : ''}
            `;
        }

        // Update personal info from form
        function updatePersonalInfo() {
            personal.fullName = document.getElementById('fullName').value;
            personal.email = document.getElementById('email').value;
            personal.phone = document.getElementById('phone').value;
            personal.city = document.getElementById('city').value;
            personal.jobTitle = document.getElementById('jobTitle').value;
            personal.summary = document.getElementById('summary').value;
            updatePreview();
        }

        // Attach event listeners for real-time updates
        function attachEventListeners() {
            const inputs = ['fullName', 'email', 'phone', 'city', 'jobTitle', 'summary'];
            inputs.forEach(id => {
                document.getElementById(id).addEventListener('input', updatePersonalInfo);
            });
            
            document.getElementById('skillInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addSkill(this.value);
                }
            });
        }

        // Save changes
        function saveChanges() {
            updatePersonalInfo();
            
            const updatedResume = {
                personalInfo: personal,
                skills: skills,
                education: education,
                experience: experience,
                activities: activities,
                updatedAt: new Date().toISOString()
            };
            
            // Update saved resumes
            let savedResumes = JSON.parse(localStorage.getItem('saved_resumes') || '[]');
            const existingIndex = savedResumes.findIndex(r => r.id === localStorage.getItem('current_edit_id'));
            
            if (existingIndex >= 0) {
                savedResumes[existingIndex].data = updatedResume;
                savedResumes[existingIndex].name = personal.fullName || 'Untitled';
            } else {
                savedResumes.unshift({
                    id: 'resume_' + Date.now(),
                    name: personal.fullName || 'Untitled',
                    date: new Date().toISOString(),
                    data: updatedResume
                });
            }
            
            localStorage.setItem('saved_resumes', JSON.stringify(savedResumes));
            showToast('Resume saved successfully!', 'success');
            
            setTimeout(() => {
                window.location.href = 'my_resumes.php';
            }, 1000);
        }

        function regenerateWithAI() {
            updatePersonalInfo();
            showToast('🤖 AI is regenerating your resume...');
            
            // Enhance content with AI
            if (!personal.summary) {
                personal.summary = 'Dedicated professional with strong skills in ' + (skills.slice(0,3).join(', ') || 'various areas') + '. Committed to delivering high-quality results and continuous improvement.';
            }
            
            updatePreview();
            showToast('Resume regenerated with AI enhancements!', 'success');
        }

        function downloadResume() {
            showToast('PDF download would start here. Use html2pdf in production.');
        }

        function cancelEdit() {
            window.location.href = 'my_resumes.php';
        }

        function handleLogout() {
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadResumeData();
            attachEventListeners();
        });
    </script>
</body>
</html>