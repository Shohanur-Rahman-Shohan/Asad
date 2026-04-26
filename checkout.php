<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - AI Resume Maker</title>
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

        /* ========== NAVBAR ========== */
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

        /* ========== MAIN CONTAINER ========== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 32px;
        }

        /* ========== PAGE HEADER ========== */
        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-bottom: 8px;
        }

        .page-header p {
            font-size: 16px;
            color: rgba(255,255,255,0.8);
        }

        /* ========== TWO COLUMN LAYOUT ========== */
        .checkout-layout {
            display: flex;
            gap: 32px;
            align-items: flex-start;
        }

        /* LEFT SIDE - Order Summary */
        .order-summary {
            flex: 1;
            background: white;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .summary-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid #e5e7eb;
        }

        .order-item {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f3f4f6;
        }

        .template-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
        }

        .order-details {
            flex: 1;
        }

        .template-name {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }

        .template-type {
            font-size: 13px;
            color: #6b7280;
        }

        .item-price {
            font-weight: 700;
            color: #1e3a8a;
        }

        /* Pricing Breakdown */
        .pricing-breakdown {
            margin: 20px 0;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            color: #6b7280;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 2px solid #e5e7eb;
            font-size: 18px;
            font-weight: 700;
            color: #111827;
        }

        .total-amount {
            color: #1e3a8a;
            font-size: 24px;
        }

        /* RIGHT SIDE - Payment Form */
        .payment-form {
            flex: 1;
            background: white;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .form-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid #e5e7eb;
        }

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
            padding: 12px 14px;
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .error-message {
            color: #ef4444;
            font-size: 12px;
            margin-top: 6px;
            display: block;
        }

        /* Security Note */
        .security-note {
            background: #f0fdf4;
            border-radius: 12px;
            padding: 14px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #166534;
        }

        .security-note span {
            font-size: 18px;
        }

        /* Payment Button */
        .pay-btn {
            width: 100%;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 12px;
        }

        .pay-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16,185,129,0.3);
        }

        .pay-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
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
        @media (max-width: 900px) {
            .checkout-layout {
                flex-direction: column;
            }
            
            .container {
                padding: 24px 20px;
            }
            
            .page-header h1 {
                font-size: 24px;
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
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>💳 Checkout</h1>
            <p>Complete your purchase securely</p>
        </div>

        <div class="checkout-layout">
            <!-- LEFT SIDE - Order Summary -->
            <div class="order-summary">
                <div class="summary-title">📋 Order Summary</div>
                
                <div class="order-item">
                    <div class="template-icon" id="templateIcon">📄</div>
                    <div class="order-details">
                        <div class="template-name" id="templateName">Loading...</div>
                        <div class="template-type" id="templateType">Resume Template</div>
                    </div>
                    <div class="item-price" id="templatePrice">$0</div>
                </div>

                <div class="pricing-breakdown">
                    <div class="price-row">
                        <span>Subtotal</span>
                        <span id="subtotal">$0</span>
                    </div>
                    <div class="price-row">
                        <span>Tax (0%)</span>
                        <span>$0</span>
                    </div>
                    <div class="total-row">
                        <span>Total</span>
                        <span class="total-amount" id="total">$0</span>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE - Payment Form -->
            <div class="payment-form">
                <div class="form-title">💳 Payment Information</div>
                
                <form id="paymentForm">
                    <div class="form-group">
                        <label>Cardholder Name</label>
                        <input type="text" id="cardName" placeholder="John Doe" autocomplete="cc-name">
                        <span class="error-message" id="cardNameError"></span>
                    </div>
                    
                    <div class="form-group">
                        <label>Card Number</label>
                        <input type="text" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19" autocomplete="cc-number">
                        <span class="error-message" id="cardNumberError"></span>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Expiry Date</label>
                            <input type="text" id="expiryDate" placeholder="MM/YY" maxlength="5" autocomplete="cc-exp">
                            <span class="error-message" id="expiryError"></span>
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="password" id="cvv" placeholder="123" maxlength="4" autocomplete="cc-csc">
                            <span class="error-message" id="cvvError"></span>
                        </div>
                    </div>

                    <!-- Security Note -->
                    <div class="security-note">
                        <span>🔒</span>
                        <div>Your payment is secure and encrypted. We never store your card details.</div>
                    </div>

                    <button type="submit" class="pay-btn" id="payBtn">Pay Now →</button>
                    
                    <a href="template_preview.php" class="back-link">
                        ← Back to Template
                    </a>
                </form>
            </div>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        // Template data
        let templateData = null;
        let templatePrice = 0;

        // Get template from URL or localStorage
        function loadTemplateData() {
            const urlParams = new URLSearchParams(window.location.search);
            const templateId = urlParams.get('template');
            const priceParam = urlParams.get('price');
            
            // Try to get from localStorage
            const selectedTemplate = localStorage.getItem('selected_template');
            
            if (selectedTemplate) {
                templateData = JSON.parse(selectedTemplate);
                templatePrice = templateData.price || parseFloat(priceParam) || 0;
            } else if (templateId) {
                // Mock template data
                const templates = {
                    1: { name: "Modern Professional", type: "Resume", price: 0 },
                    2: { name: "Creative Designer", type: "Resume", price: 8 },
                    3: { name: "Executive Suite", type: "CV", price: 12 },
                    5: { name: "Tech Lead", type: "Resume", price: 10 }
                };
                templateData = templates[templateId] || { name: "Premium Template", type: "Resume", price: parseFloat(priceParam) || 5 };
                templatePrice = templateData.price;
            } else {
                templateData = { name: "Premium Template", type: "Resume", price: 5 };
                templatePrice = 5;
            }
            
            updateOrderSummary();
        }

        // Update order summary
        function updateOrderSummary() {
            document.getElementById('templateName').textContent = templateData.name;
            document.getElementById('templateType').textContent = `${templateData.type} Template`;
            document.getElementById('templatePrice').textContent = `$${templatePrice.toFixed(2)}`;
            document.getElementById('subtotal').textContent = `$${templatePrice.toFixed(2)}`;
            document.getElementById('total').textContent = `$${templatePrice.toFixed(2)}`;
            
            // Set icon based on template type
            if (templateData.name.toLowerCase().includes('creative')) {
                document.getElementById('templateIcon').textContent = '🎨';
            } else if (templateData.name.toLowerCase().includes('executive')) {
                document.getElementById('templateIcon').textContent = '👔';
            } else if (templateData.name.toLowerCase().includes('tech')) {
                document.getElementById('templateIcon').textContent = '💻';
            } else {
                document.getElementById('templateIcon').textContent = '📄';
            }
        }

        // Format card number with spaces
        function formatCardNumber(value) {
            const v = value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            const matches = v.match(/\d{4,16}/g);
            const match = matches && matches[0] || '';
            const parts = [];
            for (let i = 0, len = match.length; i < len; i += 4) {
                parts.push(match.substring(i, i + 4));
            }
            if (parts.length) {
                return parts.join(' ');
            } else {
                return value;
            }
        }

        // Format expiry date
        function formatExpiry(value) {
            const v = value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            if (v.length >= 2) {
                return v.substring(0, 2) + (v.length > 2 ? '/' + v.substring(2, 4) : '');
            }
            return v;
        }

        // Validate form
        function validateForm() {
            let isValid = true;
            
            // Clear previous errors
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            document.querySelectorAll('input').forEach(el => el.classList.remove('error'));
            
            // Cardholder Name
            const cardName = document.getElementById('cardName').value.trim();
            if (!cardName) {
                document.getElementById('cardNameError').textContent = 'Cardholder name is required';
                document.getElementById('cardName').classList.add('error');
                isValid = false;
            } else if (cardName.length < 3) {
                document.getElementById('cardNameError').textContent = 'Enter a valid name';
                document.getElementById('cardName').classList.add('error');
                isValid = false;
            }
            
            // Card Number
            const cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
            if (!cardNumber) {
                document.getElementById('cardNumberError').textContent = 'Card number is required';
                document.getElementById('cardNumber').classList.add('error');
                isValid = false;
            } else if (!/^\d{15,16}$/.test(cardNumber)) {
                document.getElementById('cardNumberError').textContent = 'Enter a valid 15-16 digit card number';
                document.getElementById('cardNumber').classList.add('error');
                isValid = false;
            }
            
            // Expiry Date
            const expiry = document.getElementById('expiryDate').value;
            if (!expiry) {
                document.getElementById('expiryError').textContent = 'Expiry date is required';
                document.getElementById('expiryDate').classList.add('error');
                isValid = false;
            } else if (!/^(0[1-9]|1[0-2])\/\d{2}$/.test(expiry)) {
                document.getElementById('expiryError').textContent = 'Use format MM/YY';
                document.getElementById('expiryDate').classList.add('error');
                isValid = false;
            } else {
                // Check if card is expired
                const [month, year] = expiry.split('/');
                const currentYear = new Date().getFullYear() % 100;
                const currentMonth = new Date().getMonth() + 1;
                const expYear = parseInt(year);
                const expMonth = parseInt(month);
                
                if (expYear < currentYear || (expYear === currentYear && expMonth < currentMonth)) {
                    document.getElementById('expiryError').textContent = 'Card has expired';
                    document.getElementById('expiryDate').classList.add('error');
                    isValid = false;
                }
            }
            
            // CVV
            const cvv = document.getElementById('cvv').value;
            if (!cvv) {
                document.getElementById('cvvError').textContent = 'CVV is required';
                document.getElementById('cvv').classList.add('error');
                isValid = false;
            } else if (!/^\d{3,4}$/.test(cvv)) {
                document.getElementById('cvvError').textContent = 'Enter a valid 3-4 digit CVV';
                document.getElementById('cvv').classList.add('error');
                isValid = false;
            }
            
            return isValid;
        }

        // Process payment
        function processPayment(event) {
            event.preventDefault();
            
            if (!validateForm()) {
                showToast('Please fix the errors above', 'error');
                return;
            }
            
            const payBtn = document.getElementById('payBtn');
            payBtn.disabled = true;
            payBtn.textContent = 'Processing... 💳';
            
            // Simulate payment processing
            setTimeout(() => {
                // In production, this would be an actual payment API call
                const success = Math.random() > 0.1; // 90% success rate for demo
                
                if (success) {
                    // Payment successful
                    // Store that template was purchased
                    const purchasedTemplates = JSON.parse(localStorage.getItem('purchased_templates') || '[]');
                    purchasedTemplates.push({
                        templateId: templateData.id || Date.now(),
                        templateName: templateData.name,
                        price: templatePrice,
                        purchasedAt: new Date().toISOString()
                    });
                    localStorage.setItem('purchased_templates', JSON.stringify(purchasedTemplates));
                    
                    // Store payment success info
                    localStorage.setItem('last_payment', JSON.stringify({
                        success: true,
                        template: templateData,
                        amount: templatePrice,
                        date: new Date().toISOString()
                    }));
                    
                    showToast('Payment successful! Redirecting...', 'success');
                    
                    setTimeout(() => {
                        window.location.href = 'payment_success.php';
                    }, 1500);
                } else {
                    // Payment failed
                    localStorage.setItem('last_payment', JSON.stringify({
                        success: false,
                        template: templateData,
                        amount: templatePrice,
                        error: 'Payment processing failed'
                    }));
                    
                    showToast('Payment failed. Please try again.', 'error');
                    
                    setTimeout(() => {
                        window.location.href = 'payment_failed.php';
                    }, 1500);
                }
                
                payBtn.disabled = false;
                payBtn.textContent = 'Pay Now →';
            }, 2000);
        }

        // Input formatting
        function setupInputFormatting() {
            const cardNumberInput = document.getElementById('cardNumber');
            cardNumberInput.addEventListener('input', (e) => {
                e.target.value = formatCardNumber(e.target.value);
            });
            
            const expiryInput = document.getElementById('expiryDate');
            expiryInput.addEventListener('input', (e) => {
                e.target.value = formatExpiry(e.target.value);
            });
            
            const cvvInput = document.getElementById('cvv');
            cvvInput.addEventListener('input', (e) => {
                e.target.value = e.target.value.replace(/[^0-9]/g, '').slice(0, 4);
            });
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
            loadTemplateData();
            setupInputFormatting();
            document.getElementById('paymentForm').addEventListener('submit', processPayment);
        });
    </script>
</body>
</html>