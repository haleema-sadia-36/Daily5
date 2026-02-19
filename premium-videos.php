<?php
session_start();
include "config.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$first_name = $_SESSION['first_name'] ?? 'User';

// Fetch user's selected injuries
$stmt = mysqli_prepare($conn, "SELECT injury_name FROM user_injuries WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user_injuries = [];
while ($row = mysqli_fetch_assoc($result)) {
    $user_injuries[] = $row['injury_name'];
}
mysqli_stmt_close($stmt);

// Premium video tracks mapping
$premium_tracks = [
    "Heart attack" => [
        "name" => "Cardiac Revive Program",
        "videos" => [
            ["title" => "Day 1: Breath & Flow", "video" => "Timer.mp4"],
            ["title" => "Day 2: Endurance Start", "video" => "Timer.mp4"],
            ["title" => "Day 3: Heart Strength", "video" => "Timer.mp4"]
        ]
    ],
    "Back issues" => [
        "name" => "Spine Alignment Pro",
        "videos" => [
            ["title" => "Lumber Support Basics", "video" => "Timer.mp4"],
            ["title" => "Corrective Posture", "video" => "Timer.mp4"],
            ["title" => "Core Stability", "video" => "Timer.mp4"]
        ]
    ],
    "Leg issues" => [
        "name" => "Lower Limb Recovery",
        "videos" => [
            ["title" => "Joint Mobility", "video" => "Timer.mp4"],
            ["title" => "Muscle Activation", "video" => "Timer.mp4"],
            ["title" => "Balance Mastery", "video" => "Timer.mp4"]
        ]
    ]
    // Add more as needed
];
?>
<?php include "header.php"; ?>

<div class="container">
    <div class="header-section">
        <p>Expert-Led Recovery Programs</p>
        <h1>Welcome Back, <?php echo htmlspecialchars($first_name); ?></h1>
        <div style="margin-top: 1rem;"><span class="vip-badge"><i class="fas fa-crown"></i> VIP Premium Member</span></div>
    </div>

    <?php if (empty($user_injuries)): ?>
        <div class="coming-soon">
            <h2>Start your journey</h2>
            <p>Tell us where it hurts, and we'll build your elite recovery track.</p>
            <a href="select.php" style="background: var(--primary); color: white; padding: 1rem 2.5rem; border-radius: 99px; text-decoration: none; display: inline-block; margin-top: 2rem; font-weight: 800;">Set My Goals</a>
        </div>
    <?php
else: ?>
        <?php foreach ($user_injuries as $injury): ?>
            <?php if (isset($premium_tracks[$injury])): ?>
                <div class="track-section">
                    <div class="track-title">
                        <h2><?php echo $premium_tracks[$injury]['name']; ?></h2>
                        <span class="vip-badge" style="background: transparent; border: 1px solid var(--accent); color: var(--accent);">FULL ACCESS</span>
                    </div>
                    <div class="video-scroll">
                        <?php foreach ($premium_tracks[$injury]['videos'] as $video): ?>
                            <div class="video-card">
                                <div class="video-thumb">
                                    <video>
                                        <source src="<?php echo $video['video']; ?>" type="video/mp4">
                                    </video>
                                    <div class="play-overlay"><i class="fas fa-play"></i></div>
                                </div>
                                <div class="card-content">
                                    <h3><?php echo $video['title']; ?></h3>
                                    <span>5 Minutes • High Intensity • Personal Trainer Led</span>
                                </div>
                            </div>
                        <?php
            endforeach; ?>
                    </div>
                </div>
            <?php
        endif; ?>
        <?php
    endforeach; ?>
        
        <div class="coming-soon">
            <i class="fas fa-magic" style="font-size: 3rem; color: var(--primary); margin-bottom: 1.5rem;"></i>
            <h3>More tracks coming next week</h3>
            <p>Our trainers are working on advanced "Post-Recovery" tracks for your selected areas.</p>
        </div>
    <?php
endif; ?>
</div>

<script>
// Simple video hover play for premium feel
document.querySelectorAll('video').forEach(v => {
    v.addEventListener('mouseenter', () => v.play());
    v.addEventListener('mouseleave', () => {
        v.pause();
        v.currentTime = 0;
    });
});
</script>

<?php include "footer.php"; ?>
