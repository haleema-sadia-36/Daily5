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
        color: #ffb366;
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
        color: #994d00;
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
        background: #fff9f2;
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
        background: #cc6600;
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
        box-shadow: 0 10px 20px rgba(204, 102, 0, 0.3);
    }

    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
        .hero-specialty h1 { font-size: 2.5rem; }
    }
</style>

<section class="hero-specialty">
    <h1>Post-Natal Recovery</h1>
    <p>Rebuild your foundation safely with core-rehabilitation and strength training designed specifically for the postpartum body.</p>
    <?php if (!$is_premium): ?>
        <a href="signup.php" class="cta-button">START MY FREE TRIAL</a>
    <?php
endif; ?>
</section>

<section class="info-section">
    <div class="info-grid">
        <div class="info-image">
            <img src="images/yoga.jpg" alt="Post-Natal" style="width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        </div>
        <div class="info-text">
            <h2>Reclaiming Your Strength</h2>
            <p>Every recovery is unique. Our program starts with the basics—breathing and core engagement—and gradually moves into functional movements that help you handle the daily physical demands of motherhood.</p>
            <p>We provide modifications for all stages of post-natal recovery, ensuring you progress at your own pace without risk.</p>
            <ul style="list-style: none; margin-top: 2rem;">
                <li style="margin-bottom: 1rem;"><i class="fas fa-check-double" style="color: #ffb366; margin-right: 10px;"></i> Diastasis Recti safe movements</li>
                <li style="margin-bottom: 1rem;"><i class="fas fa-check-double" style="color: #ffb366; margin-right: 10px;"></i> Postural correction for nursing</li>
                <li style="margin-bottom: 1rem;"><i class="fas fa-check-double" style="color: #ffb366; margin-right: 10px;"></i> Progressive core rebuilding</li>
            </ul>
        </div>
    </div>
</section>

<section class="video-showcase">
    <h2>Foundational Breathing</h2>
    <p>Begin your recovery with this essential core-connection exercise.</p>
    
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
                    <i class="fas fa-medal" style="font-size: 3rem; color: #ffd700; margin-bottom: 1rem;"></i>
                    <h3>Expert Post-Natal Series</h3>
                    <p style="margin: 10px 20px;">Unlock our 12-week rehabilitation roadmap.</p>
                    <a href="payment.php" class="cta-button">GET FULL ACCESS</a>
                </div>
            </div>
        <?php
endif; ?>
    </div>
</section>

<?php include "footer.php"; ?>
