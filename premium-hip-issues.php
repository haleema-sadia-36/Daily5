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
    header("Location: hip-issues.php");
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-orange: #ff5722;
        --vip-bg: #0c0805;
        --card-bg: #1a1512;
    }

    body { background: var(--vip-bg); color: #fff; }

    .premium-header {
        padding: 80px 5%;
        background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.9)), url('images/yoga.jpg');
        background-size: cover;
        text-align: center;
        border-bottom: 2px solid var(--vip-orange);
    }

    .vip-tag {
        display: inline-block;
        border: 2px solid var(--vip-orange);
        color: var(--vip-orange);
        padding: 4px 20px;
        border-radius: 99px;
        font-weight: 900;
        text-transform: uppercase;
        font-size: 0.7rem;
        margin-bottom: 20px;
    }

    .premium-header h1 { font-size: 3.5rem; color: #fff; }

    .main-hub {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .hip-grid-premium {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
        gap: 40px;
    }

    .hip-card-vip {
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #333;
        transition: 0.4s;
    }

    .hip-card-vip:hover { border-color: var(--vip-orange); transform: translateY(-10px); box-shadow: 0 15px 40px rgba(255, 87, 34, 0.2); }

    .v-area { height: 220px; background: #000; position: relative; }
    .v-area video { width: 100%; height: 100%; object-fit: cover; }

    .v-caption { padding: 30px; }
    .v-caption h3 { font-size: 1.5rem; margin-bottom: 15px; color: var(--vip-orange); }
    .v-caption p { color: #999; line-height: 1.7; font-size: 1rem; }

    .play-trigger {
        position: absolute;
        bottom: 20px; right: 20px;
        width: 50px; height: 50px;
        background: var(--vip-orange);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.2rem;
    }

    .metrics {
        display: flex;
        gap: 30px;
        justify-content: center;
        margin-bottom: 60px;
    }

    .metric-item { text-align: center; }
    .metric-item h4 { font-size: 2.5rem; color: #fff; }
    .metric-item p { color: var(--vip-orange); font-size: 0.75rem; font-weight: bold; }
</style>

<div class="premium-header">
    <div class="vip-tag">VIP HIP MASTERY</div>
    <h1>Hip Pillar Architecture</h1>
    <p style="color: #666; font-size: 1.2rem; max-width: 600px; margin: 20px auto;">Rebuilding the core of your movement through elite glute and pelvic stabilization.</p>
</div>

<div class="main-hub">
    <div class="metrics">
        <div class="metric-item">
            <h4>3D</h4>
            <p>RANGE FOCUS</p>
        </div>
        <div class="metric-item">
            <h4>0/30</h4>
            <p>PROGRESSION</p>
        </div>
        <div class="metric-item">
            <h4>ELITE</h4>
            <p>TIER STATUS</p>
        </div>
    </div>

    <div class="hip-grid-premium">
        <div class="hip-card-vip">
            <div class="v-area">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
                <div class="play-trigger"><i class="fas fa-play"></i></div>
            </div>
            <div class="v-caption">
                <h3>90/90 Hip Reset</h3>
                <p>The gold standard for internal and external rotation recovery. Essential for long-term joint health.</p>
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #333; font-size: 0.8rem; font-weight: 800; color: var(--vip-orange);">
                    <i class="fas fa-bolt"></i> HIGH MOBILITY FOCUS
                </div>
            </div>
        </div>

        <div class="hip-card-vip">
            <div class="v-area">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
                <div class="play-trigger"><i class="fas fa-play"></i></div>
            </div>
            <div class="v-caption">
                <h3>V-Sit Glute Activation</h3>
                <p>Targeted training for the posterior chain to take the load off your lower back and knees.</p>
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #333; font-size: 0.8rem; font-weight: 800; color: var(--vip-orange);">
                    <i class="fas fa-bolt"></i> STRENGTH FOUNDATION
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.hip-card-vip').forEach(card => {
    const video = card.querySelector('video');
    card.addEventListener('mouseenter', () => video.play());
    card.addEventListener('mouseleave', () => { video.pause(); video.currentTime = 0; });
});
</script>

<?php include "footer.php"; ?>
