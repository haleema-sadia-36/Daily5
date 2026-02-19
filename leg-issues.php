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
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('images/yoga.jpg');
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
        color: #00e5ff;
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
        color: #006064;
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
        background: #e0f7fa;
        text-align: center;
    }

    .video-main {
        max-width: 900px;
        margin: 40px auto;
        background: #000;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .video-main video {
        width: 100%;
        display: block;
    }

    .cta-button {
        display: inline-block;
        background: #00bcd4;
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
        box-shadow: 0 10px 20px rgba(0, 188, 212, 0.3);
    }

    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
        .hero-specialty h1 { font-size: 2.5rem; }
    }
</style>

<section class="hero-specialty">
    <h1>Lower Limb Recovery</h1>
    <p>Focused rehabilitation for knee, ankle, and leg issues to restore mobility and build lower body resilience.</p>
    <?php if (!$is_premium): ?>
        <a href="signup.php" class="cta-button">START MY FREE TRIAL</a>
    <?php
endif; ?>
</section>

<section class="info-section">
    <div class="info-grid">
        <div class="info-image">
            <img src="images/yoga.jpg" alt="Leg issues" style="width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        </div>
        <div class="info-text">
            <h2>Building Strong Steps</h2>
            <p>Leg issues often stem from muscle imbalances. Our program targets the supporting muscles around your joints, providing the stability needed for everyday movement.</p>
            <p>Whether you're recovering from surgery or managing chronic joint pain, these 5-minute drills are your path back to active living.</p>
            <ul style="list-style: none; margin-top: 2rem;">
                <li style="margin-bottom: 1rem;"><i class="fas fa-walking" style="color: #00bcd4; margin-right: 10px;"></i> Knee stabilization techniques</li>
                <li style="margin-bottom: 1rem;"><i class="fas fa-walking" style="color: #00bcd4; margin-right: 10px;"></i> Ankle mobility and strength</li>
                <li style="margin-bottom: 1rem;"><i class="fas fa-walking" style="color: #00bcd4; margin-right: 10px;"></i> Quad and hamstring balance</li>
            </ul>
        </div>
    </div>
</section>

<section class="video-showcase">
    <h2>Joint Mobility Flow</h2>
    <p>Follow along with this low-impact lower body sequence.</p>
    
    <div class="video-main">
        <?php if ($is_premium): ?>
            <video controls>
                <source src="Timer.mp4" type="video/mp4">
            </video>
        <?php
else: ?>
            <div style="position: relative;">
                <video muted>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); display: flex; align-items: center; justify-content: center; flex-direction: column; color: #fff;">
                    <i class="fas fa-lock" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3>Full Recovery Track</h3>
                    <p style="margin: 10px 20px;">Unlock the complete 45-day lower body rebuild.</p>
                    <a href="payment.php" class="cta-button">UPGRADE NOW</a>
                </div>
            </div>
        <?php
endif; ?>
    </div>
</section>

<?php include "footer.php"; ?>
