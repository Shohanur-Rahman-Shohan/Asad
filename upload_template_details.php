<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template Details - AI Resume Maker</title>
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

        /* ========== FORM CARD ========== */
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
            font-weight: 700;
            color: #111827;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title .icon {
            font-size: 22px;
        }

        /* Form Groups */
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

        .form-group label .required {
            color: #ef4444;
        }

        .form-group label .optional {
            color: #9ca3af;
            font-weight: 400;
            font-size: 12px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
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
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30,58,138,0.1);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #d1d5db;
        }

        /* File Upload Area */
        .file-upload-area {
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 32px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #fafafa;
        }

        .file-upload-area:hover {
            border-color: #1e3a8a;
            background: #f3f4f6;
        }

        .file-upload-area.drag-over {
            border-color: #1e3a8a;
            background: #eff6ff;
        }

        .upload-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }

        .upload-text {
            font-size: 14px;
            color: #6b7280;
        }

        .upload-text strong {
            color: #1e3a8a;
        }

        .file-name {
            margin-top: 12px;
            font-size: 13px;
            color: #10b981;
            display: none;
        }

        .file-name.show {
            display: block;
        }

        #templateFile {
            display: none;
        }

        /* Image Preview */
        .image-preview-area {
            margin-top: 16px;
            border-radius: 12px;
            overflow: hidden;
            display: none;
        }

        .image-preview-area.show {
            display: block;
        }

        .preview-image {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 12px;
        }

        /* Pricing Options */
        .pricing-options {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .pricing-option {
            flex: 1;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }

        .pricing-option:hover {
            border-color: #1e3a8a;
            background: #f3f4f6;
        }

        .pricing-option.selected {
            border-color: #1e3a8a;
            background: #eff6ff;
        }

        .pricing-option input {
            display: none;
        }

        .option-emoji {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .option-title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .option-desc {
            font-size: 12px;
            color: #6b7280;
        }

        .price-input-container {
            display: none;
            margin-top: 16px;
            padding: 16px;
            background: #f9fafb;
            border-radius: 12px;
        }

        .price-input-container.show {
            display: block;
        }

        .price-input-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .currency {
            font-size: 20px;
            font-weight: 600;
            color: #1e3a8a;
        }

        .price-input {
            flex: 1;
            padding: 10px;
            font-size: 16px;
        }

        /* Important Note */
        .info-note {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 14px 18px;
            border-radius: 12px;
            margin: 20px 0;
            font-size: 13px;
            color: #92400e;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-note span {
            font-size: 18px;
        }

        /* Action Buttons */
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

        .btn-primary:disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
            transform: none;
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

        /* Toast */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #1f2937;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .toast.show {
            transform: translateX(0);
        }

        /* Responsive */
        @media (max-width: 640px) {
            .container {
                padding: 24px 20px;
            }
            
            .form-card {
                padding: 20px;
            }
            
            .pricing-options {
                flex-direction: column;
                gap: 12px;
            }
            
            .form-actions {
                flex-direction: column;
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

    <div class="container">
        <div class="page-header">
            <h1>📤 Template Details</h1>
            <p>Upload and configure your template for the marketplace</p>
        </div>

        <form id="uploadForm">
            <div class="form-card">
                <!-- 1. Template Basic Info -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="icon">📝</span>
                        <span>Template Information</span>
                    </div>
                    
                    <div class="form-group">
                        <label>Template Name <span class="required">*</span></label>
                        <input type="text" id="templateName" placeholder="e.g., Modern Professional, Creative Designer" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Short Description <span class="required">*</span></label>
                        <textarea id="description" rows="3" placeholder="Describe your template. What makes it special? Who is it for?" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Category <span class="required">*</span></label>
                        <select id="category" required>
                            <option value="">Select a category</option>
                            <option value="professional">Professional / Corporate</option>
                            <option value="creative">Creative / Artistic</option>
                            <option value="executive">Executive / Leadership</option>
                            <option value="minimalist">Minimalist / Clean</option>
                            <option value="tech">Technology / IT</option>
                            <option value="academic">Academic / Research</option>
                        </select>
                    </div>
                </div>

                <!-- 2. Upload File -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="icon">📁</span>
                        <span>Upload Files</span>
                    </div>
                    
                    <div class="form-group">
                        <label>Template File <span class="required">*</span></label>
                        <div class="file-upload-area" id="fileUploadArea">
                            <div class="upload-icon">📄</div>
                            <div class="upload-text">
                                <strong>Click to upload</strong> or drag and drop<br>
                                <span style="font-size: 12px;">HTML, DOCX, PDF (Max 10MB)</span>
                            </div>
                            <div class="file-name" id="fileName"></div>
                        </div>
                        <input type="file" id="templateFile" accept=".html,.htm,.docx,.pdf">
                    </div>
                    
                    <div class="form-group">
                        <label>Preview Image <span class="optional">(Optional - Recommended)</span></label>
                        <div class="file-upload-area" id="imageUploadArea">
                            <div class="upload-icon">🖼️</div>
                            <div class="upload-text">
                                <strong>Click to upload</strong> preview image<br>
                                <span style="font-size: 12px;">JPG, PNG (Recommended: 800x1000px)</span>
                            </div>
                            <div class="file-name" id="imageFileName"></div>
                        </div>
                        <input type="file" id="previewImage" accept="image/jpeg,image/png,image/jpg">
                        <div class="image-preview-area" id="imagePreviewArea">
                            <img class="preview-image" id="imagePreview" alt="Preview">
                        </div>
                    </div>
                </div>

                <!-- 3. Pricing Section -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="icon">💰</span>
                        <span>Pricing</span>
                    </div>
                    
                    <div class="pricing-options">
                        <div class="pricing-option" data-price="free" onclick="selectPricing('free')">
                            <input type="radio" name="pricing" value="free" id="freeRadio">
                            <div class="option-emoji">🆓</div>
                            <div class="option-title">Free Template</div>
                            <div class="option-desc">Available to all users instantly</div>
                        </div>
                        <div class="pricing-option" data-price="paid" onclick="selectPricing('paid')">
                            <input type="radio" name="pricing" value="paid" id="paidRadio">
                            <div class="option-emoji">💎</div>
                            <div class="option-title">Paid Template</div>
                            <div class="option-desc">Earn money from sales</div>
                        </div>
                    </div>
                    
                    <div class="price-input-container" id="priceContainer">
                        <label>Price (USD)</label>
                        <div class="price-input-wrapper">
                            <span class="currency">$</span>
                            <input type="number" id="price" class="price-input" placeholder="5.00" step="0.01" min="1" max="100">
                            <span class="currency">USD</span>
                        </div>
                        <div style="font-size: 12px; color: #6b7280; margin-top: 8px;">
                            You earn 80% of each sale ($<span id="earningsPreview">0</span> per sale)
                        </div>
                    </div>
                    
                    <!-- Important Note -->
                    <div class="info-note">
                        <span>⚠️</span>
                        <div>
                            <strong>Important:</strong> Paid templates will require admin approval before publishing. 
                            The review process typically takes 2-3 business days.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="form-actions">
                <button type="button" class="btn-secondary" onclick="goBack()">← Back</button>
                <button type="submit" class="btn-primary" id="submitBtn">Submit Template →</button>
            </div>
        </form>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        // State
        let selectedFile = null;
        let selectedImage = null;
        let selectedPricing = 'free';
        let currentUser = null;

        // Load user data
        function loadUser() {
            const user = localStorage.getItem('user');
            if (user) {
                currentUser = JSON.parse(user);
            } else {
                showToast('Please login to upload templates', 'error');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1500);
            }
        }

        // Select pricing option
        function selectPricing(type) {
            selectedPricing = type;
            
            // Update UI
            const freeOption = document.querySelector('[data-price="free"]');
            const paidOption = document.querySelector('[data-price="paid"]');
            
            if (type === 'free') {
                freeOption.classList.add('selected');
                paidOption.classList.remove('selected');
                document.getElementById('freeRadio').checked = true;
                document.getElementById('priceContainer').classList.remove('show');
            } else {
                paidOption.classList.add('selected');
                freeOption.classList.remove('selected');
                document.getElementById('paidRadio').checked = true;
                document.getElementById('priceContainer').classList.add('show');
            }
            
            // Update earnings preview
            updateEarningsPreview();
        }

        // Update earnings preview
        function updateEarningsPreview() {
            const price = parseFloat(document.getElementById('price').value) || 0;
            const earnings = price * 0.8;
            document.getElementById('earningsPreview').textContent = earnings.toFixed(2);
        }

        // File upload handling
        function setupFileUpload() {
            const fileArea = document.getElementById('fileUploadArea');
            const fileInput = document.getElementById('templateFile');
            const fileNameSpan = document.getElementById('fileName');
            
            fileArea.addEventListener('click', () => fileInput.click());
            fileArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                fileArea.classList.add('drag-over');
            });
            fileArea.addEventListener('dragleave', () => {
                fileArea.classList.remove('drag-over');
            });
            fileArea.addEventListener('drop', (e) => {
                e.preventDefault();
                fileArea.classList.remove('drag-over');
                const files = e.dataTransfer.files;
                if (files.length) {
                    handleFileSelect(files[0], fileInput, fileNameSpan);
                }
            });
            
            fileInput.addEventListener('change', (e) => {
                if (e.target.files.length) {
                    handleFileSelect(e.target.files[0], fileInput, fileNameSpan);
                }
            });
        }

        // Image upload handling
        function setupImageUpload() {
            const imageArea = document.getElementById('imageUploadArea');
            const imageInput = document.getElementById('previewImage');
            const imageFileNameSpan = document.getElementById('imageFileName');
            const previewArea = document.getElementById('imagePreviewArea');
            const previewImg = document.getElementById('imagePreview');
            
            imageArea.addEventListener('click', () => imageInput.click());
            imageArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                imageArea.classList.add('drag-over');
            });
            imageArea.addEventListener('dragleave', () => {
                imageArea.classList.remove('drag-over');
            });
            imageArea.addEventListener('drop', (e) => {
                e.preventDefault();
                imageArea.classList.remove('drag-over');
                const files = e.dataTransfer.files;
                if (files.length && files[0].type.startsWith('image/')) {
                    handleImageSelect(files[0], imageInput, imageFileNameSpan, previewArea, previewImg);
                }
            });
            
            imageInput.addEventListener('change', (e) => {
                if (e.target.files.length) {
                    handleImageSelect(e.target.files[0], imageInput, imageFileNameSpan, previewArea, previewImg);
                }
            });
        }

        function handleFileSelect(file, input, fileNameSpan) {
            const validTypes = ['text/html', 'application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            const maxSize = 10 * 1024 * 1024; // 10MB
            
            if (!validTypes.includes(file.type) && !file.name.endsWith('.html') && !file.name.endsWith('.docx') && !file.name.endsWith('.pdf')) {
                showToast('Please upload HTML, DOCX, or PDF files only', 'error');
                return;
            }
            
            if (file.size > maxSize) {
                showToast('File size must be less than 10MB', 'error');
                return;
            }
            
            selectedFile = file;
            fileNameSpan.textContent = `✓ ${file.name}`;
            fileNameSpan.classList.add('show');
            showToast(`File "${file.name}" selected`, 'success');
        }

        function handleImageSelect(file, input, fileNameSpan, previewArea, previewImg) {
            if (!file.type.startsWith('image/')) {
                showToast('Please upload an image file', 'error');
                return;
            }
            
            selectedImage = file;
            fileNameSpan.textContent = `✓ ${file.name}`;
            fileNameSpan.classList.add('show');
            
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewArea.classList.add('show');
            };
            reader.readAsDataURL(file);
            
            showToast(`Image "${file.name}" selected`, 'success');
        }

        // Validate form
        function validateForm() {
            const templateName = document.getElementById('templateName').value.trim();
            const description = document.getElementById('description').value.trim();
            const category = document.getElementById('category').value;
            
            if (!templateName) {
                showToast('Please enter a template name', 'error');
                return false;
            }
            
            if (!description) {
                showToast('Please enter a template description', 'error');
                return false;
            }
            
            if (!category) {
                showToast('Please select a category', 'error');
                return false;
            }
            
            if (!selectedFile) {
                showToast('Please upload your template file', 'error');
                return false;
            }
            
            if (selectedPricing === 'paid') {
                const price = parseFloat(document.getElementById('price').value);
                if (!price || price < 1) {
                    showToast('Please enter a valid price (minimum $1)', 'error');
                    return false;
                }
                if (price > 100) {
                    showToast('Maximum price is $100', 'error');
                    return false;
                }
            }
            
            return true;
        }

        // Handle form submission
        function handleSubmit(e) {
            e.preventDefault();
            
            if (!validateForm()) {
                return;
            }
            
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
            
            // Create template object
            const templateData = {
                id: 'template_' + Date.now(),
                name: document.getElementById('templateName').value.trim(),
                description: document.getElementById('description').value.trim(),
                category: document.getElementById('category').value,
                isFree: selectedPricing === 'free',
                price: selectedPricing === 'paid' ? parseFloat(document.getElementById('price').value) : 0,
                fileName: selectedFile ? selectedFile.name : null,
                hasPreviewImage: !!selectedImage,
                uploader: {
                    id: currentUser?.email || 'unknown',
                    name: currentUser?.name || 'User'
                },
                status: 'pending', // pending, approved, rejected
                submittedAt: new Date().toISOString(),
                salesCount: 0,
                earnings: 0
            };
            
            // Save to pending templates
            let pendingTemplates = JSON.parse(localStorage.getItem('pending_templates') || '[]');
            pendingTemplates.push(templateData);
            localStorage.setItem('pending_templates', JSON.stringify(pendingTemplates));
            
            // Also save to user's uploaded templates
            let userTemplates = JSON.parse(localStorage.getItem('user_uploaded_templates') || '[]');
            userTemplates.push({
                ...templateData,
                status: 'pending'
            });
            localStorage.setItem('user_uploaded_templates', JSON.stringify(userTemplates));
            
            showToast('Template submitted for review!', 'success');
            
            setTimeout(() => {
                window.location.href = 'upload_status.php';
            }, 1500);
        }

        function goBack() {
            window.location.href = 'upload_template.php';
        }

        function handleLogout() {
            localStorage.removeItem('user');
            window.location.href = 'home.php';
        }

        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadUser();
            setupFileUpload();
            setupImageUpload();
            selectPricing('free');
            
            document.getElementById('uploadForm').addEventListener('submit', handleSubmit);
            document.getElementById('price').addEventListener('input', updateEarningsPreview);
        });
    </script>
</body>
</html>