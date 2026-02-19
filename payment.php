<?php
session_start();
include "config.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle form submission
$error = "";
$success = false;

if (isset($_POST['submit_payment']) || isset($_POST['submit_trial'])) {
    $plan_type = isset($_POST['submit_trial']) ? 'trial' : 'monthly';
    $card = trim($_POST['card_number'] ?? "");
    $cvv = trim($_POST['cvv'] ?? "");
    $expiry = trim($_POST['expiry'] ?? "");

    // Clean card number to get last 4 if provided
    $clean_card = str_replace(' ', '', $card);
    $last_four = !empty($clean_card) ? substr($clean_card, -4) : null;

    // Validation: Only required if it's a paid plan OR if they filled something but it's invalid
    if ($plan_type == 'monthly' && (empty($card) || empty($cvv) || empty($expiry))) {
        $error = "Payment details are required for the monthly plan.";
    }
    else {
        $start_date = date('Y-m-d');
        $end_date = ($plan_type == 'trial') ? date('Y-m-d', strtotime('+7 days')) : date('Y-m-d', strtotime('+30 days'));

        $stmt = mysqli_prepare($conn, "INSERT INTO user_subscriptions (user_id, plan_type, start_date, end_date, card_last_four) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "issss", $user_id, $plan_type, $start_date, $end_date, $last_four);
            mysqli_stmt_execute($stmt);
            $sub_id = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);

            header("Location: thank-you.php?id=" . $sub_id);
            exit();
        }
        else {
            $error = "Database error: Unable to save subscription. " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily5 - Secure Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background: #f8f9fa;
            color: #2d3436;
            line-height: 1.6;
        }

        .logo {
            font-size: 28px;
            letter-spacing: 2px;
            font-weight: bold;
            color: #333;
        }

        .logo span {
            color: #a50063;
        }

        /* HEADER */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
            border-bottom: 1px solid #ddd;
            background: #fff;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        nav {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: #555;
            font-size: 14px;
            padding: 6px 10px;
        }

        .login {
            border: 1px solid #ccc;
            padding: 8px 16px;
            border-radius: 4px;
        }

        /* CHECKOUT CONTAINER */

        /* CHECKOUT CONTAINER */
        .checkout-grid {
            max-width: 1000px;
            margin: 50px auto;
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 30px;
            padding: 0 20px;
        }

        .payment-card, .summary-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        h2 {
            font-size: 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        h2 i {
            color: #0b4f9c;
        }

        /* SUMMARY */
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .summary-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .total-row {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #edf2f7;
            font-weight: 800;
            font-size: 18px;
            color: #1a202c;
        }

        .trial-badge {
            background: #e6fffa;
            color: #285e61;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-top: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* FORM */
        .input-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #4a5568;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
        }

        input {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s;
        }

        input:focus {
            outline: none;
            border-color: #0b4f9c;
            box-shadow: 0 0 0 3px rgba(11, 79, 156, 0.1);
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .row .input-group {
            flex: 1;
        }

        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 13px;
            color: #718096;
            margin-top: 25px;
        }

        .secure-badge i {
            color: #38a169;
        }

        .pay-button {
            width: 100%;
            background: linear-gradient(135deg, #0b4f9c 0%, #a50063 100%);
            color: #fff;
            border: none;
            padding: 16px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .trial-btn {
            background: linear-gradient(135deg, #1a202c 0%, #4a5568 100%);
        }

        .pay-now-btn {
            background: linear-gradient(45deg, #b0006d, #7c0049);
            margin-top: 15px;
        }

        .pay-button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .pay-button:active {
            transform: translateY(0);
        }

        .card-icons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            font-size: 24px;
            color: #cbd5e0;
        }

        .card-icons i.active {
            color: #4a5568;
        }

        .error-msg {
            background: #fff5f5;
            color: #c53030;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #c53030;
        }

        /* FOOTER */
        footer {
            background: linear-gradient(135deg, #111, #333);
            color: #bbb;
            text-align: center;
            padding: 40px 20px;
            margin-top: 60px;
        }

        .social {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .social span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: #444;
            color: #fff;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
        }

        .footer-links {
            margin: 20px 0;
            font-size: 13px;
        }

        .footer-links a {
            color: #bbb;
            text-decoration: none;
            margin: 0 5px;
        }

        .copy {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }

        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
            .summary-card {
                order: -1;
            }
            header {
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">DAILY<span>5</span></div>
    <nav>
        <a href="index.php">HOME</a>
        <a href="#">ABOUT</a>
        <a href="#">CHALLENGE SOMEONE YOU LOVE</a>
        <a href="login.php" class="login">LOGIN</a>
    </nav>
</header>

<div class="checkout-grid">
    <!-- LEFT: Payment Form -->
    <div class="payment-card">
        <h2><i class="fas fa-shield-alt"></i> Payment Method</h2>
        
        <?php if ($error): ?>
            <div class="error-msg">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php
endif; ?>

        <form method="POST" id="paymentForm">
            <div class="input-group">
                <label for="card">Card Number</label>
                <div class="input-with-icon">
                    <i class="far fa-credit-card"></i>
                    <input type="text" name="card_number" id="card" placeholder="0000 0000 0000 0000" maxlength="19">
                </div>
            </div>

            <div class="row">
                <div class="input-group">
                    <label for="expiry">Expiry (MM/YY)</label>
                    <div class="input-with-icon">
                        <i class="far fa-calendar-alt"></i>
                        <input type="text" name="expiry" id="expiry" placeholder="MM / YY" maxlength="5">
                    </div>
                </div>
                <div class="input-group">
                    <label for="cvv">CVV</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="text" name="cvv" id="cvv" placeholder="123" maxlength="4">
                    </div>
                </div>
            </div>

            <button type="submit" name="submit_trial" class="pay-button trial-btn">
                Start My 7-Day Free Trial
            </button>

            <button type="submit" name="submit_payment" class="pay-button pay-now-btn">
                Pay $5.00 Monthly Now
            </button>

            <div class="secure-badge">
                <i class="fas fa-lock"></i> Secure 256-bit SSL Encrypted Checkout
            </div>

            <div class="card-icons">
                <i class="fab fa-cc-visa"></i>
                <i class="fab fa-cc-mastercard"></i>
                <i class="fab fa-cc-amex"></i>
                <i class="fab fa-cc-discover"></i>
            </div>
        </form>
    </div>

    <!-- RIGHT: Summary -->
    <div class="summary-card">
        <h2><i class="fas fa-shopping-cart"></i> Order Summary</h2>
        
        <div class="summary-item">
            <span>Daily5 Monthly Membership</span>
            <span>$5.00</span>
        </div>
        
        <div class="summary-item">
            <span>7-Day Free Trial</span>
            <span style="color: #38a169;">-$5.00</span>
        </div>

        <div class="summary-item total-row">
            <span>Amount Due Today</span>
            <span>$0.00</span>
        </div>

        <div class="trial-badge">
            <i class="fas fa-info-circle"></i>
            <span>After your 7-day trial, you'll be charged $5.00/month. Cancel anytime.</span>
        </div>

        <p style="font-size: 13px; color: #718096; margin-top: 25px;">
            By clicking "Start My 7-Day Free Trial", you agree to our <strong>Terms of Service</strong> and <strong>Privacy Policy</strong>.
        </p>
    </div>
</div>

<footer>
    <div class="social">
        <span>f</span>
        <span>t</span>
        <span>in</span>
    </div>

    <div class="footer-links">
        <a href="index.php">HOME</a> |
        <a href="#">ABOUT</a> |
        <a href="#">HOW IT WORKS</a> |
        <a href="#">PRICING</a> |
        <a href="#">TERM OF SERVICES</a> |
        <a href="#">PRIVACY POLICY</a> |
        <a href="#">CONTACT</a>
    </div>

    <div class="copy">
        COPYRIGHT 2015, ALL RIGHT RESERVED
    </div>
</footer>

<script>
    // Simple masking for card number
    document.getElementById('card').addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        let formattedValue = '';
        for (let i = 0; i < value.length; i++) {
            if (i > 0 && i % 4 === 0) {
                formattedValue += ' ';
            }
            formattedValue += value[i];
        }
        e.target.value = formattedValue;
    });

    // Simple masking for expiry
    document.getElementById('expiry').addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 2) {
            e.target.value = value.substring(0, 2) + ' / ' + value.substring(2, 4);
        } else {
            e.target.value = value;
        }
    });

    // Form validation
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        // Find which button was clicked
        const clickedButton = e.submitter ? e.submitter.name : '';
        
        // Skip validation if it's a trial
        if (clickedButton === 'submit_trial') {
            return;
        }

        const card = document.getElementById('card').value.replace(/\s/g, '');
        const cvv = document.getElementById('cvv').value;
        const expiry = document.getElementById('expiry').value;

        if (card.length < 13) {
            e.preventDefault();
            alert("Please enter a valid card number.");
            return;
        }

        if (expiry.length < 5) {
            e.preventDefault();
            alert("Please enter a valid expiry date (MM/YY).");
            return;
        }

        if (cvv.length < 3) {
            e.preventDefault();
            alert("Please enter a valid CVV.");
            return;
        }
    });
</script>

</body>
</html>

