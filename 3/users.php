<?php
$filename = "users.txt";

echo "<h1>Registered Users</h1>";

if (file_exists($filename)) {
    $lines = file($filename);

    if (empty($lines)) {
        echo "No users found.";
    } else {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>User Record</th></tr>";
        
        foreach ($lines as $line) {
            echo "<tr><td>" . htmlspecialchars($line) . "</td></tr>";
        }
        
        echo "</table>";
    }
} else {
    echo "The file $filename does not exist yet. Submit the form first!";
}

echo "<br><a href='register.php'>Back to Registration</a>";
?>
