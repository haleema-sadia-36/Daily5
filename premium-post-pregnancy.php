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
    header("Location: post-pregnancy.php");
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-teal: #1abc9c;
        --vip-dark: #00332d;
    }

    body { background: #f4fcfb; color: #2c3e50; }

    .premium-header {
        padding: 80px 5%;
        background: var(--vip-dark);
        color: #fff;
        text-align: center;
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
    }

    .crown-icon { font-size: 2.5rem; color: var(--vip-teal); margin-bottom: 20px; }
    .premium-header h1 { font-size: 3rem; margin-bottom: 15px; }

    .main-hub {
        max-width: 1200px;
        margin: -40px auto 60px;
        padding: 0 20px;
    }

    .program-overview {
        background: #fff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.05);
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin-bottom: 50px;
    }

    .plan-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 30px;
        transition: 0.3s;
    }

    .plan-card:hover { border-color: var(--vip-teal); box-shadow: 0 10px 30px rgba(26, 188, 156, 0.1); }
    .plan-card h3 { color: var(--vip-dark); margin-bottom: 15px; border-bottom: 2px solid var(--vip-teal); display: inline-block; padding-bottom: 5px; }

    .video-grid-premium {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
    }

    .v-card-vip {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        position: relative;
    }

    .v-card-vip .v-thumb { height: 200px; background: #000; position: relative; }
    .v-card-vip .v-thumb video { width: 100%; height: 100%; object-fit: cover; }
    
    .phase-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(0,0,0,0.7);
        color: var(--vip-teal);
        padding: 5px 12px;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: bold;
        z-index: 2;
    }

    .v-body { padding: 25px; }
    .v-body h4 { font-size: 1.25rem; margin-bottom: 10px; }
    .v-body p { color: #7f8c8d; font-size: 0.9rem; line-height: 1.5; }

    .play-overlay {
        position: absolute;
        inset: 0;
        background: rgba(26, 188, 156, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: 0.3s;
        cursor: pointer;
    }

    .v-card-vip:hover .play-overlay { opacity: 1; }

    @media (max-width: 768px) {
        .program-overview { grid-template-columns: 1fr; }
    }
</style>

<div class="premium-header">
    <div class="crown-icon"><i class="fas fa-crown"></i></div>
    <h1>Post-Natal Rehabilitation</h1>
    <p style="color: var(--vip-teal); font-weight: bold; font-size: 1.2rem;">Expert-led 12-week roadmap to safe and effective recovery.</p>
</div>

<div class="main-hub">
    <div class="program-overview">
        <div class="plan-card">
            <h3>MONTH 1: FOUNDATION</h3>
            <p>Focusing on <strong>re-engaging the transverse abdominis</strong> and repairing the pelvic floor without high-impact strain.</p>
        </div>
        <div class="plan-card">
            <h3>MONTH 2: STRENGTH</h3>
            <p>Introducing compound movements to <strong>build functional capacity</strong> for the demands of motherhood.</p>
        </div>
    </div>

    <h2 style="margin-bottom: 30px; font-weight: 900; color: var(--vip-dark);">CURRENT SESSIONS</h2>

    <div class="video-grid-premium">
        <?php
$postnatal = [
    ["phase" => "CORE REPAIR", "title" => "Diastasis Correction #1", "desc" => "Gentle activation exercises to close the abdominal gap and restore tension.", "time" => "6:00"],
    ["phase" => "PELVIC HEALTH", "title" => "Deep Floor Activation", "desc" => "Advanced kegel and breathing sequences for functional support.", "time" => "8:00"],
    ["phase" => "POSTURE", "title" => "Nurse Relief Flow", "desc" => "Relieving shoulder and back tension caused by repetitive lifting and nursing.", "time" => "5:30"]
];

foreach ($postnatal as $v): ?>
            <div class="v-card-vip">
                <div class="phase-badge"><?php echo $v['phase']; ?></div>
                <div class="v-thumb">
                    <video muted loop>
                        <source src="Timer.mp4" type="video/mp4">
                    </video>
                    <div class="play-overlay"><i class="fas fa-play" style="font-size: 2.5rem; color: #fff;"></i></div>
                </div>
                <div class="v-body">
                    <h4><?php echo $v['title']; ?></h4>
                    <p><?php echo $v['desc']; ?></p>
                    <div style="margin-top: 15px; font-size: 0.8rem; color: var(--vip-teal); font-weight: bold;">
                        <i class="far fa-clock"></i> <?php echo $v['time']; ?> • EXPERT LED
                    </div>
                </div>
            </div>
        <?php
endforeach; ?>
    </div>
</div>

<script>
document.querySelectorAll('.v-card-vip').forEach(card => {
    const video = card.querySelector('video');
    card.addEventListener('mouseenter', () => video.play());
    card.addEventListener('mouseleave', () => {
        video.pause();
        video.currentTime = 0;
    });
});
</script>

<?php include "footer.php"; ?>
