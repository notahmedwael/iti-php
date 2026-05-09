<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lab 2 Form</title>
</head>
<body>
  <h2>Registration Form</h2>
  <form action="validate.php" method="post">
    <label>First Name:</label> <input type="text" name="fname"><br><br>
    <label>Last Name:</label> <input type="text" name="lname"><br><br>
    <label>Email:</label> <input type="email" name="email"><br><br>

    <label>Address:</label><br>
    <textarea name="address" rows="3" cols="30"></textarea><br><br>

    <label>Country:</label>
    <select name="country">
        <option value="Egypt">Egypt</option>
        <option value="USA">USA</option>
        <option value="UK">UK</option>
    </select><br><br>

    <label>Gender:</label>
    <input type="radio" name="gender" value="Male" id="m"> <label for="m">Male</label>
    <input type="radio" name="gender" value="Female" id="f"> <label for="f">Female</label><br><br>

    <label>Skills:</label><br>
    <input type="checkbox" name="skills[]" value="PHP"> PHP
    <input type="checkbox" name="skills[]" value="JS"> JavaScript
    <input type="checkbox" name="skills[]" value="Python"> Python<br><br>

    <label>Username:</label> <input type="text" name="username"><br><br>
    <label>Password:</label> <input type="password" name="password"><br><br>
    <label>Department:</label> <input type="text" name="dept" value="OpenSource" readonly><br><br>

    <p>Type the word <strong>"HELLOPHP"</strong> below:</p>
    <input type="text" name="captcha" required><br><br>

    <input type="submit" value="Submit">
    <input type="reset" value="Reset">
  </form>
</body>
</html>