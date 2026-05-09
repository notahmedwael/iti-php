<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'] ?? "Not specified";
    $country = $_POST['country'];
    $address = $_POST['address'];
    $dept = $_POST['dept'];
    
    $captcha = $_POST['captcha'];
    if ($captcha !== "HELLOPHP") {
        die("Error: Verification word does not match!");
    }

    $skills = isset($_POST['skills']) ? $_POST['skills'] : [];
    
    echo "<h1>Form Data Here</h1>";
    echo "Name: " . $fname . " " . $lname . "<br>";
    echo "Gender: " . $gender . "<br>";
    echo "Department: " . $dept . "<br>";
    echo "Country: " . $country . "<br>";
    echo "Address: " . $address . "<br>";
    
    if (!empty($skills)) {
        echo "Skills: " . implode(", ", $skills);
    } else {
        echo "Skills: None selected";
    }

} else {
    echo "Please submit the form first.";
}
?>