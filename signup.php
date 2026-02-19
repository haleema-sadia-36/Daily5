<?php
session_start();
include "config.php";

$error = "";
$success = "";

if (isset($_POST['submit'])) {
  $first_name = trim($_POST['first_name']);
  $last_name = trim($_POST['last_name']);
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);
  $birth_year = intval($_POST['birth_year']);
  $gender = $_POST['gender'];

  // Validate inputs
  if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
    $error = "All fields are required";
  }
  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email format";
  }
  elseif (strlen($password) < 6) {
    $error = "Password must be at least 6 characters";
  }
  else {
    // Check if email already exists
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
      $error = "Email already registered";
    }
    else {
      // Hash password
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);

      // Insert user into database using prepared statement
      $stmt = mysqli_prepare($conn, "INSERT INTO users (first_name, last_name, email, password, birth_year, gender) VALUES (?, ?, ?, ?, ?, ?)");
      mysqli_stmt_bind_param($stmt, "ssssss", $first_name, $last_name, $email, $hashed_password, $birth_year, $gender);

      if (mysqli_stmt_execute($stmt)) {
        $success = "Registration successful! Redirecting to activity selection...";
        $user_id = mysqli_insert_id($conn);

        // Store user_id in session for next page
        $_SESSION['temp_user_id'] = $user_id;

        // Redirect after 2 seconds
        header("refresh:2;url=register.php");
      }
      else {
        $error = "Registration failed. Please try again.";
      }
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
    <title>Daily5 – Get Started</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
        }
        
        :root {
            --pink: #a50063;
        }
        
        /* HEADER */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
            border-bottom: 1px solid #ddd;
            background: #fff;
        }

        .logo {
            font-size: 28px;
            letter-spacing: 2px;
            font-weight: bold;
        }

        .logo span {
            color: var(--pink);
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
        
        /* CONTAINER */
        .container {
            width: 90%;
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        
        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, #8e2de2, #c31432);
            color: #fff;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 4px;
            font-weight: bold;
        }
        
        button:hover {
            opacity: 0.9;
        }
        
        .msg {
            text-align: center;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 4px;
        }
        
        .error {
            background: #ffe6e6;
            color: #d00;
            border: 1px solid #d00;
        }
        
        .success {
            background: #e6ffe6;
            color: #0a0;
            border: 1px solid #0a0;
        }
        
        /* FOOTER */
        footer {
            background: linear-gradient(135deg, #111, #333);
            color: #bbb;
            text-align: center;
            padding: 40px 20px;
            margin-top: 40px;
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
            margin: 0 8px;
        }

        .copy {
            font-size: 11px;
            color: #777;
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
                flex-direction: column;
                align-items: flex-start;
            }
            
            nav {
                margin-top: 10px;
                width: 100%;
            }
            
            .container {
                padding: 20px;
                margin: 20px auto;
            }
        }
        
        @media (max-width: 480px) {
            .logo {
                font-size: 24px;
            }
            
            nav {
                flex-direction: column;
            }
            
            nav a {
                width: 100%;
                padding: 8px 0;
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

    <div class="container">
        <h2>GET STARTED</h2>
        
        <?php if ($error): ?>
            <div class="msg error"><?php echo $error; ?></div>
        <?php
endif; ?>
        
        <?php if ($success): ?>
            <div class="msg success"><?php echo $success; ?></div>
        <?php
endif; ?>

        <form method="POST" action="">
            <input type="text" name="first_name" placeholder="First Name" required value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
            <input type="text" name="last_name" placeholder="Last Name" required value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
            <input type="email" name="email" placeholder="Email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            <input type="password" name="password" placeholder="Password (min 6 characters)" required>

            <select name="birth_year" required>
                <option value="">Birth Year</option>
                <?php
for ($y = date("Y"); $y >= 1950; $y--) {
  $selected = (isset($_POST['birth_year']) && $_POST['birth_year'] == $y) ? 'selected' : '';
  echo "<option value='$y' $selected>$y</option>";
}
?>
            </select>

            <select name="gender" required>
                <option value="">Gender</option>
                <option value="Male" <?php echo(isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo(isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?php echo(isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>

            <button type="submit" name="submit">SUBMIT</button>
        </form>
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

</body>
</html>

