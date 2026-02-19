<?php
session_start();
include "config.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission
$injuries = [];
$other = "";
$error = "";

if (isset($_POST['submit_select'])) {
    $injuries = $_POST['injuries'] ?? [];
    $other = trim($_POST['other'] ?? "");

    if (empty($injuries) && empty($other)) {
        $error = "Please select at least one injury/restriction or specify in 'Other'";
    }
    else {
        $user_id = $_SESSION['user_id'];

        // Clear previous selections for this user
        $clear_stmt = mysqli_prepare($conn, "DELETE FROM user_injuries WHERE user_id = ?");
        mysqli_stmt_bind_param($clear_stmt, "i", $user_id);
        mysqli_stmt_execute($clear_stmt);
        mysqli_stmt_close($clear_stmt);

        // Save new selections
        $save_stmt = mysqli_prepare($conn, "INSERT INTO user_injuries (user_id, injury_name) VALUES (?, ?)");
        foreach ($injuries as $injury) {
            mysqli_stmt_bind_param($save_stmt, "is", $user_id, $injury);
            mysqli_stmt_execute($save_stmt);
        }

        if (!empty($other)) {
            mysqli_stmt_bind_param($save_stmt, "is", $user_id, $other);
            mysqli_stmt_execute($save_stmt);
        }
        mysqli_stmt_close($save_stmt);

        header("Location: video-library.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily5 - Injuries</title>
    <style>
        :root {
            --blue: #1a73e8;
            --gray: #9c9c9c;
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

        nav {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: #555;
            font-size: 14px;
            padding: 6px 10px;
        }

        .login {
            border: 1px solid #ccc;
            padding: 8px 16px;
            border-radius: 4px;
        }

        /* MAIN */
        .container {
            max-width: 700px;
            margin: 80px auto;
            text-align: center;
        }

        .container h2 {
            font-weight: 300;
            font-size: 32px;
            margin-bottom: 35px;
            color: #333;
        }

        .checkbox-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px 80px;
            margin-bottom: 25px;
            text-align: left;
        }

        label {
            font-size: 14px;
            cursor: pointer;
            color: #555;
        }

        input[type="checkbox"] {
            margin-right: 10px;
        }

        .other-field input {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            font-size: 14px;
            border-radius: 4px;
        }

        .next-btn {
            margin-top: 40px;
        }

        .next {
            background: linear-gradient(45deg, #b0006d, #7c0049);
            color: #fff;
            border: none;
            padding: 14px 60px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 4px;
            font-weight: bold;
            transition: opacity 0.3s ease;
        }

        .next:hover {
            opacity: 0.9;
        }

        .error-msg {
            background: #ffe6e6;
            color: #d00;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #d00;
            font-size: 14px;
        }

        /* FOOTER */
        footer {
            background: linear-gradient(135deg, #111, #333);
            color: #bbb;
            text-align: center;
            padding: 40px 20px;
            margin-top: 60px;
        }

        .social {
            display: flex;
            justify-content: center;
            gap: 10px;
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

        .footer-links {
            margin: 20px 0;
            font-size: 13px;
        }

        .footer-links a {
            color: #bbb;
            text-decoration: none;
            margin: 0 5px;
        }

        .copy {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">DAILY<span>5</span></div>
    <nav>
        <a href="index.php">HOME</a>
        <a href="#">ABOUT</a>
        <a href="#">CHALLENGE SOMEONE YOU LOVE</a>
        <a href="login.php" class="login">LOGIN</a>
    </nav>
</header>

<div class="container">
    <h2>Any recent injuries or restrictions?</h2>

    <?php if ($error): ?>
        <div class="error-msg">
            <strong>⚠️ Error:</strong> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php
endif; ?>

    <form method="POST" id="selectForm">
        <div class="checkbox-grid">
            <label><input type="checkbox" name="injuries[]" value="Heart attack"> Heart attack</label>
            <label><input type="checkbox" name="injuries[]" value="Wheelchair"> Wheelchair</label>

            <label><input type="checkbox" name="injuries[]" value="Stroke"> Stroke</label>
            <label><input type="checkbox" name="injuries[]" value="Back issues"> Back issues</label>

            <label><input type="checkbox" name="injuries[]" value="Pregnant (current)"> Pregnant (current)</label>
            <label><input type="checkbox" name="injuries[]" value="Leg issues"> Leg issues</label>

            <label><input type="checkbox" name="injuries[]" value="Post-pregnancy"> Post-pregnancy</label>
            <label><input type="checkbox" name="injuries[]" value="Hip issues"> Hip issues</label>

            <label><input type="checkbox" name="injuries[]" value="Diabetes"> Diabetes</label>
            <label><input type="checkbox" name="injuries[]" value="Cancer"> Cancer</label>
        </div>

        <div class="other-field">
            <input type="text" name="other" placeholder="Other">
        </div>

        <div class="next-btn">
            <button type="submit" name="submit_select" class="next">NEXT</button>
        </div>
    </form>
</div>

<footer>
    <div class="social">
        <span>f</span>
        <span>t</span>
        <span>in</span>
    </div>

    <div class="footer-links">
        <a href="index.php">HOME</a> |
        <a href="#">ABOUT</a> |
        <a href="#">HOW IT WORKS</a> |
        <a href="#">PRICING</a> |
        <a href="#">TERM OF SERVICES</a> |
        <a href="#">PRIVACY POLICY</a> |
        <a href="#">CONTACT</a>
    </div>

    <div class="copy">
        COPYRIGHT 2015, ALL RIGHT RESERVED
    </div>
</footer>

<script>
function validateForm() {
    const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
    const other = document.querySelector('input[name="other"]').value.trim();

    if (checkboxes.length === 0 && other === "") {
        alert("Please select at least one option or specify other");
        return false;
    }
    return true;
}
</script>

</body>
</html>
