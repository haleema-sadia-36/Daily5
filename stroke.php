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
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/yoga.jpg');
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
        color: #00d2ff;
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
        color: #003366;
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
        background: #f1f8ff;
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

    .cta-button {
        display: inline-block;
        background: #0066cc;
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
        box-shadow: 0 10px 20px rgba(0, 102, 204, 0.3);
        background: #004d99;
    }

    .card-benefit {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-top: 4px solid #00d2ff;
    }

    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
        .hero-specialty h1 { font-size: 2.5rem; }
    }
</style>

<section class="hero-specialty">
    <h1>Neuro-Mobility Rebuild</h1>
    <p>A gentle, scientifically-backed exercise program focused on neuroplasticity and motor function recovery to help you regain independence.</p>
    <?php if (!$is_premium): ?>
        <a href="signup.php" class="cta-button">START MY FREE TRIAL</a>
    <?php
endif; ?>
</section>

<section class="info-section">
    <div class="info-grid">
        <div class="info-image">
            <img src="images/yoga.jpg" alt="Stroke Recovery" style="width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        </div>
        <div class="info-text">
            <h2>The Brain's Power to Rewire</h2>
            <p>Our Stroke Recovery Program is centered on "forced use" and repetitive patterns that encourage the brain to form new neural pathways around damaged areas.</p>
            <p>Designed for various mobility levels, these exercises focus on balance, coordination, and fine motor control.</p>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 2rem;">
                <div class="card-benefit">
                    <i class="fas fa-brain" style="color: #00d2ff; margin-bottom: 10px;"></i>
                    <h4>Neuro-Focus</h4>
                    <p style="font-size: 0.9rem; margin-bottom: 0;">Targeted cognitive-motor drills.</p>
                </div>
                <div class="card-benefit">
                    <i class="fas fa-balance-scale" style="color: #00d2ff; margin-bottom: 10px;"></i>
                    <h4>Stability</h4>
                    <p style="font-size: 0.9rem; margin-bottom: 0;">Core-centric balance work.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="video-showcase">
    <h2>Foundational Session</h2>
    <p>Follow along with our introductory balance and limb coordination exercise.</p>
    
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
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.75); display: flex; align-items: center; justify-content: center; flex-direction: column; color: #fff;">
                    <i class="fas fa-crown" style="font-size: 3rem; color: #ffd700; margin-bottom: 1rem;"></i>
                    <h3>Neuro-Premium Track</h3>
                    <p style="margin: 10px 20px; color: #eee;">Access the complete 60-day Neuro-Mobility series for full recovery support.</p>
                    <a href="payment.php" class="cta-button">UPGRADE TO UNLOCK</a>
                </div>
            </div>
        <?php
endif; ?>
    </div>
</section>

<?php include "footer.php"; ?>
