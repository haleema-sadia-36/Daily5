<?php
session_start();
include "config.php";

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password";
    }
    else {
        // Check user in database
        $stmt = mysqli_prepare($conn, "SELECT id, first_name, last_name, email, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];

                header("Location: dashboard.php");
                exit();
            }
            else {
                $error = "Invalid email or password";
            }
        }
        else {
            $error = "Invalid email or password";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <title>Login - DAILY5</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            padding: 50px 40px;
        }

        .logo {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            color: #333;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .logo span {
            color: #c2185b;
        }

        .login-title {
            text-align: center;
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }

        .login-subtitle {
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-bottom: 30px;
        }

        .social-login {
            margin-bottom: 30px;
        }

        .social-btn {
            width: 100%;
            padding: 14px;
            border: 2px solid #e0e0e0;
            background: #fff;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 15px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .social-btn:hover {
            border-color: #0066cc;
            background: #f8f9fa;
        }

        .social-btn i {
            font-size: 20px;
        }

        .google-btn {
            color: #333;
        }

        .facebook-btn {
            color: #1877f2;
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 1px;
            background: #e0e0e0;
        }

        .divider span {
            background: #fff;
            padding: 0 15px;
            position: relative;
            color: #999;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #0066cc;
        }

        .forgot-password {
            text-align: right;
            margin-bottom: 20px;
        }

        .forgot-password a {
            color: #0066cc;
            text-decoration: none;
            font-size: 13px;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
        }

        .signup-link {
            text-align: center;
            margin-top: 25px;
            color: #666;
            font-size: 14px;
        }

        .signup-link a {
            color: #0066cc;
            text-decoration: none;
            font-weight: bold;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-home a {
            color: #999;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .back-home a:hover {
            color: #0066cc;
        }

        .error-message {
            background: #ffe6e6;
            color: #d00;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid #d00;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            .login-container {
                padding: 40px 25px;
            }

            .logo {
                font-size: 28px;
            }

            .login-title {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo">DAILY<span>5</span></div>
    <h2 class="login-title">Welcome Back!</h2>
    <p class="login-subtitle">Login to continue your health journey</p>

    <?php if ($error): ?>
        <div class="error-message">
            <i class="fa-solid fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
    <?php
endif; ?>

    <!-- Social Login -->
    <div class="social-login">
        <button class="social-btn google-btn" onclick="alert('Google login will be implemented soon!')">
            <i class="fa-brands fa-google"></i>
            Continue with Google
        </button>
        <button class="social-btn facebook-btn" onclick="alert('Facebook login will be implemented soon!')">
            <i class="fa-brands fa-facebook-f"></i>
            Continue with Facebook
        </button>
    </div>

    <div class="divider">
        <span>OR</span>
    </div>

    <!-- Email Login Form -->
    <form method="POST" action="">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>

        <div class="forgot-password">
            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" name="login" class="btn-login">
            Login
        </button>
    </form>

    <div class="signup-link">
        Don't have an account? <a href="signup.php">Sign Up</a>
    </div>

    <div class="back-home">
        <a href="index.php">
            <i class="fa-solid fa-arrow-left"></i> Back to Home
        </a>
    </div>
</div>

</body>
</html>
