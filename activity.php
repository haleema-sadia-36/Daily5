<?php
session_start();
include "config.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$first_name = $_SESSION['first_name'] ?? 'User';
$selectedBodyType = "";
$error_body = "";

// Handle challenge completion
if (isset($_POST['complete_challenge'])) {
    $challenge_name = $_POST['challenge_name'] ?? '5-Minute Full Body Workout';
    $duration = 5;
    $difficulty = 'beginner';

    // Insert challenge completion
    $stmt = mysqli_prepare($conn, "INSERT INTO challenge_completions (user_id, challenge_name, duration_minutes, difficulty_level) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "isis", $user_id, $challenge_name, $duration, $difficulty);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Update user stats
        updateUserStats($conn, $user_id, $duration);

        $success_message = "Challenge completed! Great job!";
    }
}

// Handle body type selection
if (isset($_POST['submit_body_type'])) {
    if (empty($_POST['body_type'])) {
        $error_body = "Please select a body type before proceeding.";
    }
    else {
        $selectedBodyType = $_POST['body_type'];
        // You could save this to database here if needed:
        // mysqli_query($conn, "UPDATE user_preferences SET body_type = '$selectedBodyType' WHERE user_id = $user_id");

        header("Location: activitytw.php");
        exit();
    }
}

// Get user stats
$stats = getUserStats($conn, $user_id);

function getUserStats($conn, $user_id)
{
    // Check if user_stats record exists, create if not
    $check_stmt = mysqli_prepare($conn, "SELECT * FROM user_stats WHERE user_id = ?");
    mysqli_stmt_bind_param($check_stmt, "i", $user_id);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);

    if (mysqli_num_rows($result) == 0) {
        // Create initial stats record
        $insert_stmt = mysqli_prepare($conn, "INSERT INTO user_stats (user_id) VALUES (?)");
        mysqli_stmt_bind_param($insert_stmt, "i", $user_id);
        mysqli_stmt_execute($insert_stmt);
        mysqli_stmt_close($insert_stmt);
    }
    mysqli_stmt_close($check_stmt);

    // Fetch stats
    $stmt = mysqli_prepare($conn, "SELECT current_streak, total_challenges_completed, total_minutes_exercised FROM user_stats WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $stats = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $stats ?: ['current_streak' => 0, 'total_challenges_completed' => 0, 'total_minutes_exercised' => 0];
}

function updateUserStats($conn, $user_id, $duration)
{
    $today = date('Y-m-d');

    // Get current stats
    $stmt = mysqli_prepare($conn, "SELECT current_streak, longest_streak, total_challenges_completed, total_minutes_exercised, last_activity_date FROM user_stats WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $stats = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    $current_streak = $stats['current_streak'] ?? 0;
    $longest_streak = $stats['longest_streak'] ?? 0;
    $last_activity = $stats['last_activity_date'] ?? null;

    // Calculate streak
    if ($last_activity) {
        $last_date = new DateTime($last_activity);
        $current_date = new DateTime($today);
        $diff = $last_date->diff($current_date)->days;

        if ($diff == 1) {
            $current_streak++;
        }
        elseif ($diff > 1) {
            $current_streak = 1;
        }
    }
    else {
        $current_streak = 1;
    }

    if ($current_streak > $longest_streak) {
        $longest_streak = $current_streak;
    }

    // Update stats
    $update_stmt = mysqli_prepare($conn, "UPDATE user_stats SET current_streak = ?, longest_streak = ?, total_challenges_completed = total_challenges_completed + 1, total_minutes_exercised = total_minutes_exercised + ?, last_activity_date = ? WHERE user_id = ?");
    mysqli_stmt_bind_param($update_stmt, "iiisi", $current_streak, $longest_streak, $duration, $today, $user_id);
    mysqli_stmt_execute($update_stmt);
    mysqli_stmt_close($update_stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily5 - Activity</title>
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
            max-width: 900px;
            margin: 60px auto;
            text-align: center;
        }

        .container h2 {
            font-weight: 300;
            font-size: 32px;
            margin-bottom: 40px;
            color: #333;
        }

        .options {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .option {
            width: 150px;
            background: var(--gray);
            padding: 20px;
            cursor: pointer;
            border-radius: 4px;
            transition: 0.3s;
            color: #fff;
        }

        .option.selected {
            background: var(--blue);
            border: 2px solid var(--pink);
        }

        .option img {
            width: 60px;
            margin-bottom: 15px;
        }

        .option p {
            font-size: 14px;
        }

        .next-btn {
            margin-top: 50px;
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
    <h2>What best describes your body type?</h2>

    <?php if ($error_body): ?>
        <p style="color: red; margin-bottom: 20px;"><?php echo $error_body; ?></p>
    <?php
endif; ?>

    <form method="POST" id="bodyForm">
        <div class="options">
            <div class="option" data-value="Thin">
                <img src="https://via.placeholder.com/60" alt="">
                <p>Thin</p>
            </div>

            <div class="option" data-value="Average / Fit">
                <img src="https://via.placeholder.com/60" alt="">
                <p>Average / Fit</p>
            </div>

            <div class="option" data-value="A little extra">
                <img src="https://via.placeholder.com/60" alt="">
                <p>A little extra</p>
            </div>

            <div class="option" data-value="Overweight">
                <img src="https://via.placeholder.com/60" alt="">
                <p>Overweight</p>
            </div>
        </div>

        <input type="hidden" name="body_type" id="body_type">

        <div class="next-btn">
            <button type="submit" name="submit_body_type" class="next">NEXT</button>
        </div>
    </form>

    <?php if ($selectedBodyType): ?>
        <p style="margin-top:20px;color:green;">
            Selected: <strong><?php echo htmlspecialchars($selectedBodyType); ?></strong>
        </p>
    <?php
endif; ?>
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
    const options = document.querySelectorAll('.option');
    const input = document.getElementById('body_type');

    options.forEach(option => {
        option.addEventListener('click', () => {
            options.forEach(o => o.classList.remove('selected'));
            option.classList.add('selected');
            input.value = option.dataset.value;
        });
    });

    document.getElementById('bodyForm').addEventListener('submit', function(e) {
        if (!input.value) {
            e.preventDefault();
            alert('Please select a body type');
        }
    });
</script>

</body>
</html>
