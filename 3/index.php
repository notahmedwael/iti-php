<?php
session_start();

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome</title>
</head>
<body>
  <h2>Welcome <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
  <p>You are logged in and your session is active.</p>
  <p><strong>Session Details:</strong></p>
  <ul>
    <li>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></li>
    <li>Name: <?php echo htmlspecialchars($_SESSION['name']); ?></li>
    <li>Session ID: <?php echo session_id(); ?></li>
  </ul>
  
  <p><a href="logout.php">Logout</a></p>
</body>
</html>