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
    header("Location: wheelchair.php");
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-steel: #bdc3c7;
        --vip-blue: #3498db;
        --vip-dark: #2c3e50;
    }

    body { background: #000; color: #fff; }

    .premium-header {
        padding: 80px 5%;
        background: linear-gradient(135deg, #2c3e50, #000);
        text-align: center;
        border-bottom: 1px solid #444;
    }

    .vip-icon { font-size: 2.5rem; color: var(--vip-blue); margin-bottom: 20px; }
    .premium-header h1 { font-size: 3.5rem; font-weight: 900; letter-spacing: -2px; }

    .main-hub {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .track-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
    }

    .track-card-premium {
        background: #111;
        border: 2px solid #222;
        border-radius: 20px;
        padding: 40px;
        transition: 0.4s;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .track-card-premium::after {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 4px; height: 100%;
        background: var(--vip-blue);
    }

    .track-card-premium:hover {
        border-color: var(--vip-blue);
        background: #161616;
        transform: translateY(-5px);
    }

    .track-card-premium h3 { font-size: 1.8rem; margin-bottom: 15px; color: var(--vip-blue); }
    .track-card-premium p { color: #888; margin-bottom: 30px; line-height: 1.6; }

    .v-holder {
        background: #000;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 25px;
        aspect-ratio: 16/9;
    }

    .v-holder video { width: 100%; height: 100%; object-fit: cover; }

    .action-btn {
        background: var(--vip-blue);
        color: #fff;
        padding: 12px 35px;
        border-radius: 99px;
        text-decoration: none;
        font-weight: 900;
        text-transform: uppercase;
        font-size: 0.85rem;
        transition: 0.3s;
    }

    .action-btn:hover { background: #fff; color: var(--vip-blue); }

    .stats-panel {
        display: flex;
        justify-content: center;
        gap: 60px;
        margin-bottom: 50px;
        background: rgba(52, 152, 219, 0.1);
        padding: 30px;
        border-radius: 15px;
    }

    .stat-circle { text-align: center; }
    .stat-circle h4 { font-size: 2.5rem; color: #fff; }
    .stat-circle p { color: var(--vip-blue); font-size: 0.7rem; font-weight: bold; }
</style>

<div class="premium-header">
    <div class="vip-icon"><i class="fas fa-wheelchair"></i></div>
    <h1>Seated Power: VIP Track</h1>
    <p style="color: #999; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Elite upper body and core mobility for professional-level seated conditioning.</p>
</div>

<div class="main-hub">
    <div class="stats-panel">
        <div class="stat-circle">
            <h4>Ph. 1</h4>
            <p>ACTIVE MODULE</p>
        </div>
        <div class="stat-circle">
            <h4>0/45</h4>
            <p>SERIES GOAL</p>
        </div>
        <div class="stat-circle">
            <h4>VIP</h4>
            <p>PORTAL ACCESS</p>
        </div>
    </div>

    <div class="track-grid">
        <div class="track-card-premium">
            <div class="v-holder">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
            </div>
            <h3>Shoulder Armor Elite</h3>
            <p>Intense isometric holds and rotational mobility to build bulletproof shoulder health.</p>
            <a href="#" class="action-btn">ENTER SESSION</a>
        </div>
        <div class="track-card-premium">
            <div class="v-holder">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
            </div>
            <h3>Core Shield Seated</h3>
            <p>Deep trunk rotation and seated balance drills to build elite core-to-arm power transfer.</p>
            <a href="#" class="action-btn">ENTER SESSION</a>
        </div>
        <div class="track-card-premium">
            <div class="v-holder">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
            </div>
            <h3>Combat Cardio Seated</h3>
            <p>High-intensity upper body rhythmic drills designed to max out cardiovascular output.</p>
            <a href="#" class="action-btn">ENTER SESSION</a>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.v-holder video').forEach(v => {
    v.parentElement.parentElement.addEventListener('mouseenter', () => v.play());
    v.parentElement.parentElement.addEventListener('mouseleave', () => { v.pause(); v.currentTime = 0; });
});
</script>

<?php include "footer.php"; ?>
