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
    header("Location: other-injuries.php");
    exit();
}

include "header.php";
?>

<style>
    :root {
        --vip-slate: #94a3b8;
        --vip-bg: #0f172a;
        --card-bg: #1e293b;
    }

    body { background: var(--vip-bg); color: #fff; }

    .premium-header {
        padding: 80px 5%;
        background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.9)), url('images/yoga.jpg');
        background-size: cover;
        text-align: center;
        border-bottom: 2px solid #3b82f6;
    }

    .vip-tag {
        display: inline-block;
        background: #3b82f6;
        color: #fff;
        padding: 4px 20px;
        border-radius: 4px;
        font-weight: 800;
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

    .adaptive-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
    }

    .adaptive-card-vip {
        background: #1e293b;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #334155;
        transition: 0.3s;
    }

    .adaptive-card-vip:hover { border-color: #3b82f6; transform: translateY(-5px); box-shadow: 0 10px 30px rgba(59, 130, 246, 0.2); }

    .v-area { aspect-ratio: 16/9; background: #000; position: relative; }
    .v-area video { width: 100%; height: 100%; object-fit: cover; }

    .v-info { padding: 25px; }
    .v-info h3 { font-size: 1.25rem; color: #f8fafc; margin-bottom: 10px; }
    .v-info p { color: #94a3b8; font-size: 0.9rem; line-height: 1.5; }

    .mod-list {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #334155;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .mod-tag {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: bold;
    }

    .stats-bar {
        background: rgba(59, 130, 246, 0.05);
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 50px;
        display: flex;
        justify-content: space-around;
        border: 1px solid #1e293b;
    }

    .stat-item { text-align: center; }
    .stat-item h4 { font-size: 2rem; color: #fff; }
    .stat-item p { color: #3b82f6; font-size: 0.7rem; font-weight: bold; text-transform: uppercase; }
</style>

<div class="premium-header">
    <div class="vip-tag">ADAPTIVE RECOVERY HUB</div>
    <h1>The Elite Foundation</h1>
    <p style="color: #94a3b8; font-size: 1.1rem; max-width: 600px; margin: 20px auto;">A specialized, full-access library of adaptive movements for any injury or physical restriction.</p>
</div>

<div class="main-hub">
    <div class="stats-bar">
        <div class="stat-item">
            <h4>All</h4>
            <p>BODY AREAS</p>
        </div>
        <div class="stat-item">
            <h4>Elite</h4>
            <p>SUPPORT PLAN</p>
        </div>
        <div class="stat-item">
            <h4>Active</h4>
            <p>TRACK STATUS</p>
        </div>
    </div>

    <div class="adaptive-grid">
        <div class="adaptive-card-vip">
            <div class="v-area">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
            </div>
            <div class="v-info">
                <h3>Isometric Joint Stabilization</h3>
                <p>Building strength without range-of-motion stress. Perfect for ligament and tendon recovery.</p>
                <div class="mod-list">
                    <span class="mod-tag">SEATED OPTION</span>
                    <span class="mod-tag">STANDING OPTION</span>
                    <span class="mod-tag">WALL SUPPORT</span>
                </div>
            </div>
        </div>

        <div class="adaptive-card-vip">
            <div class="v-area">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
            </div>
            <div class="v-info">
                <h3>Neuro-Muscular Re-education</h3>
                <p>Specific drills to improve the brain-to-muscle signal after trauma or surgery.</p>
                <div class="mod-list">
                    <span class="mod-tag">CONCENTRATION</span>
                    <span class="mod-tag">PRECISION</span>
                </div>
            </div>
        </div>

        <div class="adaptive-card-vip">
            <div class="v-area">
                <video muted loop>
                    <source src="Timer.mp4" type="video/mp4">
                </video>
            </div>
            <div class="v-info">
                <h3>Fascial Release & Flow</h3>
                <p>Unlocking the connective tissue network to relieve chronic stiffness and improve elasticity.</p>
                <div class="mod-list">
                    <span class="mod-tag">LIGHT</span>
                    <span class="mod-tag">RESTORATIVE</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.v-area video').forEach(v => {
    v.parentElement.parentElement.addEventListener('mouseenter', () => v.play());
    v.parentElement.parentElement.addEventListener('mouseleave', () => { v.pause(); v.currentTime = 0; });
});
</script>

<?php include "footer.php"; ?>
