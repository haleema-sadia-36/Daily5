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
    header("Location: stroke.php"); // Send to upsell page
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-cyan: #00e5ff;
        --vip-bg: #050a0f;
        --card-bg: #0e1621;
        --accent: #007bff;
    }

    body { background: var(--vip-bg); color: #fff; }

    .premium-header {
        padding: 60px 5%;
        background: linear-gradient(to bottom, #0e1621, #050a0f);
        text-align: center;
        border-bottom: 2px solid var(--vip-cyan);
    }

    .vip-badge {
        display: inline-block;
        background: var(--vip-cyan);
        color: #000;
        padding: 5px 20px;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 900;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .premium-header h1 {
        font-size: 3rem;
        margin-bottom: 15px;
        text-shadow: 0 0 20px rgba(0, 229, 255, 0.3);
    }

    .main-hub {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .series-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .video-card-premium {
        background: var(--card-bg);
        border-radius: 4px;
        overflow: hidden;
        border-left: 4px solid #333;
        transition: 0.3s;
        position: relative;
    }

    .video-card-premium:hover {
        transform: scale(1.02);
        border-left-color: var(--vip-cyan);
        background: #162435;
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

    .v-info { padding: 25px; }
    .v-info h3 { font-size: 1.2rem; margin-bottom: 10px; color: var(--vip-cyan); }
    .v-info p { color: #8899a6; font-size: 0.9rem; line-height: 1.6; }

    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(0, 229, 255, 0.2);
        color: var(--vip-cyan);
        padding: 2px 10px;
        border-radius: 10px;
        font-size: 0.65rem;
        font-weight: bold;
    }

    .sidebar-stats {
        background: #0e1621;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 40px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        text-align: center;
    }

    .stat-box { border-right: 1px solid #333; }
    .stat-box:last-child { border-right: none; }
    .stat-box h4 { font-size: 2rem; color: #fff; }
    .stat-box p { color: var(--vip-cyan); font-size: 0.75rem; letter-spacing: 1px; }

    .module-selector {
        display: flex;
        gap: 20px;
        margin-top: 30px;
        border-bottom: 1px solid #333;
        padding-bottom: 15px;
    }

    .module-tab {
        color: #8899a6;
        text-decoration: none;
        font-weight: bold;
        padding-bottom: 10px;
        position: relative;
    }

    .module-tab.active {
        color: #fff;
    }

    .module-tab.active::after {
        content: '';
        position: absolute;
        bottom: -16px;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--vip-cyan);
    }
</style>

<div class="premium-header">
    <div class="vip-badge">STROKE RECOVERY ELITE</div>
    <h1>Neuro-Mobility Rebuild</h1>
    <p style="color: #8899a6; max-width: 700px; margin: 0 auto;">Your comprehensive neurological rehabilitation roadmap. Designed to restore motor function through targeted neuroplasticity drills.</p>
</div>

<div class="main-hub">
    <div class="sidebar-stats">
        <div class="stat-box">
            <h4>Module 1</h4>
            <p>CURRENT PHASE</p>
        </div>
        <div class="stat-box">
            <h4>0/60</h4>
            <p>TOTAL PROGRESS</p>
        </div>
        <div class="stat-box">
            <h4>Active</h4>
            <p>RECOVERY STATUS</p>
        </div>
    </div>

    <div class="module-selector">
        <a href="#" class="module-tab active">Phase 1: Foundation</a>
        <a href="#" class="module-tab">Phase 2: Coordination</a>
        <a href="#" class="module-tab">Phase 3: Independence</a>
    </div>
    
    <div class="series-grid">
        <?php
$neuro_drills = [
    ["title" => "Mirror Movement Therapy", "desc" => "Engaging contralateral brain regions for unilateral support.", "time" => "8:00"],
    ["title" => "Fine Motor Finger Drills", "desc" => "Improving dexterity and neurological hand-eye coordination.", "time" => "6:30"],
    ["title" => "Balance & Weight Shifting", "desc" => "Core-centric stability drills to prevent falls and build confidence.", "time" => "10:00"],
    ["title" => "Gait Patterning Intro", "desc" => "Re-learning standard walking patterns through repetitive drills.", "time" => "7:45"],
    ["title" => "Facial Symmetry Exercises", "desc" => "Targeted motor neuron stimulation for facial nerve recovery.", "time" => "5:00"],
    ["title" => "Proprioception Basics", "desc" => "Developing body awareness in space through closed-eye drills.", "time" => "9:15"]
];

foreach ($neuro_drills as $drill): ?>
            <div class="video-card-premium">
                <div class="status-badge">UNLOCKED</div>
                <div class="v-thumb">
                    <video muted loop>
                        <source src="Timer.mp4" type="video/mp4">
                    </video>
                </div>
                <div class="v-info">
                    <h3><?php echo $drill['title']; ?></h3>
                    <p><?php echo $drill['desc']; ?></p>
                    <span style="color: #555; font-size: 0.75rem; margin-top: 15px; display: block;">Duration: <?php echo $drill['time']; ?> • Neuro-Intensity: High</span>
                </div>
            </div>
        <?php
endforeach; ?>
    </div>
</div>

<script>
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
