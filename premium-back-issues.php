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
    header("Location: back-issues.php");
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-gold: #fbc02d;
        --vip-bg: #111;
        --card-bg: #1e1e1e;
    }

    body { background: var(--vip-bg); color: #fff; }

    .premium-header {
        padding: 80px 5%;
        background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('images/yoga.jpg');
        background-size: cover;
        background-position: center;
        text-align: center;
        border-bottom: 4px solid var(--vip-gold);
    }

    .crown-vip { font-size: 3rem; color: var(--vip-gold); margin-bottom: 20px; text-shadow: 0 0 20px rgba(251, 192, 45, 0.5); }
    .premium-header h1 { font-size: 3.5rem; font-weight: 800; color: #fff; }

    .main-hub {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .back-nav {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-bottom: 50px;
    }

    .nav-pill {
        background: #222;
        color: #777;
        padding: 10px 25px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 700;
        border: 1px solid #333;
        transition: 0.3s;
    }

    .nav-pill.active {
        background: var(--vip-gold);
        color: #000;
        border-color: var(--vip-gold);
    }

    .spine-series {
        display: grid;
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .spine-row {
        background: var(--card-bg);
        border-radius: 15px;
        padding: 25px;
        display: grid;
        grid-template-columns: 350px 1fr 100px;
        gap: 40px;
        align-items: center;
        border: 1px solid #333;
        transition: 0.3s;
    }

    .spine-row:hover { border-color: var(--vip-gold); background: #252525; }

    .v-box { aspect-ratio: 16/9; background: #000; border-radius: 10px; overflow: hidden; }
    .v-box video { width: 100%; height: 100%; object-fit: cover; }

    .v-details h3 { font-size: 1.5rem; margin-bottom: 15px; color: var(--vip-gold); }
    .v-details p { color: #aaa; line-height: 1.6; }

    .play-circle {
        width: 60px; height: 60px;
        border: 2px solid var(--vip-gold);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--vip-gold);
        font-size: 1.2rem;
        cursor: pointer;
        transition: 0.3s;
    }

    .play-circle:hover { background: var(--vip-gold); color: #000; }

    @media (max-width: 992px) {
        .spine-row { grid-template-columns: 1fr; gap: 20px; }
        .v-box { max-width: 450px; margin: 0 auto; }
        .play-circle { margin: 0 auto; }
    }
</style>

<div class="premium-header">
    <div class="crown-vip"><i class="fas fa-crown"></i></div>
    <h1>Spine Alignment Masterclass</h1>
    <p style="color: var(--vip-gold); font-weight: bold; font-size: 1.25rem;">The ultimate 30-day architectural rebuild for your spine.</p>
</div>

<div class="main-hub">
    <div class="back-nav">
        <a href="#" class="nav-pill active">Lower Back</a>
        <a href="#" class="nav-pill">Thoracic / Mid</a>
        <a href="#" class="nav-pill">Neck / Cervical</a>
    </div>

    <div class="spine-series">
        <div class="spine-row">
            <div class="v-box">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
            </div>
            <div class="v-details">
                <h3>The Lumber Lock Reset</h3>
                <p>Advanced rhythmic decompression drills to create space between vertebrae and eliminate nerve impingement.</p>
                <div style="margin-top: 15px; display: flex; gap: 20px; color: #666; font-size: 0.8rem; font-weight: bold;">
                    <span><i class="fas fa-clock"></i> 8 MINS</span>
                    <span><i class="fas fa-signal"></i> INTENSE</span>
                    <span><i class="fas fa-check-circle"></i> CORRECTIVE</span>
                </div>
            </div>
            <div class="play-circle"><i class="fas fa-play"></i></div>
        </div>

        <div class="spine-row">
            <div class="v-box">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
            </div>
            <div class="v-details">
                <h3>Core Corset Activation</h3>
                <p>Building deep transverse abdominis strength to provide a permanent internal support structure for the spine.</p>
                <div style="margin-top: 15px; display: flex; gap: 20px; color: #666; font-size: 0.8rem; font-weight: bold;">
                    <span><i class="fas fa-clock"></i> 12 MINS</span>
                    <span><i class="fas fa-signal"></i> MODERATE</span>
                    <span><i class="fas fa-check-circle"></i> STRENGTH</span>
                </div>
            </div>
            <div class="play-circle"><i class="fas fa-play"></i></div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.spine-row').forEach(row => {
    const video = row.querySelector('video');
    row.addEventListener('mouseenter', () => video.play());
    row.addEventListener('mouseleave', () => { video.pause(); video.currentTime = 0; });
});
</script>

<?php include "footer.php"; ?>
