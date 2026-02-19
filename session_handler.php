<?php
// Session Handler - Manages user sessions securely

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn()
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Get current user ID
function getUserId()
{
    return $_SESSION['user_id'] ?? null;
}

// Get current user data
function getUserData()
{
    return [
        'user_id' => $_SESSION['user_id'] ?? null,
        'email' => $_SESSION['email'] ?? null,
        'first_name' => $_SESSION['first_name'] ?? null,
        'last_name' => $_SESSION['last_name'] ?? null
    ];
}

// Login user - set session variables
function loginUser($userId, $email, $firstName, $lastName)
{
    $_SESSION['user_id'] = $userId;
    $_SESSION['email'] = $email;
    $_SESSION['first_name'] = $firstName;
    $_SESSION['last_name'] = $lastName;
    $_SESSION['login_time'] = time();
}

// Logout user - destroy session
function logoutUser()
{
    session_unset();
    session_destroy();
}

// Require login - redirect to login page if not logged in
function requireLogin($redirectTo = 'login.php')
{
    if (!isLoggedIn()) {
        header("Location: $redirectTo");
        exit();
    }
}
?>
