<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activities & Achievements - AI Resume Maker</title>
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

        /* ========== ACTIVITIES SECTION ========== */
        .activities-container {
            display: flex;
            flex-direction: column;
            gap: 24px;
            margin-bottom: 24px;
        }

        .activity-card {
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            position: relative;
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }

        .activity-card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #1e3a8a;
        }

        .remove-card {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            font-size: 20px;
            padding: 4px 8px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .remove-card:hover {
            background-color: #fee2e2;
            transform: scale(1.1);
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 18px;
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
        .form-group textarea:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30,58,138,0.1);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #d1d5db;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Add More Button */
        .add-more-btn {
            width: 100%;
            background-color: #f3f4f6;
            color: #1e3a8a;
            padding: 14px;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 24px;
            font-family: 'Inter', sans-serif;
        }

        .add-more-btn:hover {
            background-color: #e5e7eb;
            border-color: #1e3a8a;
            transform: translateY(-2px);
        }

        /* Helper Text */
        .helper-text {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #92400e;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .helper-text span {
            font-size: 18px;
        }

        /* Empty State */
        .empty-activities {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
            border: 2px dashed #e5e7eb;
            margin-bottom: 24px;
        }

        .empty-activities .icon {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .empty-activities h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #374151;
        }

        .empty-activities p {
            font-size: 14px;
            color: #9ca3af;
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
            
            .activity-card {
                padding: 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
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
            <h1>Step 5: Activities & Achievements</h1>
            <p>Add extra details to strengthen your resume (optional)</p>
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
                <div class="step completed">
                    <div class="step-circle">✓</div>
                    <div class="step-label">Skills</div>
                </div>
                <div class="step completed">
                    <div class="step-circle">✓</div>
                    <div class="step-label">Experience</div>
                </div>
                <div class="step active">
                    <div class="step-circle">5</div>
                    <div class="step-label">Activities</div>
                </div>
                <div class="step">
                    <div class="step-circle">6</div>
                    <div class="step-label">Generate</div>
                </div>
            </div>
        </div>

        <!-- HELPER TEXT -->
        <div class="helper-text">
            <span>💡</span>
            <div>You can skip this section if you don't have additional activities. This step is completely optional!</div>
        </div>

        <!-- ACTIVITIES CONTAINER -->
        <div id="activitiesContainer" class="activities-container">
            <!-- Activities will be dynamically added here -->
        </div>

        <!-- EMPTY STATE (shown when no activities) -->
        <div id="emptyState" class="empty-activities">
            <div class="icon">🌟</div>
            <h3>No activities added yet</h3>
            <p>Add extracurricular activities, achievements, certifications, or volunteer work</p>
        </div>

        <!-- ADD MORE BUTTON -->
        <button type="button" class="add-more-btn" onclick="addActivity()">
            ➕ Add Another Activity
        </button>

        <!-- BUTTONS -->
        <div class="form-actions">
            <button type="button" class="btn-secondary" onclick="goBack()">← Back</button>
            <button type="button" class="btn-primary" onclick="goNext()">Generate Resume →</button>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <p>© 2026 AI Resume Maker. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Activities array
        let activities = [];
        let nextId = 1;

        // DOM Elements
        const activitiesContainer = document.getElementById('activitiesContainer');
        const emptyState = document.getElementById('emptyState');

        // Activity Types with examples
        const activityTypes = {
            'Volunteer': 'e.g., Helped organize community events',
            'Certification': 'e.g., Google Data Analytics Professional Certificate',
            'Achievement': 'e.g., Won hackathon competition',
            'Leadership': 'e.g., President of Student Council',
            'Sports': 'e.g., Captain of university basketball team',
            'Other': 'e.g., Any other relevant activity'
        };

        // Load saved activities from localStorage
        function loadSavedActivities() {
            const savedActivities = localStorage.getItem('activities_list');
            if (savedActivities) {
                activities = JSON.parse(savedActivities);
                if (activities.length > 0) {
                    nextId = Math.max(...activities.map(a => a.id)) + 1;
                }
                renderActivities();
            } else {
                // Add one empty activity as default
                addActivity();
            }
        }

        // Save activities to localStorage
        function saveActivities() {
            localStorage.setItem('activities_list', JSON.stringify(activities));
        }

        // Render all activities
        function renderActivities() {
            activitiesContainer.innerHTML = '';
            
            if (activities.length === 0) {
                emptyState.style.display = 'block';
                return;
            }
            
            emptyState.style.display = 'none';
            
            activities.forEach(activity => {
                const card = createActivityCard(activity);
                activitiesContainer.appendChild(card);
            });
            
            saveActivities();
        }

        // Create HTML for a single activity card
        function createActivityCard(activity) {
            const card = document.createElement('div');
            card.className = 'activity-card';
            card.id = `activity-${activity.id}`;
            
            card.innerHTML = `
                <div class="card-header">
                    <div class="card-title">📌 Activity #${getActivityIndex(activity.id)}</div>
                    <button type="button" class="remove-card" onclick="removeActivity(${activity.id})" title="Remove activity">🗑️</button>
                </div>
                
                <div class="form-group">
                    <label>Title / Activity Name *</label>
                    <input type="text" 
                           id="title-${activity.id}" 
                           value="${escapeHtml(activity.title || '')}"
                           placeholder="e.g., Volunteer at Red Cross, Leadership Workshop, Coding Competition"
                           onchange="updateActivity(${activity.id}, 'title', this.value)">
                </div>
                
                <div class="form-group">
                    <label>Organization / Event Name</label>
                    <input type="text" 
                           id="organization-${activity.id}" 
                           value="${escapeHtml(activity.organization || '')}"
                           placeholder="e.g., Red Cross, Google, University Club"
                           onchange="updateActivity(${activity.id}, 'organization', this.value)">
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="description-${activity.id}" 
                              rows="3"
                              placeholder="Describe your role, achievements, and impact..."
                              onchange="updateActivity(${activity.id}, 'description', this.value)">${escapeHtml(activity.description || '')}</textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Year / Duration <span class="optional">(Optional)</span></label>
                        <input type="text" 
                               id="year-${activity.id}" 
                               value="${escapeHtml(activity.year || '')}"
                               placeholder="e.g., 2023, 2022-2024"
                               onchange="updateActivity(${activity.id}, 'year', this.value)">
                    </div>
                    <div class="form-group">
                        <label>Activity Type <span class="optional">(Optional)</span></label>
                        <select id="type-${activity.id}" onchange="updateActivity(${activity.id}, 'type', this.value)">
                            <option value="">Select type</option>
                            <option value="Volunteer" ${activity.type === 'Volunteer' ? 'selected' : ''}>🤝 Volunteer</option>
                            <option value="Certification" ${activity.type === 'Certification' ? 'selected' : ''}>📜 Certification</option>
                            <option value="Achievement" ${activity.type === 'Achievement' ? 'selected' : ''}>🏆 Achievement</option>
                            <option value="Leadership" ${activity.type === 'Leadership' ? 'selected' : ''}>👥 Leadership</option>
                            <option value="Sports" ${activity.type === 'Sports' ? 'selected' : ''}>⚽ Sports</option>
                            <option value="Other" ${activity.type === 'Other' ? 'selected' : ''}>✨ Other</option>
                        </select>
                    </div>
                </div>
            `;
            
            return card;
        }

        // Get display index for activity
        function getActivityIndex(id) {
            const index = activities.findIndex(a => a.id === id);
            return index + 1;
        }

        // Add new activity
        function addActivity() {
            const newActivity = {
                id: nextId++,
                title: '',
                organization: '',
                description: '',
                year: '',
                type: ''
            };
            
            activities.push(newActivity);
            renderActivities();
            saveActivities();
            
            // Scroll to new activity
            setTimeout(() => {
                const newCard = document.getElementById(`activity-${newActivity.id}`);
                if (newCard) {
                    newCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }, 100);
        }

        // Remove activity
        function removeActivity(id) {
            if (activities.length === 1) {
                if (confirm('This is your last activity. Remove it anyway? You can always add more later.')) {
                    activities = [];
                    renderActivities();
                    saveActivities();
                }
            } else {
                if (confirm('Remove this activity?')) {
                    activities = activities.filter(a => a.id !== id);
                    renderActivities();
                    saveActivities();
                }
            }
        }

        // Update activity field
        function updateActivity(id, field, value) {
            const activity = activities.find(a => a.id === id);
            if (activity) {
                activity[field] = value;
                saveActivities();
            }
        }

        // Escape HTML
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Navigation functions
        function goBack() {
            saveActivities();
            window.location.href = 'experience.php';
        }

        function goNext() {
            // Save current data
            saveActivities();
            
            // Show summary of what's being sent (optional)
            const hasActivities = activities.some(a => a.title && a.title.trim());
            if (hasActivities) {
                console.log('Activities saved:', activities.filter(a => a.title));
            }
            
            // Proceed to template selection
            window.location.href = 'template_list.php';
        }

        function handleLogout() {
            saveActivities();
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadSavedActivities();
        });
    </script>
</body>
</html>