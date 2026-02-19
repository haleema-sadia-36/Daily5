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

        $success_message = "🎉 Challenge completed! Great job!";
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
    $stmt = mysqli_prepare($conn, "SELECT current_streak, longest_streak, last_activity_date FROM user_stats WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $stats = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    $current_streak = $stats['current_streak'] ?? 0;
    $longest_streak = $stats['longest_streak'] ?? 0;
    $last_activity = $stats['last_activity_date'] ?? null;

    // Calculate streak
    if ($last_activity && $last_activity != $today) {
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
    elseif (!$last_activity) {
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <title>Your Daily Challenge - DAILY5</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            letter-spacing: 2px;
        }

        .logo span {
            color: #c2185b;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .welcome {
            font-size: 16px;
            color: #666;
        }

        .btn-logout {
            background: #dc3545;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-logout:hover {
            background: #c82333;
        }

        .welcome-card {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .welcome-card h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 15px;
        }

        .welcome-card p {
            font-size: 16px;
            color: #666;
            line-height: 1.8;
        }

        .challenge-card {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .challenge-card h2 {
            font-size: 24px;
            color: #0066cc;
            margin-bottom: 20px;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .video-container {
            background: #000;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .video-container video {
            width: 100%;
            height: auto;
            display: block;
        }

        .challenge-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .info-box i {
            font-size: 30px;
            color: #0066cc;
            margin-bottom: 10px;
        }

        .info-box h3 {
            font-size: 14px;
            color: #999;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .info-box p {
            font-size: 20px;
            color: #333;
            font-weight: bold;
        }

        .btn-complete {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 15px 40px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s;
        }

        .btn-complete:hover {
            transform: translateY(-2px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card i {
            font-size: 40px;
            color: #c2185b;
            margin-bottom: 15px;
        }

        .stat-card h3 {
            font-size: 18px;
            color: #333;
            margin-bottom: 10px;
        }

        .stat-card p {
            font-size: 32px;
            color: #0066cc;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .user-info {
                flex-direction: column;
            }

            .welcome-card h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="logo">DAILY<span>5</span></div>
        <div class="user-info">
            <span class="welcome">Welcome, <strong><?php echo htmlspecialchars($first_name); ?></strong>!</span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="welcome-card">
        <h1>🎉 Welcome to DAILY5!</h1>
        <p>Congratulations on taking the first step towards a healthier you! Your personalized daily challenges are ready.</p>
    </div>

    <!-- Today's Challenge -->
    <div class="challenge-card">
        <h2>Today's Challenge: 5-Minute Full Body Workout</h2>
        
        <?php if (isset($success_message)): ?>
            <div class="success-message">
                <i class="fa-solid fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php
endif; ?>
        
        <div class="video-container">
            <video controls>
                <source src="Timer.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>

        <div class="challenge-info">
            <div class="info-box">
                <i class="fa-solid fa-clock"></i>
                <h3>Duration</h3>
                <p>5 Minutes</p>
            </div>
            <div class="info-box">
                <i class="fa-solid fa-fire"></i>
                <h3>Difficulty</h3>
                <p>Beginner</p>
            </div>
            <div class="info-box">
                <i class="fa-solid fa-dumbbell"></i>
                <h3>Equipment</h3>
                <p>None</p>
            </div>
        </div>

        <form method="POST" action="">
            <input type="hidden" name="challenge_name" value="5-Minute Full Body Workout">
            <button type="submit" name="complete_challenge" class="btn-complete">
                <i class="fa-solid fa-check-circle"></i> Mark as Complete
            </button>
        </form>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fa-solid fa-calendar-check"></i>
            <h3>Current Streak</h3>
            <p><?php echo $stats['current_streak']; ?> Day<?php echo $stats['current_streak'] != 1 ? 's' : ''; ?></p>
        </div>
        <div class="stat-card">
            <i class="fa-solid fa-trophy"></i>
            <h3>Challenges Completed</h3>
            <p><?php echo $stats['total_challenges_completed']; ?></p>
        </div>
        <div class="stat-card">
            <i class="fa-solid fa-heart"></i>
            <h3>Total Minutes</h3>
            <p><?php echo $stats['total_minutes_exercised']; ?></p>
        </div>
    </div>
</div>

</body>
</html>
