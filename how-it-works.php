<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <title>How It Works - DAILY5</title>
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

        /* STEPS SECTION */
        .steps-section {
            max-width: 1200px;
            margin: 80px auto;
            padding: 0 20px;
        }

        .step {
            display: flex;
            gap: 40px;
            margin-bottom: 80px;
            align-items: center;
        }

        .step:nth-child(even) {
            flex-direction: row-reverse;
        }

        .step-number {
            flex-shrink: 0;
            width: 100px;
            height: 100px;
            background: var(--primary-pink);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: bold;
        }

        .step-content {
            flex: 1;
        }

        .step-content h3 {
            font-size: 28px;
            margin-bottom: 15px;
            color: var(--primary-blue);
        }

        .step-content p {
            font-size: 15px;
            color: #666;
            line-height: 1.8;
        }

        .step-icon {
            flex-shrink: 0;
            width: 150px;
            height: 150px;
            background: var(--light-gray);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: var(--primary-blue);
        }

        /* CTA SECTION */
        .cta-section {
            background: var(--light-gray);
            padding: 60px 20px;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 32px;
            margin-bottom: 20px;
            color: #333;
        }

        .cta-section p {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-primary {
            background: var(--primary-blue);
            color: #fff;
            padding: 15px 40px;
            border: none;
            border-radius: 3px;
            font-size: 16px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            background: var(--dark-blue);
        }

        /* FOOTER */
        footer {
            background: #1a1a1a;
            color: #999;
            padding: 40px 20px 20px;
            text-align: center;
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

            .step {
                flex-direction: column !important;
                text-align: center;
            }

            .step-number {
                width: 80px;
                height: 80px;
                font-size: 36px;
            }

            .step-icon {
                width: 120px;
                height: 120px;
                font-size: 50px;
            }
        }
    </style>
</head>
<body>

<?php include "header.php"; ?>

<!-- PAGE HEADER -->
<section class="page-header">
    <h1>How It Works</h1>
    <p>Getting started with DAILY5 is simple. Follow these easy steps to begin your health journey.</p>
</section>

<!-- STEPS -->
<section class="steps-section">
    <div class="container">
        <div class="step">
            <div class="step-number">1</div>
            <div class="step-content">
                <h3>Sign Up & Tell Us About Yourself</h3>
                <p>Create your free account and answer a few quick questions about your current fitness level, age, and health goals. This helps us personalize your daily challenges to match your abilities and ensure you get the most benefit from each exercise.</p>
            </div>
            <div class="step-icon">
                <i class="fa-solid fa-user-plus"></i>
            </div>
        </div>

        <div class="step">
            <div class="step-number">2</div>
            <div class="step-content">
                <h3>Receive Your Daily Challenge</h3>
                <p>Every morning, you'll receive a new 5-minute exercise challenge tailored to your fitness level. Each challenge is designed by certified personal trainers and includes clear video demonstrations and step-by-step instructions.</p>
            </div>
            <div class="step-icon">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
        </div>

        <div class="step">
            <div class="step-number">3</div>
            <div class="step-content">
                <h3>Complete the Challenge</h3>
                <p>Watch the video demonstration and follow along with your personal trainer. The exercises are designed to be done in your own home with no equipment needed. Just 5 minutes of your time – that's all it takes!</p>
            </div>
            <div class="step-icon">
                <i class="fa-solid fa-dumbbell"></i>
            </div>
        </div>

        <div class="step">
            <div class="step-number">4</div>
            <div class="step-content">
                <h3>Track Your Progress & Earn Rewards</h3>
                <p>Mark your challenge as complete and watch your streak grow! Track your progress over time, earn achievement badges, and see the positive impact on your health. You can also challenge friends and family members to join you on your journey.</p>
            </div>
            <div class="step-icon">
                <i class="fa-solid fa-trophy"></i>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Get Started?</h2>
        <p>Join thousands of people who are improving their health, one 5-minute challenge at a time.</p>
        <a href="signup.php" class="btn-primary">Start Your Free Trial</a>
    </div>
</section>

<?php include "footer.php"; ?>

</body>
</html>
