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
    header("Location: cancer.php");
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-purple: #9c27b0;
        --vip-bg: #120e14;
        --card-bg: #221c25;
    }

    body { background: var(--vip-bg); color: #fff; }

    .premium-header {
        padding: 80px 5%;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('images/yoga.jpg');
        background-size: cover;
        text-align: center;
        border-bottom: 2px solid var(--vip-purple);
    }

    .vip-badge {
        display: inline-block;
        background: var(--vip-purple);
        color: #fff;
        padding: 5px 25px;
        border-radius: 99px;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 0.75rem;
        margin-bottom: 20px;
    }

    .premium-header h1 { font-size: 3.5rem; color: #fff; }

    .main-hub {
        max-width: 1000px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .session-card-vip {
        background: var(--card-bg);
        border-radius: 20px;
        margin-bottom: 30px;
        padding: 40px;
        border: 1px solid #333;
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 50px;
        align-items: center;
        transition: 0.3s;
    }

    .session-card-vip:hover { border-color: var(--vip-purple); box-shadow: 0 10px 30px rgba(156, 39, 176, 0.15); }

    .v-preview { aspect-ratio: 16/9; background: #000; border-radius: 12px; overflow: hidden; }
    .v-preview video { width: 100%; height: 100%; object-fit: cover; }

    .v-details h3 { font-size: 1.8rem; color: var(--vip-purple); margin-bottom: 15px; }
    .v-details p { color: #aaa; font-size: 1.05rem; line-height: 1.7; }

    .unlock-tag {
        display: inline-block;
        margin-top: 20px;
        font-size: 0.8rem;
        font-weight: 800;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stat-row {
        display: flex;
        justify-content: space-around;
        background: #1a151d;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 50px;
        border: 1px solid #333;
    }

    .stat-box { text-align: center; }
    .stat-box h4 { font-size: 2.2rem; color: #fff; }
    .stat-box p { color: var(--vip-purple); font-size: 0.75rem; font-weight: bold; }

    @media (max-width: 850px) {
        .session-card-vip { grid-template-columns: 1fr; }
        .v-preview { max-width: 450px; margin: 0 auto; }
    }
</style>

<div class="premium-header">
    <div class="vip-badge">VIP RECOVERY SUITE</div>
    <h1>Energy Restoration Elite</h1>
    <p style="color: #aaa; font-size: 1.2rem; max-width: 650px; margin: 20px auto;">Nurturing yoga and mobility sequences designed for recovery and long-term wellness.</p>
</div>

<div class="main-hub">
    <div class="stat-row">
        <div class="stat-box">
            <h4>Day 1</h4>
            <p>CURRENT MODULE</p>
        </div>
        <div class="stat-box">
            <h4>90D</h4>
            <p>ELITE ROADMAP</p>
        </div>
        <div class="stat-box">
            <h4>SAFE</h4>
            <p>INTENSITY RATING</p>
        </div>
    </div>

    <div class="session-card-vip">
        <div class="v-preview">
            <video muted loop>
                <source src="Timer.mp4" type="video/mp4">
            </video>
        </div>
        <div class="v-details">
            <h3>Full Body Renewal Flow</h3>
            <p>A meditative 15-minute sequence focusing on lymphatic flow and gentle joint lubrication to combat post-treatment stiffness.</p>
            <div class="unlock-tag"><i class="fas fa-check-circle" style="color: var(--vip-purple);"></i> FULL VIP ACCESS UNLOCKED</div>
        </div>
    </div>

    <div class="session-card-vip">
        <div class="v-preview">
            <video muted loop>
                <source src="Timer.mp4" type="video/mp4">
            </video>
        </div>
        <div class="v-details">
            <h3>Restorative Sleep Prep</h3>
            <p>Specific evening drills designed to reduce neuropathy pain and calm the nervous system for deep recovery sleep.</p>
            <div class="unlock-tag"><i class="fas fa-check-circle" style="color: var(--vip-purple);"></i> FULL VIP ACCESS UNLOCKED</div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.session-card-vip').forEach(card => {
    const video = card.querySelector('video');
    card.addEventListener('mouseenter', () => video.play());
    card.addEventListener('mouseleave', () => { video.pause(); video.currentTime = 0; });
});
</script>

<?php include "footer.php"; ?>
