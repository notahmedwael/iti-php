<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $usersFile = "users.txt";
    
    if (!file_exists($usersFile)) {
        die("No users found. Please register first.<br><a href='register.php'>Register</a>");
    }
    
    $lines = file($usersFile);
    $isValidLogin = false;
    
    foreach ($lines as $line) {
        if (preg_match('/Email: ([^|]+)\|.*Password: ([^|]+)/', $line, $matches)) {
            $storedEmail = trim($matches[1]);
            $storedPassword = trim($matches[2]);
            
            if ($email === $storedEmail && $password === $storedPassword) {
                $isValidLogin = true;
                
                $_SESSION['email'] = $email;
                $_SESSION['logged_in'] = true;
                
                if (preg_match('/Name: ([^|]+)/', $line, $nameMatch)) {
                    $_SESSION['name'] = trim($nameMatch[1]);
                }
                setcookie('user_email', $email, time() + 3600, '/');
                setcookie('user_name', $_SESSION['name'] ?? '', time() + 3600, '/');

                break;
            }
        }
    }
    
    if ($isValidLogin) {
        echo "<h2>Welcome " . htmlspecialchars($_SESSION['name']) . "!</h2>";
        echo "<p>You have successfully logged in.</p>";
        echo "<p><strong>Session Details:</strong></p>";
        echo "<ul>";
        echo "<li>Email: " . htmlspecialchars($_SESSION['email']) . "</li>";
        echo "<li>Name: " . htmlspecialchars($_SESSION['name']) . "</li>";
        echo "<li>Session ID: " . session_id() . "</li>";
        echo "</ul>";
        
        echo "<br><a href='logout.php'>Logout</a>";
    } else {
        echo "<h3>Invalid Login Credentials</h3>";
        echo "<p>Email or password is incorrect.</p>";
        echo "<br><a href='login.php'>Try Again</a>";
    }
} else {
    echo "<h2>Login</h2>";
    echo "<form action='login.php' method='post'>";
    echo "<label>Email:</label> <input type='email' name='email' required><br><br>";
    echo "<label>Password:</label> <input type='password' name='password' required><br><br>";
    echo "<input type='submit' value='Login'>";
    echo "</form>";
    echo "<br><a href='register.php'>Register Here</a>";
}
?>
