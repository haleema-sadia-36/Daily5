<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <title>DAILY5 - Improve Your Health in 5 Minutes a Day</title>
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
            --text-gray: #666;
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

        nav a:hover {
            color: var(--primary-blue);
        }

        nav a.btn-login {
            background: var(--primary-blue);
            color: #fff;
            padding: 8px 20px;
            border-radius: 3px;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/yoga.jpg');
            background-size: cover;
            background-position: center;
            min-height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            padding: 60px 20px;
        }

        .hero-content {
            max-width: 700px;
            background: rgba(255,255,255,0.65);
            padding: 50px 40px;
            border-radius: 5px;
            color: #333;
        }

        .hero h1 {
            font-size: 28px;
            color: var(--primary-pink);
            margin-bottom: 20px;
            font-weight: normal;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero p {
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.8;
        }

        .btn-primary {
            background: var(--primary-blue);
            color: #fff;
            padding: 12px 35px;
            border: none;
            border-radius: 3px;
            font-size: 14px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: background 0.3s;
        }

        .btn-primary:hover {
            background: var(--dark-blue);
        }

        /* WHY DAILY5 SECTION */
        .why-section {
            background: #fff;
            padding: 60px 20px;
            text-align: center;
        }

        .section-title {
            font-size: 24px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 40px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .benefits-grid {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            max-width: 900px;
            margin: 0 auto;
        }

        .benefit-tag {
            background: #fff;
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 10px 20px;
            border-radius: 3px;
            font-size: 13px;
            font-weight: bold;
        }

        /* TESTIMONIAL SECTION */
        .testimonial-section {
            background: var(--light-gray);
            padding: 60px 20px;
            text-align: center;
        }

        .testimonial-box {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .quote-icon {
            font-size: 40px;
            color: var(--primary-blue);
            margin-bottom: 20px;
        }

        .testimonial-text {
            font-size: 15px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 20px;
            font-style: italic;
        }

        .testimonial-author {
            font-size: 13px;
            color: #999;
            font-weight: bold;
        }

        .btn-secondary {
            background: var(--primary-pink);
            color: #fff;
            padding: 12px 35px;
            border: none;
            border-radius: 3px;
            font-size: 14px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 20px;
            transition: opacity 0.3s;
        }

        .btn-secondary:hover {
            opacity: 0.9;
        }

        /* SIMPLEST PROGRAM SECTION */
        .program-section {
            background: #fff;
            padding: 60px 20px;
            text-align: center;
        }

        .program-list {
            max-width: 700px;
            margin: 30px auto;
            text-align: left;
            border-left: 4px solid var(--primary-pink);
            padding-left: 30px;
        }

        .program-list li {
            margin-bottom: 20px;
            color: #666;
            font-size: 14px;
            line-height: 1.8;
        }

        .program-list li strong {
            color: #333;
        }

        /* HOW IT WORKS SECTION */
        .how-section {
            background: var(--light-gray);
            padding: 60px 20px;
            text-align: center;
        }

        .steps-grid {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            max-width: 1000px;
            margin: 40px auto;
        }

        .step-card {
            background: #fff;
            padding: 30px 20px;
            border-radius: 5px;
            width: 200px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .step-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-pink);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
        }

        .step-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .step-desc {
            font-size: 12px;
            color: #666;
            line-height: 1.6;
        }

        /* VIDEO SECTION */
        .video-section {
            background: var(--primary-blue);
            padding: 60px 20px;
            text-align: center;
            color: #fff;
        }

        .video-section h2 {
            font-size: 24px;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .video-container {
            max-width: 600px;
            margin: 0 auto 30px;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .video-container video {
            width: 100%;
            height: auto;
            display: block;
        }

        .btn-white {
            background: #fff;
            color: var(--primary-blue);
            padding: 12px 35px;
            border: none;
            border-radius: 3px;
            font-size: 14px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn-white:hover {
            background: #f0f0f0;
        }

        /* CHALLENGE SECTION */
        .challenge-section {
            background: #fff;
            padding: 60px 20px;
            text-align: center;
        }

        .challenge-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 30px;
        }

        .challenge-icon img {
            width: 100%;
            height: auto;
        }

        .challenge-section h2 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #333;
            line-height: 1.4;
        }

        .challenge-section p {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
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

            .hero {
                min-height: 400px;
            }

            .hero-content {
                padding: 30px 20px;
            }

            .hero h1 {
                font-size: 22px;
            }

            .steps-grid {
                flex-direction: column;
                align-items: center;
            }

            .step-card {
                width: 100%;
                max-width: 300px;
            }

            .benefits-grid {
                flex-direction: column;
                align-items: center;
            }

            .benefit-tag {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>

<?php include "header.php"; ?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">
        <h1>Improve Your Health in 5 Minutes a Day</h1>
        <p>Complete one simple challenge each day. The challenge is clearly explained to you by a personal trainer, and designed to be done in your own living room in under 5 minutes.</p>
        <button class="btn-primary" onclick="window.location.href='signup.php'">GET STARTED</button>
    </div>
</section>

<!-- WHY DAILY5 SECTION -->
<section class="why-section">
    <div class="container">
        <h2 class="section-title">Why Do DAILY5?</h2>
        <p class="section-subtitle">Studies show that by committing just 3-5 minutes per day, you will significantly lower your chances of:</p>
        <div class="benefits-grid">
            <div class="benefit-tag">Heart Attack</div>
            <div class="benefit-tag">High Blood Pressure</div>
            <div class="benefit-tag">Stroke</div>
            <div class="benefit-tag">Cancer</div>
            <div class="benefit-tag">Diabetes</div>
            <div class="benefit-tag">Injuries</div>
        </div>
    </div>
</section>

<!-- TESTIMONIAL SECTION -->
<section class="testimonial-section">
    <div class="testimonial-box">
        <div class="quote-icon">
            <i class="fa-solid fa-quote-left"></i>
        </div>
        <p class="testimonial-text">
            "Folks who exercise routinely have up to a 50% lower risk of having heart attack or chest pain and they have a lower risk of other diseases as well. Most importantly, people who exercise simply live longer than people who don't."
        </p>
        <p class="testimonial-author">— Dr. Rita R, Cardiologist</p>
        <button class="btn-secondary" onclick="window.location.href='signup.php'">BECOME A MEMBER</button>
    </div>
</section>

<!-- SIMPLEST PROGRAM SECTION -->
<section class="program-section">
    <h2 class="section-title">The Simplest Program For You</h2>
    <ul class="program-list">
        <li><strong>We explain to you</strong> — you just watch and follow along.</li>
        <li><strong>The challenge is quick</strong>, less than 5 minutes. Same as brushing your teeth.</li>
        <li>The challenge is <strong>tailored just for you</strong> based on age, fitness level and abilities.</li>
        <li>You don't need any equipment or prior experience — <strong>complete the challenges in your own bedroom or living room</strong>.</li>
    </ul>
</section>

<!-- HOW IT WORKS SECTION -->
<section class="how-section">
    <h2 class="section-title">How It Works</h2>
    <div class="steps-grid">
        <div class="step-card">
            <div class="step-icon">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="step-title">Tell us about yourself</div>
            <div class="step-desc">Share your fitness level and goals</div>
        </div>
        <div class="step-card">
            <div class="step-icon">
                <i class="fa-solid fa-envelope"></i>
            </div>
            <div class="step-title">Receive a new challenge</div>
            <div class="step-desc">Get a daily challenge each morning</div>
        </div>
        <div class="step-card">
            <div class="step-icon">
                <i class="fa-solid fa-check"></i>
            </div>
            <div class="step-title">Complete the challenge</div>
            <div class="step-desc">Follow along in just 5 minutes</div>
        </div>
        <div class="step-card">
            <div class="step-icon">
                <i class="fa-solid fa-trophy"></i>
            </div>
            <div class="step-title">Feel great and get rewards</div>
            <div class="step-desc">Track your progress and earn achievements</div>
        </div>
    </div>
    <button class="btn-primary" onclick="window.location.href='signup.php'">START NOW</button>
</section>

<!-- VIDEO SECTION -->
<section class="video-section">
    <h2>Try a Sample Challenge</h2>
    <div class="video-container">
        <video controls>
            <source src="Timer.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    <button class="btn-white" onclick="window.location.href='signup.php'">START CHALLENGE</button>
</section>

<!-- CHALLENGE A FRIEND SECTION -->
<section class="challenge-section">
    <div class="challenge-icon">
        <img src="images/member.jpeg" alt="Challenge Icon" style="border-radius: 50%;">
    </div>
    <h2>Challenge a Friend or Family Member<br>We Care for Your Loved Ones</h2>
    <p>Share the health journey with someone you care about</p>
    <button class="btn-primary" onclick="window.location.href='signup.php'">CHALLENGE</button>
</section>

<?php include "footer.php"; ?>

</body>
</html>
