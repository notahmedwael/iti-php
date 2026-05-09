<?php

function validateEmail(string $email): bool{
  return (filter_var($email, FILTER_VALIDATE_EMAIL));
}

function validateName(string $name): bool{
  return preg_match("/^[a-zA-Z ]*$/", $name);
}

function validateGender(string $gender): bool{
  return $gender === "Male" or $gender === "Female";
}

function validateCaptcha(string $captcha): bool{
  return $captcha === "HELLOPHP";
}

function runAudit(array $data): void {
  if (!validateName($data['fname'])){
    die("Fix the first name man");
  }
  if (!validateName($data['lname'])){
    die("Fix the last name man");
  }
  if (!validateEmail($data['email'])){
    die("Fix the email man <br> example: somemail@example.com");
  }
  if (!validateGender($data['gender'] ?? "")){
    die("Can't you specify your on gender!");
  }
  if (!validateCaptcha($data['captcha'])){
    die("Can't you type a simple captcha?");
  }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $fname = $_POST['fname'];
  $lname = $_POST['lname'];
  $email = $_POST['email'];
  $gender = $_POST['gender'] ?? "Not specified";
  $country = $_POST['country'];
  $address = $_POST['address'];
  $dept = $_POST['dept'];
  
  runAudit($_POST);

  $skillsString = !empty($skills) ? implode(", ", $skills) : "None";
  $dataString = "Name: $fname $lname | Email: $email | Gender: $gender | Country: $country | Skills: $skillsString | Dept: $dept | Address: $address" . PHP_EOL;

  file_put_contents("customers.txt", $dataString, FILE_APPEND);

  echo "<br><br><a href='customers.php'>View Current Customers</a>";

}
else {
    echo "Please submit the form first.";
}
?>