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
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('images/yoga.jpg');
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
        color: #ff99cc;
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
        color: #b30059;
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
        background: #fff5f8;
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
        background: #e60073;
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
        box-shadow: 0 10px 20px rgba(230, 0, 115, 0.3);
    }

    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
        .hero-specialty h1 { font-size: 2.5rem; }
    }
</style>

<section class="hero-specialty">
    <h1>Prenatal Vitality</h1>
    <p>Safe, low-impact movements designed to support your body through every trimester, focusing on pelvic floor health and gentle mobility.</p>
    <?php if (!$is_premium): ?>
        <a href="signup.php" class="cta-button">START MY FREE TRIAL</a>
    <?php
endif; ?>
</section>

<section class="info-section">
    <div class="info-grid">
        <div class="info-text">
            <h2>Exercise with Confidence</h2>
            <p>Our Prenatal Program is built on safety first. We focus on maintaining strength and flexibility while adapting to the physical changes of pregnancy.</p>
            <p>From relieving back tension to preparing your body for labor, these movements are curated to keep you and your baby healthy.</p>
            <ul style="list-style: none; margin-top: 2rem;">
                <li style="margin-bottom: 1rem;"><i class="fas fa-heart" style="color: #ff99cc; margin-right: 10px;"></i> Pelvic floor strengthening</li>
                <li style="margin-bottom: 1rem;"><i class="fas fa-heart" style="color: #ff99cc; margin-right: 10px;"></i> Core stability (diastasis-safe)</li>
                <li style="margin-bottom: 1rem;"><i class="fas fa-heart" style="color: #ff99cc; margin-right: 10px;"></i> Lower back relief stretches</li>
            </ul>
        </div>
        <div class="info-image">
            <img src="images/yoga.jpg" alt="Prenatal" style="width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        </div>
    </div>
</section>

<section class="video-showcase">
    <h2>1st Trimester Flow</h2>
    <p>Try this gentle foundational sequence for morning energy.</p>
    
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
                    <h3>Unlock All Trimesters</h3>
                    <p style="margin: 10px 20px;">Join Premium for full week-by-week prenatal guidance.</p>
                    <a href="payment.php" class="cta-button">UPGRADE NOW</a>
                </div>
            </div>
        <?php
endif; ?>
    </div>
</section>

<?php include "footer.php"; ?>
