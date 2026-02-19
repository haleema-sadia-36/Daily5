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
    header("Location: leg-issues.php");
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-cyan: #00e5ff;
        --vip-bg: #121212;
        --card-bg: #1e1e1e;
    }

    body { background: var(--vip-bg); color: #fff; }

    .premium-header {
        padding: 80px 5%;
        background: linear-gradient(135deg, #001a1a, #121212);
        text-align: center;
        border-bottom: 2px solid var(--vip-cyan);
    }

    .vip-badge {
        display: inline-block;
        background: var(--vip-cyan);
        color: #000;
        padding: 6px 20px;
        border-radius: 4px;
        font-weight: 900;
        text-transform: uppercase;
        font-size: 0.75rem;
        margin-bottom: 20px;
    }

    .premium-header h1 { font-size: 3.5rem; letter-spacing: -1px; }

    .main-hub {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .program-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-bottom: 50px;
    }

    .stat-card {
        background: #1a1a1a;
        padding: 30px;
        border-radius: 12px;
        text-align: center;
        border: 1px solid #333;
    }

    .stat-card h4 { color: var(--vip-cyan); font-size: 2rem; margin-bottom: 5px; }
    .stat-card p { color: #666; font-size: 0.7rem; font-weight: bold; text-transform: uppercase; }

    .video-grid-premium {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
    }

    .v-card-vip {
        background: #1a1a1a;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #333;
        transition: 0.3s;
    }

    .v-card-vip:hover { border-color: var(--vip-cyan); transform: translateY(-5px); }

    .v-thumb-vip { aspect-ratio: 16/9; background: #000; position: relative; }
    .v-thumb-vip video { width: 100%; height: 100%; object-fit: cover; }

    .play-btn-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 229, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: 0.3s;
    }

    .v-card-vip:hover .play-btn-overlay { opacity: 1; }

    .v-body-vip { padding: 25px; }
    .v-body-vip h3 { color: #fff; margin-bottom: 10px; font-size: 1.2rem; }
    .v-body-vip p { color: #888; font-size: 0.9rem; line-height: 1.5; }

    .v-meta {
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
        font-size: 0.75rem;
        font-weight: 800;
        color: var(--vip-cyan);
        text-transform: uppercase;
    }

    @media (max-width: 768px) {
        .program-stats { grid-template-columns: 1fr; }
    }
</style>

<div class="premium-header">
    <div class="vip-badge"><i class="fas fa-crown"></i> ELITE RECOVERY</div>
    <h1>Leg & Knee Master Track</h1>
    <p style="color: #666; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">High-end mobility and corrective drills for the ultimate lower body performance.</p>
</div>

<div class="main-hub">
    <div class="program-stats">
        <div class="stat-card">
            <h4>Phase 1</h4>
            <p>ACTIVE MODULE</p>
        </div>
        <div class="stat-card">
            <h4>0/45</h4>
            <p>SESSIONS REACHED</p>
        </div>
        <div class="stat-card">
            <h4>Elite</h4>
            <p>ACCESS TIER</p>
        </div>
    </div>

    <div class="video-grid-premium">
        <div class="v-card-vip">
            <div class="v-thumb-vip">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
                <div class="play-btn-overlay"><i class="fas fa-play" style="font-size: 2rem; color: #fff;"></i></div>
            </div>
            <div class="v-body-vip">
                <h3>Knee Shield Activation</h3>
                <p>Specific VMO and gluteus medius drills to provide absolute stability to the knee joint.</p>
                <div class="v-meta">
                    <span><i class="fas fa-clock"></i> 7 MINS</span>
                    <span>INTENSITY: MED</span>
                </div>
            </div>
        </div>

        <div class="v-card-vip">
            <div class="v-thumb-vip">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
                <div class="play-btn-overlay"><i class="fas fa-play" style="font-size: 2rem; color: #fff;"></i></div>
            </div>
            <div class="v-body-vip">
                <h3>Ankle Pivot Mobility</h3>
                <p>Deep dorsiflexion work and joint spacing exercises for fluid, pain-free walking patterns.</p>
                <div class="v-meta">
                    <span><i class="fas fa-clock"></i> 6 MINS</span>
                    <span>INTENSITY: LOW</span>
                </div>
            </div>
        </div>

        <div class="v-card-vip">
            <div class="v-thumb-vip">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
                <div class="play-btn-overlay"><i class="fas fa-play" style="font-size: 2rem; color: #fff;"></i></div>
            </div>
            <div class="v-body-vip">
                <h3>Quad Power Rebuild</h3>
                <p>Isometric and slow-eccentric loading to build muscle mass safely after injury or surgery.</p>
                <div class="v-meta">
                    <span><i class="fas fa-clock"></i> 10 MINS</span>
                    <span>INTENSITY: HIGH</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.v-card-vip').forEach(card => {
    const video = card.querySelector('video');
    card.addEventListener('mouseenter', () => video.play());
    card.addEventListener('mouseleave', () => { video.pause(); video.currentTime = 0; });
});
</script>

<?php include "footer.php"; ?>
