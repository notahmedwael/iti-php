<?php
$filename = "customers.txt";

echo "<h1>Current Customers</h1>";

if (file_exists($filename)) {
    $lines = file($filename);

    if (empty($lines)) {
        echo "No customers found.";
    } else {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Customer Record</th></tr>";
        
        foreach ($lines as $line) {
            echo "<tr><td>" . htmlspecialchars($line) . "</td></tr>";
        }
        
        echo "</table>";
    }
} else {
    echo "The file $filename does not exist yet. Submit the form first!";
}

echo "<br><a href='register.php'>Back to Form</a>";
?>