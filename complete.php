<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$type = $_GET['type'] ?? 'regular';
$first_name = $_SESSION['first_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily5 - Success!</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <style>
        :root {
            --blue: #1a73e8;
            --pink: #a50063;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f7f7f7;
            color: #333;
        }

        /* HEADER */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
            border-bottom: 1px solid #ddd;
            background: #fff;
        }

        .logo {
            font-size: 28px;
            letter-spacing: 2px;
            font-weight: bold;
            color: #333;
        }

        .logo span {
            color: var(--pink);
        }

        /* MAIN */
        .container {
            max-width: 600px;
            margin: 100px auto;
            text-align: center;
            background: #fff;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .icon-box {
            width: 80px;
            height: 80px;
            background: #e6fffa;
            color: #38a169;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 30px;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 15px;
            color: #2d3436;
        }

        p {
            color: #636e72;
            line-height: 1.6;
            margin-bottom: 35px;
        }

        .btn-dashboard {
            display: inline-block;
            background: linear-gradient(45deg, #b0006d, #7c0049);
            color: #fff;
            text-decoration: none;
            padding: 16px 45px;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-dashboard:hover {
            transform: translateY(-2px);
            opacity: 0.9;
            box-shadow: 0 5px 15px rgba(176, 0, 109, 0.3);
        }

        /* FOOTER */
        footer {
            background: linear-gradient(135deg, #111, #333);
            color: #bbb;
            text-align: center;
            padding: 40px 20px;
            margin-top: 100px;
            font-size: 13px;
        }

        .social {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .social span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: #444;
            color: #fff;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
        }

        .copy {
            margin-top: 20px;
            color: #777;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">DAILY<span>5</span></div>
</header>

<div class="container">
    <div class="icon-box">
        <i class="fas fa-check"></i>
    </div>
    
    <h1>All set, <?php echo htmlspecialchars($first_name); ?>!</h1>
    
    <?php if ($type == 'trial'): ?>
        <p>Your <strong>7-Day Free Trial</strong> has successfully started. We've sent a confirmation to your email. You can now access all premium daily challenges starting today!</p>
    <?php
else: ?>
        <p>Your monthly membership is active. Thank you for joining the <strong>DAILY5</strong> community. Get ready to transform your life, 5 minutes at a time.</p>
    <?php
endif; ?>

    <a href="dashboard.php" class="btn-dashboard">GO TO MY DASHBOARD</a>
</div>

<footer>
    <div class="social">
        <span>f</span>
        <span>t</span>
        <span>in</span>
    </div>
    <div class="footer-links">
        HOME | ABOUT | HOW IT WORKS | PRICING | TERMS | PRIVACY
    </div>
    <div class="copy">
        COPYRIGHT 2015, ALL RIGHT RESERVED
    </div>
</footer>

</body>
</html>
