<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <title>Pricing - DAILY5</title>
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

        /* PRICING SECTION */
        .pricing-section {
            max-width: 1200px;
            margin: 80px auto;
            padding: 0 20px;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .pricing-card {
            background: #fff;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 40px 30px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .pricing-card.featured {
            border-color: var(--primary-blue);
            border-width: 3px;
            position: relative;
        }

        .featured-badge {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary-pink);
            color: #fff;
            padding: 5px 20px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .plan-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }

        .plan-price {
            font-size: 48px;
            font-weight: bold;
            color: var(--primary-blue);
            margin-bottom: 10px;
        }

        .plan-price span {
            font-size: 18px;
            color: #666;
        }

        .plan-duration {
            font-size: 14px;
            color: #999;
            margin-bottom: 30px;
        }

        .plan-features {
            list-style: none;
            margin-bottom: 30px;
            text-align: left;
        }

        .plan-features li {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            color: #666;
            font-size: 14px;
        }

        .plan-features li:last-child {
            border-bottom: none;
        }

        .plan-features li i {
            color: var(--primary-blue);
            margin-right: 10px;
        }

        .btn-plan {
            background: var(--primary-blue);
            color: #fff;
            padding: 12px 40px;
            border: none;
            border-radius: 3px;
            font-size: 14px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: background 0.3s;
            width: 100%;
        }

        .btn-plan:hover {
            background: var(--dark-blue);
        }

        .btn-plan.secondary {
            background: #fff;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
        }

        .btn-plan.secondary:hover {
            background: var(--light-gray);
        }

        /* FAQ SECTION */
        .faq-section {
            background: var(--light-gray);
            padding: 60px 20px;
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-container h2 {
            text-align: center;
            font-size: 32px;
            margin-bottom: 40px;
            color: #333;
        }

        .faq-item {
            background: #fff;
            margin-bottom: 15px;
            border-radius: 5px;
            overflow: hidden;
        }

        .faq-question {
            padding: 20px;
            font-weight: bold;
            color: #333;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-answer {
            padding: 0 20px 20px;
            color: #666;
            font-size: 14px;
            line-height: 1.8;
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

            .pricing-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include "header.php"; ?>

<!-- PAGE HEADER -->
<section class="page-header">
    <h1>Choose Your Plan</h1>
    <p>Start your journey to better health today. All plans include a 7-day free trial.</p>
</section>

<!-- PRICING -->
<section class="pricing-section">
    <div class="container">
        <div class="pricing-grid">
            <!-- FREE PLAN -->
            <div class="pricing-card">
                <div class="plan-name">Free</div>
                <div class="plan-price">$0<span>/month</span></div>
                <div class="plan-duration">Forever free</div>
                <ul class="plan-features">
                    <li><i class="fa-solid fa-check"></i> 3 challenges per week</li>
                    <li><i class="fa-solid fa-check"></i> Basic exercise library</li>
                    <li><i class="fa-solid fa-check"></i> Progress tracking</li>
                    <li><i class="fa-solid fa-check"></i> Community support</li>
                </ul>
                <button class="btn-plan secondary" onclick="window.location.href='signup.php'">Get Started</button>
            </div>

            <!-- MONTHLY PLAN -->
            <div class="pricing-card featured">
                <div class="featured-badge">Most Popular</div>
                <div class="plan-name">Monthly</div>
                <div class="plan-price">$9<span>/month</span></div>
                <div class="plan-duration">Billed monthly</div>
                <ul class="plan-features">
                    <li><i class="fa-solid fa-check"></i> Daily personalized challenges</li>
                    <li><i class="fa-solid fa-check"></i> Full exercise library</li>
                    <li><i class="fa-solid fa-check"></i> Advanced progress tracking</li>
                    <li><i class="fa-solid fa-check"></i> Personal trainer support</li>
                    <li><i class="fa-solid fa-check"></i> Challenge friends & family</li>
                    <li><i class="fa-solid fa-check"></i> Achievement badges</li>
                </ul>
                <button class="btn-plan" onclick="window.location.href='signup.php'">Start Free Trial</button>
            </div>

            <!-- ANNUAL PLAN -->
            <div class="pricing-card">
                <div class="plan-name">Annual</div>
                <div class="plan-price">$79<span>/year</span></div>
                <div class="plan-duration">Save $29 per year</div>
                <ul class="plan-features">
                    <li><i class="fa-solid fa-check"></i> Everything in Monthly</li>
                    <li><i class="fa-solid fa-check"></i> Priority support</li>
                    <li><i class="fa-solid fa-check"></i> Exclusive challenges</li>
                    <li><i class="fa-solid fa-check"></i> Nutrition guides</li>
                    <li><i class="fa-solid fa-check"></i> Wellness workshops</li>
                    <li><i class="fa-solid fa-check"></i> Early access to new features</li>
                </ul>
                <button class="btn-plan" onclick="window.location.href='signup.php'">Start Free Trial</button>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq-section">
    <div class="faq-container">
        <h2>Frequently Asked Questions</h2>
        
        <div class="faq-item">
            <div class="faq-question">
                How does the free trial work?
            </div>
            <div class="faq-answer">
                You get full access to all premium features for 7 days. No credit card required. After the trial, you can choose to continue with a paid plan or switch to the free plan.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                Can I cancel anytime?
            </div>
            <div class="faq-answer">
                Yes! You can cancel your subscription at any time. There are no long-term commitments or cancellation fees.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                What equipment do I need?
            </div>
            <div class="faq-answer">
                None! All our challenges are designed to be done with just your body weight. No gym membership or equipment required.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                Is this suitable for beginners?
            </div>
            <div class="faq-answer">
                Absolutely! We personalize challenges based on your fitness level. Whether you're a complete beginner or an experienced athlete, we have challenges for you.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                Can I switch plans later?
            </div>
            <div class="faq-answer">
                Yes, you can upgrade or downgrade your plan at any time. Changes will be reflected in your next billing cycle.
            </div>
        </div>
    </div>
</section>

<?php include "footer.php"; ?>

</body>
</html>
