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

// Sample video mapping (placeholders)
$video_content = [
    "Heart attack" => ["title" => "Heart Health Basics", "video" => "Timer.mp4"],
    "Wheelchair" => ["title" => "Seated Mobility Starter", "video" => "Timer.mp4"],
    "Stroke" => ["title" => "Recovery Foundations", "video" => "Timer.mp4"],
    "Back issues" => ["title" => "Spine Gentle Relief", "video" => "Timer.mp4"],
    "Pregnant (current)" => ["title" => "Prenatal Vitality", "video" => "Timer.mp4"],
    "Leg issues" => ["title" => "Low Impact Leg Work", "video" => "Timer.mp4"],
    "Post-pregnancy" => ["title" => "Gentle Post-Natal", "video" => "Timer.mp4"],
    "Hip issues" => ["title" => "Hip Flexibility Intro", "video" => "Timer.mp4"],
    "Diabetes" => ["title" => "Active Metabolic Control", "video" => "Timer.mp4"],
    "Cancer" => ["title" => "Energy Restoration", "video" => "Timer.mp4"]
];
?>
<?php include "header.php"; ?>

<div class="container">
    <div class="welcome-section">
        <h1>Injury Recovery Library</h1>
        <p>Your personalized starter videos for safe recovery.</p>
    </div>

    <?php if (empty($user_injuries)): ?>
        <div class="no-injuries">
            <i class="fas fa-notes-medical" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
            <h3>No injuries selected</h3>
            <p>Go back to the selection page to personalize your library.</p>
            <a href="select.php" class="upsell-btn" style="background: var(--primary-blue);">Select Injuries</a>
        </div>
    <?php
else: ?>
        <div class="video-grid">
            <?php foreach ($user_injuries as $injury): ?>
                <?php if (isset($video_content[$injury])): ?>
                    <div class="video-card">
                        <div class="video-player">
                            <video controls poster="images/video-thumb.jpg">
                                <source src="<?php echo $video_content[$injury]['video']; ?>" type="video/mp4">
                            </video>
                        </div>
                        <div class="card-body">
                            <span class="injury-tag"><?php echo $injury; ?></span>
                            <h3><?php echo $video_content[$injury]['title']; ?></h3>
                            <p style="font-size: 0.875rem; color: #64748b;">A simple 5-minute foundational exercise for your safety.</p>
                        </div>
                    </div>
                <?php
        endif; ?>
            <?php
    endforeach; ?>
        </div>

        <div class="upsell-card">
            <h2>Unlock the Full Series</h2>
            <p>Our Premium members get access to specialized 30-day recovery tracks, advanced modifications, and 1-on-1 support.</p>
            <a href="payment.php" class="upsell-btn">Upgrade to Premium - $5/mo</a>
        </div>
    <?php
endif; ?>
</div>

<?php include "footer.php"; ?>
