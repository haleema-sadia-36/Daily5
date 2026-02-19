<?php
// Demo completion handler
$completed = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['completed'])) {
        $completed = true;
        // Save completion to DB / session here
        // $_SESSION['challenge_completed'] = true;
    }
}

// Initialize error variable
$error = "";

// SERVER-SIDE VALIDATION
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check if checkbox exists
    if (!isset($_POST['completed'])) {
        $error = "Please confirm that you completed the challenge.";
    } else {
        // If checked → go to next page
        header("Location: next-page.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily5 - Daily Challenge</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f5f5f5;
            color: #333;
        }

        /* HEADER */
        header {
            background: #fff;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #1a73e8;
        }

        nav a {
            margin-left: 25px;
            text-decoration: none;
            color: #555;
            font-size: 14px;
        }

        nav a.login {
            border: 1px solid #ccc;
            padding: 6px 14px;
            border-radius: 3px;
        }

        /* MAIN */
        .container {
            max-width: 900px;
            margin: 70px auto;
            text-align: center;
        }

        .container h1 {
            color: #1a73e8;
            font-weight: normal;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 15px;
            color: #666;
            margin-bottom: 20px;
        }

        .warmup {
            color: #c2185b;
            font-weight: bold;
            margin-bottom: 20px;
            display: inline-block;
        }

        .video-box {
            background: #000;
            border: 5px solid #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            margin: 0 auto 30px;
            max-width: 800px;
        }

        video {
            width: 100%;
            height: auto;
            display: block;
        }

        .complete-btn {
            margin-top: 20px;
        }

        .complete-btn button {
            background: linear-gradient(to right, #7b1fa2, #d81b60);
            color: #fff;
            border: none;
            padding: 15px 80px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 3px;
        }

        .note {
            margin-top: 12px;
            font-size: 13px;
            color: #666;
        }

        /* FOOTER */
        footer {
            margin-top: 120px;
            background: #111;
            color: #ccc;
            padding: 40px 0;
            text-align: center;
        }

        footer a {
            color: #ccc;
            margin: 0 10px;
            font-size: 13px;
            text-decoration: none;
        }

        .copyright {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">DAILY5</div>
    <nav>
        <a href="#">ABOUT</a>
        <a href="#">CHALLENGE SOMEONE YOU LOVE</a>
        <a href="#" class="login">LOGIN</a>
    </nav>
</header>

<div class="container">
    <h1>Hello Zaltan!</h1>
    <div class="subtitle">
        Here is your challenge for today. It will take 3–4 minutes to complete.
    </div>

    <div class="warmup">Warmup before the challenge</div>

    <div class="video-box">
        <!-- Replace src with your real video -->
        <video controls>
            <source src="sample-video.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

    <form method="POST" onsubmit="return confirmCompletion()">
        <input type="hidden" name="completed" value="1">
        <div class="complete-btn">
            <button type="submit">COMPLETED</button>
        </div>
    </form>

    <div class="note">
        Only click if you actually have performed it ☺
    </div>

    <?php if ($completed): ?>
        <p style="margin-top:20px;color:green;font-weight:bold;">
            Challenge completed successfully!
        </p>
    <?php endif; ?>
</div>

<footer>
    <div>
        <a href="#">HOME</a> |
        <a href="#">ABOUT</a> |
        <a href="#">HOW IT WORKS</a> |
        <a href="#">PRICING</a> |
        <a href="#">TERMS OF SERVICES</a> |
        <a href="#">PRIVACY POLICY</a> |
        <a href="#">CONTACT</a>
    </div>

    <div class="copyright">
        COPYRIGHT 2015, ALL RIGHT RESERVED
    </div>
</footer>

<script>
function confirmCompletion() {
    return confirm("Have you really completed the challenge?");
}
</script>

</body>
</html>
