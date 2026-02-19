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
    header("Location: heart-attack.php"); // Send to upsell page
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-gold: #ffd700;
        --vip-bg: #0a0a0a;
        --card-bg: #1a1a1a;
        --pink: #ff007f;
    }

    body { background: var(--vip-bg); color: #fff; }

    .premium-header {
        padding: 60px 5%;
        background: linear-gradient(to bottom, #1a1a16, #0a0a0a);
        text-align: center;
        border-bottom: 1px solid #333;
    }

    .vip-badge {
        display: inline-block;
        border: 1px solid var(--vip-gold);
        color: var(--vip-gold);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
        letter-spacing: 2px;
        margin-bottom: 20px;
    }

    .premium-header h1 {
        font-size: 3rem;
        margin-bottom: 15px;
        background: linear-gradient(45deg, #fff, var(--vip-gold));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .main-hub {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .series-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .video-card-premium {
        background: var(--card-bg);
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #222;
        transition: 0.3s;
        position: relative;
    }

    .video-card-premium:hover {
        transform: translateY(-10px);
        border-color: var(--vip-gold);
        box-shadow: 0 10px 30px rgba(255, 215, 0, 0.1);
    }

    .v-thumb {
        aspect-ratio: 16/9;
        background: #000;
        position: relative;
    }

    .v-thumb video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .play-btn {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px; height: 60px;
        background: rgba(255, 215, 0, 0.8);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #000;
        font-size: 1.5rem;
        opacity: 0;
        transition: 0.3s;
    }

    .video-card-premium:hover .play-btn { opacity: 1; }

    .v-info { padding: 20px; }
    .v-info h3 { font-size: 1.1rem; margin-bottom: 10px; color: #eee; }
    .v-info span { color: #666; font-size: 0.85rem; display: block; }

    .day-marker {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--pink);
        color: #fff;
        padding: 4px 12px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: bold;
        z-index: 2;
    }

    .progression-bar {
        background: #222;
        height: 6px;
        border-radius: 3px;
        margin-top: 15px;
        overflow: hidden;
    }

    .progression-fill {
        background: var(--vip-gold);
        height: 100%;
        width: 0%;
        transition: 1s;
    }

    .sidebar-stats {
        background: #111;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 40px;
        display: flex;
        justify-content: space-around;
        align-items: center;
        border: 1px solid #222;
    }

    .stat-item { text-align: center; }
    .stat-item h4 { font-size: 2rem; color: var(--vip-gold); }
    .stat-item p { color: #777; font-size: 0.8rem; text-transform: uppercase; }

    @media (max-width: 768px) {
        .premium-header h1 { font-size: 2.2rem; }
    }
</style>

<div class="premium-header">
    <div class="vip-badge"><i class="fas fa-crown"></i> VIP ACCESS</div>
    <h1>Cardiac Revive: The 30-Day Elite Track</h1>
    <p style="color: #888; max-width: 600px; margin: 0 auto;">Welcome to your personalized recovery hub. Follow the sessions in order for optimal heart health and strength rebuilding.</p>
</div>

<div class="main-hub">
    <div class="sidebar-stats">
        <div class="stat-item">
            <h4>0/30</h4>
            <p>SESSIONS DONE</p>
        </div>
        <div class="stat-item">
            <h4>150</h4>
            <p>MINUTES RECOVERED</p>
        </div>
        <div class="stat-item">
            <h4>VIP</h4>
            <p>PLAN STATUS</p>
        </div>
    </div>

    <h2 style="margin-bottom: 20px; font-size: 1.5rem; color: #fff; border-left: 4px solid var(--vip-gold); padding-left: 15px;">WEEK 1: GENTLE ACTIVATION</h2>
    
    <div class="series-grid">
        <?php
$videos = [
    ["day" => 1, "title" => "Rhythmic Breathing & Flow", "time" => "5:00"],
    ["day" => 2, "title" => "Seated Circulation Drills", "time" => "5:15"],
    ["day" => 3, "title" => "Lower Limb Gentle Activation", "time" => "4:45"],
    ["day" => 4, "title" => "Upper Body Range of Motion", "time" => "5:30"],
    ["day" => 5, "title" => "Full Body Synchronicity", "time" => "5:00"],
    ["day" => 6, "title" => "Recovery & Meditation", "time" => "6:00"]
];

foreach ($videos as $v): ?>
            <div class="video-card-premium">
                <div class="day-marker">DAY <?php echo $v['day']; ?></div>
                <div class="v-thumb">
                    <video muted loop>
                        <source src="Timer.mp4" type="video/mp4">
                    </video>
                    <div class="play-btn"><i class="fas fa-play"></i></div>
                </div>
                <div class="v-info">
                    <h3><?php echo $v['title']; ?></h3>
                    <span>Intensity: Low • Duration: <?php echo $v['time']; ?></span>
                    <div class="progression-bar">
                        <div class="progression-fill"></div>
                    </div>
                </div>
            </div>
        <?php
endforeach; ?>
    </div>

    <div style="margin-top: 60px; padding: 40px; background: linear-gradient(45deg, #111, #1a1a1a); border-radius: 15px; border: 1px dashed #444; text-align: center;">
        <h3 style="color: var(--vip-gold);">WEEK 2 UNLOCKS IN 3 DAYS</h3>
        <p style="color: #666; margin-top: 10px;">Maintain your streak to stay on track with your cardiac recovery goals.</p>
    </div>
</div>

<script>
// Hover effect to preview videos
document.querySelectorAll('.video-card-premium').forEach(card => {
    const video = card.querySelector('video');
    card.addEventListener('mouseenter', () => video.play());
    card.addEventListener('mouseleave', () => {
        video.pause();
        video.currentTime = 0;
    });
});
</script>

<?php include "footer.php"; ?>
