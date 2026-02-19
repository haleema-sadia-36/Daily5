<?php
session_start();
include "config.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check user subscription
$stmt = mysqli_prepare($conn, "SELECT plan_type, status FROM user_subscriptions WHERE user_id = ? AND status = 'active' ORDER BY created_at DESC LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$subscription = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$subscription) {
    // No active subscription, send them to pricing or treat as free?
    // User request says "create free plan ky lyee...", assuming if no sub, they are free/trial prospect
    header("Location: pricing.php");
    exit();
}

if ($subscription['plan_type'] == 'trial') {
    header("Location: free-videos.php");
}
else {
    header("Location: premium-videos.php");
}
exit();
?>
