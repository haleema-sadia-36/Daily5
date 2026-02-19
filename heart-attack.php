<?php
session_start();
include "config.php";

$user_id = $_SESSION['user_id'] ?? null;
$is_premium = false;

if ($user_id) {
    $stmt = mysqli_prepare($conn, "SELECT plan_type FROM user_subscriptions WHERE user_id = ? AND status = 'active' ORDER BY created_at DESC LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $sub = mysqli_fetch_assoc($result);
    if ($sub && $sub['plan_type'] !== 'trial') {
        $is_premium = true;
    }
    mysqli_stmt_close($stmt);
}

include "header.php";
?>

<style>
    .hero-specialty {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('images/yoga.jpg');
        background-size: cover;
        background-position: center;
        padding: 100px 20px;
        text-align: center;
        color: #fff;
    }

    .hero-specialty h1 {
        font-size: 3.5rem;
        margin-bottom: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .hero-specialty p {
        font-size: 1.25rem;
        max-width: 800px;
        margin: 0 auto 2rem;
        line-height: 1.8;
    }

    .info-section {
        padding: 80px 5%;
        background: #fff;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
    }

    .info-text h2 {
        font-size: 2.5rem;
        color: var(--primary-pink);
        margin-bottom: 2rem;
    }

    .info-text p {
        font-size: 1.1rem;
        color: #555;
        margin-bottom: 1.5rem;
        line-height: 1.7;
    }

    .video-showcase {
        padding: 80px 5%;
        background: #f8f9fa;
        text-align: center;
    }

    .video-main {
        max-width: 900px;
        margin: 40px auto;
        background: #000;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }

    .video-main video {
        width: 100%;
        display: block;
    }

    .premium-lock {
        padding: 40px;
        background: rgba(0,0,0,0.9);
        color: #fff;
        text-align: center;
    }

    .premium-lock i {
        font-size: 3rem;
        color: #ffd700;
        margin-bottom: 1rem;
    }

    .cta-button {
        display: inline-block;
        background: var(--primary-pink);
        color: #fff;
        padding: 1.2rem 3rem;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
        font-size: 1.1rem;
        transition: all 0.3s;
        margin-top: 2rem;
    }

    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(194, 24, 91, 0.3);
    }

    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
        .hero-specialty h1 { font-size: 2.5rem; }
    }
</style>

<section class="hero-specialty">
    <h1>Cardiac Revive Program</h1>
    <p>A specialized 30-day recovery journey designed by leading cardiologists and fitness experts to help you regain your strength safely.</p>
    <?php if (!$is_premium): ?>
        <a href="signup.php" class="cta-button">START MY FREE TRIAL</a>
    <?php
endif; ?>
</section>

<section class="info-section">
    <div class="info-grid">
        <div class="info-text">
            <h2>Why This Program Works</h2>
            <p>After a cardiac event, the road to recovery can feel daunting. Our program focuses on gentle aerobic activation that gradually strengthens the heart muscle without undue stress.</p>
            <p>Each session is just 5 minutes, making it easy to incorporate into your daily routine while providing significant cardiovascular benefits.</p>
            <ul style="list-style: none; margin-top: 2rem;">
                <li style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--primary-pink); margin-right: 10px;"></i> Monitored intensity levels</li>
                <li style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--primary-pink); margin-right: 10px;"></i> Focus on controlled breathing</li>
                <li style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--primary-pink); margin-right: 10px;"></i> Progressive mobility exercises</li>
            </ul>
        </div>
        <div class="info-image">
            <img src="images/yoga.jpg" alt="Heart Health" style="width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        </div>
    </div>
</section>

<section class="video-showcase">
    <h2>Program Preview</h2>
    <p>Watch a sample session from our foundational week.</p>
    
    <div class="video-main">
        <?php if ($is_premium): ?>
            <video controls>
                <source src="Timer.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        <?php
else: ?>
            <div style="position: relative;">
                <video muted>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; flex-direction: column;">
                    <i class="fas fa-lock" style="font-size: 3rem; color: #fff; margin-bottom: 1rem;"></i>
                    <h3 style="color: #fff;">Premium Content</h3>
                    <p style="color: #ccc; margin: 10px 20px;">Upgrade to Premium to unlock the full 30-day Cardiac Revive Program.</p>
                    <a href="payment.php" class="cta-button">UNLOCK ALL VIDEOS</a>
                </div>
            </div>
        <?php
endif; ?>
    </div>
</section>

<?php include "footer.php"; ?>
