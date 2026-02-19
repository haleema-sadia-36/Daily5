<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$sub_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch subscription details
$stmt = mysqli_prepare($conn, "SELECT * FROM user_subscriptions WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $sub_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$sub = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$sub) {
    header("Location: dashboard.php");
    exit();
}

// Format details
$plan_name = ($sub['plan_type'] == 'monthly') ? "Daily5 Premium - Monthly" : "Daily5 Trial";
$amount = ($sub['plan_type'] == 'monthly') ? "$5.00" : "$0.00";
$payment_method = $sub['card_last_four'] ? "Credit Card (**** " . $sub['card_last_four'] . ")" : "Free Trial";
?>
<?php include "header.php"; ?>

<div class="container">
    <div class="success-icon">
        <i class="fas fa-check-circle"></i>
    </div>
    
    <h1>Payment Successful!</h1>
    
    <div class="receipt-card">
        <div class="receipt-row">
            <span class="label">🧾 Order ID</span>
            <span class="value">#SUB-<?php echo str_pad($sub['id'], 5, '0', STR_PAD_LEFT); ?></span>
        </div>
        <div class="receipt-row">
            <span class="label">📌 Plan Name</span>
            <span class="value"><?php echo htmlspecialchars($plan_name); ?></span>
        </div>
        <div class="receipt-row">
            <span class="label">💰 Amount Paid</span>
            <span class="value"><?php echo $amount; ?></span>
        </div>
        <div class="receipt-row">
            <span class="label">📅 Start Date</span>
            <span class="value"><?php echo date('M d, Y', strtotime($sub['start_date'])); ?></span>
        </div>
        <div class="receipt-row">
            <span class="label">📅 Expiry Date</span>
            <span class="value"><?php echo date('M d, Y', strtotime($sub['end_date'])); ?></span>
        </div>
        <div class="receipt-row">
            <span class="label">💳 Payment Method</span>
            <span class="value"><?php echo htmlspecialchars($payment_method); ?></span>
        </div>
    </div>

    <a href="dashboard.php" class="btn-dashboard">ENTER DASHBOARD</a>
</div>

<?php include "footer.php"; ?>

</body>
</html>
