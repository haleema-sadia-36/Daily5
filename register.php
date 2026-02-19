<?php
session_start();
include "config.php";

// Get user_id from session (set during signup)
$user_id = isset($_SESSION['temp_user_id']) ? $_SESSION['temp_user_id'] : null;

// Redirect if no user_id
if (!$user_id) {
  header("Location: signup.php");
  exit();
}

$error = "";
$success = "";

// Handle activity level selection
if (isset($_POST['submit_activity'])) {
  if (empty($_POST['activity_level'])) {
    $error = "Please select an activity level to continue";
  }
  else {
    $activity_level = $_POST['activity_level'];

    // Prepare statement
    $stmt = mysqli_prepare($conn, "INSERT INTO user_preferences (user_id, activity_level) VALUES (?, ?)");

    if ($stmt === false) {
      $error = "Database error: " . mysqli_error($conn) . ". Please make sure you have imported database.sql file!";
    }
    else {
      mysqli_stmt_bind_param($stmt, "is", $user_id, $activity_level);

      if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        unset($_SESSION['temp_user_id']);

        // Set user as logged in
        $user_stmt = mysqli_prepare($conn, "SELECT id, first_name, last_name, email FROM users WHERE id = ?");
        mysqli_stmt_bind_param($user_stmt, "i", $user_id);
        mysqli_stmt_execute($user_stmt);
        $user_result = mysqli_stmt_get_result($user_stmt);
        $user = mysqli_fetch_assoc($user_result);
        mysqli_stmt_close($user_stmt);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['email'] = $user['email'];

        header("Location: activity.php");
        exit();
      }
      else {
        $error = "Error saving activity level: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daily5 – Activity Level</title>

  <style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, Helvetica, sans-serif;
}

:root {
  --blue: #0b4f9c;
  --gray: #9c9c9c;
  --pink: #a50063;
}

body {
  background: #f7f7f7;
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

/* MAIN */
main {
  text-align: center;
  padding: 60px 20px;
  max-width: 1200px;
  margin: 0 auto;
}

h1 {
  font-weight: 300;
  font-size: 36px;
  margin-bottom: 15px;
  color: #333;
}

.subtitle {
  color: #666;
  max-width: 700px;
  margin: 0 auto 40px;
  line-height: 1.6;
}

.section-title {
  color: var(--blue);
  margin-bottom: 30px;
  font-size: 24px;
}

/* ACTIVITY CARDS */
.activities {
  display: flex;
  justify-content: center;
  gap: 25px;
  flex-wrap: wrap;
  margin-bottom: 50px;
}

.card {
  width: 220px;
  background: var(--gray);
  color: #fff;
  padding: 25px 15px;
  cursor: pointer;
  transition: all 0.3s ease;
  border-radius: 8px;
  border: 3px solid transparent;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.card.active {
  background: var(--blue);
  border-color: var(--pink);
}

.icon {
  font-size: 48px;
  margin-bottom: 15px;
}

.card h3 {
  font-size: 16px;
  margin-bottom: 10px;
  font-weight: bold;
}

.card p {
  font-size: 13px;
  line-height: 1.5;
}

/* BUTTON */
.next {
  background: linear-gradient(45deg, #b0006d, #7c0049);
  color: #fff;
  border: none;
  padding: 14px 60px;
  font-size: 16px;
  cursor: pointer;
  border-radius: 4px;
  font-weight: bold;
  transition: opacity 0.3s ease;
}

.next:hover {
  opacity: 0.9;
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
  
  main {
    padding: 40px 15px;
  }
  
  h1 {
    font-size: 28px;
  }
  
  .section-title {
    font-size: 20px;
  }
  
  .card {
    width: 100%;
    max-width: 300px;
  }
  
  .next {
    width: 100%;
    max-width: 300px;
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
  
  h1 {
    font-size: 24px;
  }
  
  .card {
    padding: 20px 10px;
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

<main>
  <h1>LET'S GET STARTED</h1>
  <p class="subtitle">
    So that we can customize this challenge to best fit you, please answer a few quick questions:
  </p>

  <?php if (!empty($error)): ?>
    <div style="background: #ffe6e6; color: #d00; padding: 15px; border-radius: 5px; margin: 20px auto; max-width: 800px; border: 1px solid #d00; font-size: 14px;">
      <strong>⚠️ Error:</strong> <?php echo htmlspecialchars($error); ?>
    </div>
  <?php
endif; ?>

  <h2 class="section-title">Level of activity?</h2>

  <form method="POST" action="" id="activityForm">
    <div class="activities">
      <div class="card" data-value="inactive" onclick="selectCard(this, 'inactive')">
        <div class="icon">🪑</div>
        <h3>Pretty inactive</h3>
        <p>I rarely exercise or engage in fitness activities</p>
      </div>

      <div class="card" data-value="somewhat" onclick="selectCard(this, 'somewhat')">
        <div class="icon">🚶</div>
        <h3>Somewhat active</h3>
        <p>I exercise once or twice a week, but not always consistently</p>
      </div>

      <div class="card active" data-value="active" onclick="selectCard(this, 'active')">
        <div class="icon">🏃</div>
        <h3>Active</h3>
        <p>I make an effort to exercise and be active several times per week</p>
      </div>

      <div class="card" data-value="very-active" onclick="selectCard(this, 'very-active')">
        <div class="icon">🏃‍♂️</div>
        <h3>Very active</h3>
        <p>I exercise vigorously and consistently throughout the week</p>
      </div>
    </div>

    <input type="hidden" name="activity_level" id="activity_level" value="active">
    <button type="submit" name="submit_activity" class="next">NEXT</button>
  </form>
</main>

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
function selectCard(element, value) {
  // Remove active class from all cards
  document.querySelectorAll('.card').forEach(card => {
    card.classList.remove('active');
  });
  
  // Add active class to selected card
  element.classList.add('active');
  
  // Update hidden input value
  document.getElementById('activity_level').value = value;
}

// Form validation - prevent submission if no activity selected
document.getElementById('activityForm').addEventListener('submit', function(e) {
  var activityLevel = document.getElementById('activity_level').value;
  if (!activityLevel || activityLevel === '') {
    e.preventDefault();
    alert('⚠️ Please select an activity level to continue');
    return false;
  }
});
</script>

</body>
</html>
