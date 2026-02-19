<?php
session_start();
include "config.php";

// Access Control: Only Premium Users
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT plan_type FROM user_subscriptions WHERE user_id = ? AND status = 'active' ORDER BY created_at DESC LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$sub = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$sub || $sub['plan_type'] == 'trial') {
    header("Location: diabetes.php");
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-green: #2ecc71;
        --vip-bg: #0d1b15;
        --card-bg: #1e2d26;
    }

    body { background: var(--vip-bg); color: #ecf0f1; }

    .premium-header {
        padding: 80px 5%;
        background: linear-gradient(45deg, #162e24, #0d1b15);
        text-align: center;
        border-bottom: 2px solid var(--vip-green);
    }

    .vip-badge {
        display: inline-block;
        background: var(--vip-green);
        color: #0d1b15;
        padding: 5px 25px;
        border-radius: 99px;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 0.75rem;
        margin-bottom: 20px;
    }

    .premium-header h1 { font-size: 3.2rem; margin-bottom: 10px; letter-spacing: -1px; }

    .main-hub {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .metabolic-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 50px;
    }

    .summary-box {
        background: var(--card-bg);
        padding: 25px;
        border-radius: 12px;
        text-align: center;
        border: 1px solid #2c3e50;
    }

    .summary-box h4 { color: var(--vip-green); font-size: 1.5rem; margin-bottom: 5px; }
    .summary-box p { color: #bdc3c7; font-size: 0.75rem; text-transform: uppercase; }

    .session-list {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .session-row {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 30px;
        display: grid;
        grid-template-columns: 320px 1fr 150px;
        gap: 40px;
        align-items: center;
        transition: 0.3s;
        border: 1px solid transparent;
    }

    .session-row:hover {
        border-color: var(--vip-green);
        background: #25392f;
    }

    .v-preview {
        aspect-ratio: 16/9;
        background: #000;
        border-radius: 8px;
        overflow: hidden;
    }
    .v-preview video { width: 100%; height: 100%; object-fit: cover; }

    .v-desc h3 { color: #fff; margin-bottom: 10px; }
    .v-desc p { color: #bdc3c7; font-size: 0.95rem; line-height: 1.6; }

    .load-btn {
        background: transparent;
        border: 2px solid var(--vip-green);
        color: var(--vip-green);
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: bold;
        text-transform: uppercase;
        font-size: 0.8rem;
        cursor: pointer;
        transition: 0.3s;
    }

    .load-btn:hover { background: var(--vip-green); color: #0d1b15; }

    @media (max-width: 992px) {
        .session-row { grid-template-columns: 1fr; gap: 20px; }
        .v-preview { max-width: 400px; margin: 0 auto; }
    }
</style>

<div class="premium-header">
    <div class="vip-badge">METABOLIC ELITE HUB</div>
    <h1>The Glycemic Track</h1>
    <p style="color: #bdc3c7; font-size: 1.1rem; max-width: 700px; margin: 0 auto;">Optimized muscle activation drills designed to improve insulin sensitivity and support your wellness journey.</p>
</div>

<div class="main-hub">
    <div class="metabolic-summary">
        <div class="summary-box">
            <h4>Module 1</h4>
            <p>SENSITIVITY FOCUS</p>
        </div>
        <div class="summary-box">
            <h4>30 Days</h4>
            <p>TRACK DURATION</p>
        </div>
        <div class="summary-box">
            <h4>Elite</h4>
            <p>PROGRAM LEVEL</p>
        </div>
    </div>

    <div class="session-list">
        <?php
$diabetes_track = [
    ["title" => "Morning Muscle Ignition", "desc" => "Engaging the quads and glutes—the body's largest glucose consumers—to stabilize sugar levels early.", "time" => "5:30"],
    ["title" => "Post-Meal Balance Flow", "desc" => "A gentle low-impact sequence designed specifically to be performed 30 mins after meals.", "time" => "7:45"],
    ["title" => "Circulatory Boost Drills", "desc" => "Focused movements for hand and foot circulation to support nerve health and blood flow.", "time" => "6:15"]
];

foreach ($diabetes_track as $s): ?>
            <div class="session-row">
                <div class="v-preview">
                    <video muted loop>
                        <source src="Timer.mp4" type="video/mp4">
                    </video>
                </div>
                <div class="v-desc">
                    <h3><?php echo $s['title']; ?></h3>
                    <p><?php echo $s['desc']; ?></p>
                </div>
                <div style="text-align: right;">
                    <button class="load-btn">LOAD TRACK</button>
                    <span style="display: block; font-size: 0.7rem; color: #555; margin-top: 10px;"><?php echo $s['time']; ?> MINUTE RUNTIME</span>
                </div>
            </div>
        <?php
endforeach; ?>
    </div>
</div>

<script>
document.querySelectorAll('.session-row').forEach(row => {
    const video = row.querySelector('video');
    row.addEventListener('mouseenter', () => video.play());
    row.addEventListener('mouseleave', () => {
        video.pause();
        video.currentTime = 0;
    });
});
</script>

<?php include "footer.php"; ?>
