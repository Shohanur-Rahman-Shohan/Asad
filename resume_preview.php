<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Preview - AI Resume Maker</title>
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
            min-height: 100vh;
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
            max-width: 1400px;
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 32px;
        }

        /* ========== PAGE HEADER ========== */
        .page-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .page-header p {
            font-size: 16px;
            color: #6b7280;
        }

        /* ========== TWO COLUMN LAYOUT ========== */
        .preview-layout {
            display: flex;
            gap: 32px;
            align-items: flex-start;
        }

        /* LEFT SIDE - Resume Preview */
        .resume-preview {
            flex: 2;
            background: #e5e7eb;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .resume-paper {
            background: white;
            width: 100%;
            max-width: 210mm;
            margin: 0 auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            border-radius: 4px;
            overflow: hidden;
        }

        /* Resume Content Styling (Clean A4 Style) */
        .resume-content {
            padding: 40px;
            font-family: 'Inter', sans-serif;
            line-height: 1.5;
        }

        /* Modern Template Style */
        .resume-header {
            text-align: center;
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 3px solid #1e3a8a;
        }

        .resume-name {
            font-size: 32px;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        .resume-title {
            font-size: 18px;
            color: #4b5563;
            font-weight: 500;
            margin-bottom: 12px;
        }

        .resume-contact {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 13px;
            color: #6b7280;
        }

        .resume-section {
            margin-bottom: 20px;
        }

        .resume-section-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #e5e7eb;
        }

        .resume-section-content {
            font-size: 14px;
            color: #374151;
        }

        .skills-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .skill-tag {
            background: #e5e7eb;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            color: #1f2937;
        }

        .experience-item, .education-item, .activity-item {
            margin-bottom: 16px;
        }

        .item-title {
            font-weight: 700;
            font-size: 15px;
            color: #111827;
            margin-bottom: 4px;
        }

        .item-subtitle {
            font-weight: 500;
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 6px;
        }

        .item-description {
            font-size: 13px;
            color: #4b5563;
            line-height: 1.5;
        }

        /* RIGHT SIDE - Action Panel */
        .action-panel {
            flex: 1;
            position: sticky;
            top: 100px;
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .panel-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e5e7eb;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 24px;
        }

        .btn-download {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 14px 20px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16,185,129,0.3);
        }

        .btn-edit {
            background-color: #f3f4f6;
            color: #374151;
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-edit:hover {
            background-color: #e5e7eb;
            transform: translateY(-2px);
        }

        .btn-save {
            background-color: #1e3a8a;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-save:hover {
            background-color: #152c63;
            transform: translateY(-2px);
        }

        .btn-regenerate {
            background-color: white;
            color: #1e3a8a;
            padding: 12px 20px;
            border: 2px solid #1e3a8a;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .btn-regenerate:hover {
            background-color: #1e3a8a;
            color: white;
        }

        .divider {
            height: 1px;
            background: #e5e7eb;
            margin: 20px 0;
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            color: #6b7280;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: #1e3a8a;
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #1f2937;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            z-index: 1000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
        }

        .toast.show {
            transform: translateX(0);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .preview-layout {
                flex-direction: column;
            }
            
            .action-panel {
                position: static;
                width: 100%;
            }
            
            .resume-preview {
                padding: 16px;
            }
            
            .resume-content {
                padding: 24px;
            }
        }

        @media print {
            .navbar, .action-panel, .page-header, .toast {
                display: none !important;
            }
            
            .resume-preview {
                padding: 0;
                background: white;
            }
            
            .resume-paper {
                box-shadow: none;
                max-width: 100%;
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
            <h1>🎉 Your Resume is Ready!</h1>
            <p>Preview, edit, or download your professional resume</p>
        </div>

        <!-- TWO COLUMN LAYOUT -->
        <div class="preview-layout">
            <!-- LEFT SIDE - Resume Preview -->
            <div class="resume-preview">
                <div class="resume-paper" id="resumePaper">
                    <div class="resume-content" id="resumeContent">
                        <!-- Resume content will be dynamically loaded here -->
                        <div style="text-align: center; padding: 60px;">
                            Loading resume...
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE - Action Panel -->
            <div class="action-panel">
                <div class="panel-title">⚙️ Actions</div>
                
                <div class="action-buttons">
                    <button class="btn-download" onclick="downloadPDF()">
                        📥 Download PDF
                    </button>
                    <button class="btn-edit" onclick="editResume()">
                        ✏️ Edit Resume
                    </button>
                    <button class="btn-save" onclick="saveResume()">
                        💾 Save to My Resumes
                    </button>
                </div>

                <div class="divider"></div>

                <button class="btn-regenerate" onclick="regenerateResume()">
                    🔄 Regenerate with AI
                </button>

                <a href="user_profile.php" class="back-link">
                    ← Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>

    <script>
        // Resume data structure
        let currentResume = null;
        let resumeId = null;

        // Load resume data from localStorage (from AI generation or saved)
        function loadResumeData() {
            // First check for freshly generated resume
            const generatedResume = localStorage.getItem('generated_resume');
            if (generatedResume) {
                currentResume = JSON.parse(generatedResume);
                // Clear it after loading to avoid reusing
                localStorage.removeItem('generated_resume');
            } 
            // Then check for saved resume from edit
            else {
                const savedData = {
                    personalInfo: {},
                    education: [],
                    skills: [],
                    experience: [],
                    activities: [],
                    templateId: localStorage.getItem('selected_template') || 'modern'
                };
                
                // Load all saved data
                const personalInfo = JSON.parse(localStorage.getItem('personalInfo') || '{}');
                const education = JSON.parse(localStorage.getItem('education_list') || '[]');
                const skills = JSON.parse(localStorage.getItem('skills_list') || '[]');
                const experience = JSON.parse(localStorage.getItem('experience_list') || '[]');
                const activities = JSON.parse(localStorage.getItem('activities_list') || '[]');
                
                currentResume = {
                    personalInfo: personalInfo,
                    education: education,
                    skills: skills,
                    experience: experience,
                    activities: activities,
                    templateId: 'modern',
                    generatedAt: new Date().toISOString()
                };
            }
            
            // Get user info
            const user = JSON.parse(localStorage.getItem('user') || '{}');
            if (!currentResume.personalInfo?.fullName && user.name) {
                if (!currentResume.personalInfo) currentResume.personalInfo = {};
                currentResume.personalInfo.fullName = user.name;
            }
            
            // Generate unique ID for this resume
            resumeId = 'resume_' + Date.now();
            
            renderResume();
        }

        // Render the resume with actual data
        function renderResume() {
            const personal = currentResume.personalInfo || {};
            const education = currentResume.education || [];
            const skills = currentResume.skills || [];
            const experience = currentResume.experience || [];
            const activities = currentResume.activities || [];
            
            const html = `
                <div class="resume-header">
                    <div class="resume-name">${escapeHtml(personal.fullName || 'Your Name')}</div>
                    <div class="resume-title">${escapeHtml(personal.jobTitle || 'Professional')}</div>
                    <div class="resume-contact">
                        <span>📧 ${escapeHtml(personal.email || 'email@example.com')}</span>
                        <span>📞 ${escapeHtml(personal.phone || '+1 234 567 8900')}</span>
                        ${personal.city ? `<span>📍 ${escapeHtml(personal.city)}</span>` : ''}
                        ${personal.linkedin ? `<span>🔗 ${escapeHtml(personal.linkedin)}</span>` : ''}
                    </div>
                </div>

                ${personal.summary ? `
                <div class="resume-section">
                    <div class="resume-section-title">Professional Summary</div>
                    <div class="resume-section-content">${escapeHtml(personal.summary)}</div>
                </div>
                ` : ''}

                ${skills.length > 0 ? `
                <div class="resume-section">
                    <div class="resume-section-title">Skills</div>
                    <div class="skills-list">
                        ${skills.map(skill => `<span class="skill-tag">${escapeHtml(skill)}</span>`).join('')}
                    </div>
                </div>
                ` : ''}

                ${experience.length > 0 ? `
                <div class="resume-section">
                    <div class="resume-section-title">Work Experience</div>
                    ${experience.map(exp => `
                        <div class="experience-item">
                            <div class="item-title">${escapeHtml(exp.jobTitle || exp.title || 'Position')}</div>
                            <div class="item-subtitle">${escapeHtml(exp.company || exp.organization || 'Company')} | ${escapeHtml(exp.year || exp.duration || '')}</div>
                            <div class="item-description">${escapeHtml(exp.description || '')}</div>
                        </div>
                    `).join('')}
                </div>
                ` : ''}

                ${education.length > 0 ? `
                <div class="resume-section">
                    <div class="resume-section-title">Education</div>
                    ${education.map(edu => `
                        <div class="education-item">
                            <div class="item-title">${escapeHtml(edu.degree || edu.title || 'Degree')}</div>
                            <div class="item-subtitle">${escapeHtml(edu.institution || edu.school || 'Institution')} | ${escapeHtml(edu.year || '')}</div>
                            <div class="item-description">${escapeHtml(edu.description || '')}</div>
                        </div>
                    `).join('')}
                </div>
                ` : ''}

                ${activities.length > 0 ? `
                <div class="resume-section">
                    <div class="resume-section-title">Activities & Achievements</div>
                    ${activities.filter(a => a.title).map(act => `
                        <div class="activity-item">
                            <div class="item-title">${escapeHtml(act.title)}</div>
                            ${act.organization ? `<div class="item-subtitle">${escapeHtml(act.organization)}${act.year ? ` | ${escapeHtml(act.year)}` : ''}</div>` : ''}
                            ${act.description ? `<div class="item-description">${escapeHtml(act.description)}</div>` : ''}
                        </div>
                    `).join('')}
                </div>
                ` : ''}
            `;
            
            document.getElementById('resumeContent').innerHTML = html;
        }

        // Escape HTML
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Download as PDF
        function downloadPDF() {
            showToast('Preparing PDF...');
            
            // Get the resume paper element
            const resumePaper = document.getElementById('resumePaper');
            
            // Store original styles
            const originalOverflow = document.body.style.overflow;
            document.body.style.overflow = 'auto';
            
            // In a real implementation, you would use html2pdf.js or similar
            // For demo, we'll simulate PDF download
            setTimeout(() => {
                showToast('PDF generation would happen here. Use html2pdf library in production.', 'info');
            }, 1000);
            
            /* Actual implementation would be:
            html2pdf()
                .set({ margin: 0.5, filename: `${currentResume.personalInfo?.fullName || 'resume'}.pdf` })
                .from(resumePaper)
                .save();
            */
        }

        // Edit resume
        function editResume() {
            // Save current resume data for editing
            localStorage.setItem('resume_to_edit', JSON.stringify(currentResume));
            showToast('Redirecting to editor...');
            setTimeout(() => {
                window.location.href = 'edit_resume.php';
            }, 500);
        }

        // Save resume
        function saveResume() {
            // Get saved resumes or initialize
            let savedResumes = JSON.parse(localStorage.getItem('saved_resumes') || '[]');
            
            // Check if already saved
            const exists = savedResumes.some(r => r.id === resumeId);
            
            if (!exists) {
                const resumeToSave = {
                    id: resumeId,
                    name: currentResume.personalInfo?.fullName || 'Untitled Resume',
                    date: new Date().toISOString(),
                    data: currentResume,
                    preview: currentResume.personalInfo?.jobTitle || 'Professional Resume'
                };
                
                savedResumes.unshift(resumeToSave);
                localStorage.setItem('saved_resumes', JSON.stringify(savedResumes));
                showToast('Resume saved successfully!', 'success');
            } else {
                showToast('This resume is already saved!', 'info');
            }
            
            setTimeout(() => {
                window.location.href = 'my_resumes.php';
            }, 1500);
        }

        // Regenerate resume with AI
        function regenerateResume() {
            showToast('Regenerating with AI...', 'info');
            
            // Simulate AI regeneration
            setTimeout(() => {
                // Add AI-enhanced content
                if (currentResume.personalInfo) {
                    currentResume.personalInfo.summary = 'Results-driven professional with proven track record of success. Dedicated to delivering excellence and driving innovation in fast-paced environments.';
                }
                
                // Enhance skills if needed
                if (currentResume.skills && currentResume.skills.length > 0) {
                    // Skills already exist
                }
                
                renderResume();
                showToast('Resume regenerated successfully!', 'success');
            }, 1500);
        }

        // Show toast notification
        function showToast(message, type = 'default') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Logout
        function handleLogout() {
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadResumeData();
        });
    </script>
</body>
</html>