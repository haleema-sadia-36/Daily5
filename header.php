<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAILY5</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="stylesheet" href="css/injuries.css">
    <style>
        :root {
            --primary-blue: #0066cc;
            --primary-pink: #c2185b;
            --dark: #1a1a1a;
            --light: #f8f9fa;
        }

        header.main-header {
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
            text-decoration: none;
        }

        .logo span {
            color: var(--primary-pink);
        }

        nav.main-nav {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        nav.main-nav a {
            text-decoration: none;
            color: #666;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: color 0.3s;
        }

        nav.main-nav a:hover {
            color: var(--primary-blue);
        }

        nav.main-nav a.btn-login {
            background: var(--primary-blue);
            color: #fff;
            padding: 8px 20px;
            border-radius: 3px;
        }
    </style>
</head>
<body>

<header class="main-header">
    <a href="index.php" class="logo">DAILY<span>5</span></a>
    <nav class="main-nav">
        <a href="index.php">HOME</a>
        <a href="video-library.php">VIDEOS</a>
        <a href="about.php">ABOUT</a>
        <a href="how-it-works.php">HOW IT WORKS</a>
        <a href="pricing.php">PRICING</a>
        <a href="login.php" class="btn-login">LOGIN</a>
    </nav>
</header>
