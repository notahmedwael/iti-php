<?php
session_start();

// cookies before logout
echo '<h3>Cookies before logout:</h3>';
echo '<pre>';
var_dump($_COOKIE);
echo '</pre>';

// unset all session variables
$_SESSION = [];

if (isset($_COOKIE['user_email'])) {
    setcookie('user_email', '', time() - 3600, '/');
    unset($_COOKIE['user_email']);
}
if (isset($_COOKIE['user_name'])) {
    setcookie('user_name', '', time() - 3600, '/');
    unset($_COOKIE['user_name']);
}

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

echo '<h3>Cookies after logout (server-side view):</h3>';
echo '<pre>';
var_dump($_COOKIE);
echo '</pre>';

echo "<h2>Session Terminated</h2>";
echo "<p>You have been successfully logged out.</p>";
echo "<br><a href='login.php'>Login Again</a>";
?>
