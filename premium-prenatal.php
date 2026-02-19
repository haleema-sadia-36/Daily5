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
    header("Location: prenatal.php");
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-pink: #ff69b4;
        --vip-bg: #fff5f8;
        --card-bg: #ffffff;
    }

    body { background: var(--vip-bg); color: #333; }

    .premium-header {
        padding: 80px 5%;
        background: linear-gradient(rgba(255,105,180,0.1), rgba(255,105,180,0.2));
        text-align: center;
        border-bottom: 2px solid var(--vip-pink);
    }

    .vip-tag {
        background: var(--vip-pink);
        color: #fff;
        padding: 4px 15px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 15px;
        display: inline-block;
    }

    .premium-header h1 {
        font-size: 3rem;
        color: #b01e68;
        margin-bottom: 15px;
    }

    .main-hub {
        max-width: 1100px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .trimester-nav {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 50px;
    }

    .tri-btn {
        padding: 15px 30px;
        background: #fff;
        border: 2px solid #eee;
        border-radius: 10px;
        text-decoration: none;
        color: #666;
        font-weight: bold;
        transition: 0.3s;
    }

    .tri-btn.active {
        background: #b01e68;
        color: #fff;
        border-color: #b01e68;
        box-shadow: 0 5px 15px rgba(176, 30, 104, 0.3);
    }

    .video-timeline {
        position: relative;
        padding-left: 50px;
    }

    .video-timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #ffd1e8;
    }

    .timeline-item {
        background: #fff;
        margin-bottom: 30px;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 30px;
        position: relative;
    }

    .timeline-item::after {
        content: '';
        position: absolute;
        left: -38px;
        top: 30px;
        width: 14px;
        height: 14px;
        background: var(--vip-pink);
        border: 4px solid #fff;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(255,105,180,0.5);
    }

    .v-thumb {
        border-radius: 10px;
        overflow: hidden;
        background: #000;
        aspect-ratio: 16/9;
    }

    .v-thumb video { width: 100%; display: block; }

    .v-content h3 { color: #b01e68; margin-bottom: 15px; }
    .v-content p { color: #666; font-size: 0.95rem; line-height: 1.6; }

    .info-bar {
        display: flex;
        gap: 15px;
        margin-top: 15px;
        font-size: 0.8rem;
        font-weight: bold;
        color: #999;
    }

    .info-bar i { color: var(--vip-pink); }

    @media (max-width: 768px) {
        .timeline-item { grid-template-columns: 1fr; }
        .trimester-nav { flex-direction: column; align-items: stretch; }
    }
</style>

<div class="premium-header">
    <div class="vip-tag"><i class="fas fa-crown"></i> ELITE PRENATAL CARE</div>
    <h1>The Journey To Motherhood</h1>
    <p style="color: #b01e68; font-weight: bold;">Week-by-week exercise guidance for a healthy pregnancy and easy labor.</p>
</div>

<div class="main-hub">
    <div class="trimester-nav">
        <a href="#" class="tri-btn active">1ST TRIMESTER</a>
        <a href="#" class="tri-btn">2ND TRIMESTER</a>
        <a href="#" class="tri-btn">3RD TRIMESTER</a>
    </div>

    <div class="video-timeline">
        <?php
$sessions = [
    ["title" => "Week 6-8: Foundational Breathwork", "desc" => "Engaging the deep core and pelvic floor safely before major physical changes begin.", "time" => "7:00"],
    ["title" => "Week 9-10: Morning Energy Flow", "desc" => "Relieving nausea and fatigue through gentle rhythmic movements.", "time" => "5:30"],
    ["title" => "Week 11-12: Hip Flexor Opening", "desc" => "Preparing the pelvis for future weight distribution changes with specific stretching.", "time" => "8:15"]
];

foreach ($sessions as $s): ?>
            <div class="timeline-item">
                <div class="v-thumb">
                    <video controls muted>
                        <source src="Timer.mp4" type="video/mp4">
                    </video>
                </div>
                <div class="v-content">
                    <h3><?php echo $s['title']; ?></h3>
                    <p><?php echo $s['desc']; ?></p>
                    <div class="info-bar">
                        <span><i class="fas fa-clock"></i> <?php echo $s['time']; ?></span>
                        <span><i class="fas fa-signal"></i> GENTLE</span>
                        <span><i class="fas fa-user-shield"></i> DOCTOR APPROVED</span>
                    </div>
                </div>
            </div>
        <?php
endforeach; ?>
    </div>
</div>

<?php include "footer.php"; ?>
