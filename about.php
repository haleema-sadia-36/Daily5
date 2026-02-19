<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <title>About Us - DAILY5</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        :root {
            --primary-blue: #0066cc;
            --primary-pink: #c2185b;
            --dark-blue: #004080;
            --light-gray: #f5f5f5;
        }

        /* HEADER */
        header {
            background: #fff;
            padding: 15px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            letter-spacing: 2px;
        }

        .logo span {
            color: var(--primary-pink);
        }

        nav {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: #666;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: color 0.3s;
        }

        nav a:hover, nav a.active {
            color: var(--primary-blue);
        }

        nav a.btn-login {
            background: var(--primary-blue);
            color: #fff;
            padding: 8px 20px;
            border-radius: 3px;
        }

        /* PAGE HEADER */
        .page-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: #fff;
            padding: 80px 20px 60px;
            text-align: center;
        }

        .page-header h1 {
            font-size: 42px;
            margin-bottom: 15px;
            font-weight: normal;
            letter-spacing: 2px;
        }

        .page-header p {
            font-size: 16px;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }

        /* CONTENT SECTION */
        .content-section {
            max-width: 1000px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .content-section h2 {
            font-size: 28px;
            margin-bottom: 20px;
            color: var(--primary-blue);
        }

        .content-section p {
            font-size: 15px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .mission-box {
            background: var(--light-gray);
            padding: 40px;
            border-radius: 5px;
            margin: 40px 0;
            border-left: 5px solid var(--primary-pink);
        }

        .mission-box h3 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #333;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }

        .value-card {
            background: #fff;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .value-icon {
            width: 70px;
            height: 70px;
            background: var(--primary-blue);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 30px;
        }

        .value-card h4 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #333;
        }

        .value-card p {
            font-size: 14px;
            color: #666;
        }

        /* FOOTER */
        footer {
            background: #1a1a1a;
            color: #999;
            padding: 40px 20px 20px;
            text-align: center;
            margin-top: 80px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .footer-links a {
            color: #999;
            text-decoration: none;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #fff;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .social-icons a {
            width: 35px;
            height: 35px;
            background: #333;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background 0.3s;
        }

        .social-icons a:hover {
            background: #555;
        }

        .copyright {
            font-size: 11px;
            color: #666;
            margin-top: 20px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }

            nav {
                flex-direction: column;
                gap: 10px;
            }

            .page-header h1 {
                font-size: 32px;
            }

            .values-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include "header.php"; ?>

<!-- PAGE HEADER -->
<section class="page-header">
    <h1>About DAILY5</h1>
    <p>Helping people live healthier, happier lives through simple daily exercise challenges</p>
</section>

<!-- CONTENT -->
<section class="content-section">
    <div class="container">
        <h2>Our Story</h2>
        <p>DAILY5 was founded on a simple belief: everyone deserves to be healthy, and it doesn't have to be complicated or time-consuming. We understand that modern life is busy, and finding time for exercise can be challenging.</p>
        
        <p>That's why we created DAILY5 – a program designed to fit seamlessly into your daily routine. Just 5 minutes a day can make a significant difference in your health and wellbeing.</p>

        <div class="mission-box">
            <h3>Our Mission</h3>
            <p>To make daily exercise accessible, achievable, and enjoyable for everyone, regardless of age, fitness level, or lifestyle. We believe that small, consistent actions lead to transformative results.</p>
        </div>

        <h2>Our Values</h2>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <h4>Health First</h4>
                <p>Your wellbeing is our top priority. Every challenge is designed by certified trainers with your safety in mind.</p>
            </div>

            <div class="value-card">
                <div class="value-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h4>Accessibility</h4>
                <p>Fitness should be available to everyone. Our challenges require no equipment and can be done anywhere.</p>
            </div>

            <div class="value-card">
                <div class="value-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <h4>Progress</h4>
                <p>We celebrate every step forward. Small daily improvements lead to remarkable long-term results.</p>
            </div>

            <div class="value-card">
                <div class="value-icon">
                    <i class="fa-solid fa-lightbulb"></i>
                </div>
                <h4>Simplicity</h4>
                <p>We keep things simple and straightforward. No complicated routines or confusing instructions.</p>
            </div>
        </div>

        <h2>Why 5 Minutes?</h2>
        <p>Research shows that even short bursts of physical activity can have significant health benefits. Five minutes is:</p>
        <ul style="margin-left: 30px; color: #666; line-height: 2;">
            <li>Short enough to fit into any schedule</li>
            <li>Long enough to make a real difference</li>
            <li>Easy to commit to daily</li>
            <li>Sustainable for long-term health</li>
        </ul>

        <p style="margin-top: 30px;">Join thousands of people who have transformed their health, one 5-minute challenge at a time.</p>
    </div>
</section>

<?php include "footer.php"; ?>

</body>
</html>
