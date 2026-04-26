<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template - My Perfect CV</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #fff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #eee;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #1e3a8a;
            margin-left: auto;
        }

        nav ul {
            display: flex;
            gap: 20px;
        }

        nav ul li {
            display: inline;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 5px;
        }

        nav ul li a:hover {
            background: #e91e63;
            color: white;
        }

        .template-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            padding: 30px;
            justify-content: center;
        }

        .template-card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 280px;
            text-align: center;
        }

        .template-card img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .template-card h3 {
            margin-top: 15px;
            color: #333;
        }

        .template-card p {
            margin-top: 10px;
            color: #555;
        }

        .template-card .price {
            margin-top: 10px;
            font-size: 18px;
            font-weight: bold;
        }

        .template-card .price.free {
            color: green;
        }

        .template-card .price.paid {
            color: red;
        }

        .cta-btn {
            background-color: #1e3a8a;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 15px;
        }

        .cta-btn:hover {
            background-color: #e91e63;
        }

        footer {
            background-color: #1e3a8a;
            color: white;
            padding: 20px 0;
            text-align: center;
            margin-top: auto;
        }

        /* Back Button Style (Left Side) */
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px; 
            background-color: transparent;
            border: none;
            font-size: 18px;
            color: #1e3a8a;
            cursor: pointer;
        }

        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- Back Button (Arrow style) -->
    <button onclick="backButtonRedirect()" class="back-btn">
        ← Back to Previous Page
    </button>

    <!-- Header Section -->
    <header>
        <div class="logo">myperfectCV</div>
    </header>

    <!-- Template Display Section -->
    <section class="template-container">
        <!-- Template 1 (Free) -->
        <div class="template-card">
            <img src="template1.jpg" alt="Template 1">
            <h3>Samira Alcaraz - Mechanical Engineer</h3>
            <p>Professional Resume</p>
            <p class="price free">Free</p>
            <button class="cta-btn" onclick="goToTemplatePage('template1')">Use this Template</button>
        </div>

        <!-- Template 2 (Paid) -->
        <div class="template-card">
            <img src="template2.jpg" alt="Template 2">
            <h3>Emma Ahearn - Chemist</h3>
            <p>Scientific Resume</p>
            <p class="price paid">$9.99</p>
            <button class="cta-btn" onclick="goToTemplatePage('template2')">Buy this Template</button>
        </div>

        <!-- Template 3 (Free) -->
        <div class="template-card">
            <img src="template3.jpg" alt="Template 3">
            <h3>Morgan Maxwell - Accountant</h3>
            <p>Professional Resume</p>
            <p class="price free">Free</p>
            <button class="cta-btn" onclick="goToTemplatePage('template3')">Use this Template</button>
        </div>

        <!-- Template 4 (Paid) -->
        <div class="template-card">
            <img src="template4.jpg" alt="Template 4">
            <h3>Laurice Moretti - System Designer</h3>
            <p>Tech Resume</p>
            <p class="price paid">$12.99</p>
            <button class="cta-btn" onclick="goToTemplatePage('template4')">Buy this Template</button>
        </div>
    </section>

    <!-- Footer Section -->
    <footer>
        <p>© 2026 My Perfect CV. All Rights Reserved.</p>
    </footer>

    <script>
        // Function to redirect user to the selected template page
        function goToTemplatePage(template) {
            if (template === 'template1') {
                window.location.href = "start_resume.php"; // Redirect to start editing this template
            } else if (template === 'template2') {
                window.location.href = "start_resume.php"; // Redirect to start editing this template
            } else if (template === 'template3') {
                window.location.href = "start_resume.php"; // Redirect to start editing this template
            } else if (template === 'template4') {
                window.location.href = "start_resume.php"; // Redirect to start editing this template
            }
        }

        // Check if user is logged in or not for back button redirect
        const isLoggedIn = false; // Replace with actual check (e.g., session or token check)

        function backButtonRedirect() {
            if (isLoggedIn) {
                window.location.href = "user_profile.php"; // Go to user profile if logged in
            } else {
                window.location.href = "home.php"; // Go to home page if not logged in
            }
        }
    </script>

</body>
</html>