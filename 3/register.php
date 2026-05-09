<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Registration</title>
</head>
<body>
  <h2>User Registration Form</h2>
  <form action="validate.php" method="post" enctype="multipart/form-data">
    <label>Name:</label> <input type="text" name="name" required><br><br>
    
    <label>Email:</label> <input type="email" name="email" required><br><br>
    
    <label>Password:</label> <input type="password" name="password" required><br><br>
    
    <label>Confirm Password:</label> <input type="password" name="confirm_password" required><br><br>
    
    <label>Room No:</label>
    <select name="room_no" required>
      <option value="">Select Room</option>
      <option value="Application1">Application1</option>
      <option value="Application2">Application2</option>
      <option value="cloud">cloud</option>
    </select><br><br>
    
    <label>Profile Picture:</label> <input type="file" name="profile_picture" accept="image/*" required><br><br>
    
    <label>Exit:</label> <input type="checkbox" name="exit"><br><br>
    
    <input type="submit" value="Register">
    <input type="reset" value="Reset">
  </form>
</body>
</html>
