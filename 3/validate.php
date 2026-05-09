<?php

function validateEmail(string $email): bool {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    
    $emailPattern = '/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
    if (!preg_match($emailPattern, $email)) {
        return false;
    }
    
    return true;
}

function validateName(string $name): bool {
    return preg_match("/^[a-zA-Z ]*$/", $name);
}

function validatePassword(string $password): bool {
    if (strlen($password) !== 8) {
        return false;
    }
    
    // no special chars - only underscore allowed
    if (!preg_match('/^[a-z0-9_]+$/', $password)) {
        return false;
    }
    
    // no capital characters
    if (preg_match('/[A-Z]/', $password)) {
        return false;
    }
    
    return true;
}

function validateRoom(string $room): bool {
    return in_array($room, ['Application1', 'Application2', 'cloud']);
}

function validateProfilePicture(array $file): bool {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return false;
    }
    
    return true;
}

function runAudit(array $data): void {
    if (!validateName($data['name'])) {
        die("Fix the name - only letters and spaces allowed<br>");
    }
    
    if (!validateEmail($data['email'])) {
        die("Fix the email - invalid format<br>");
    }
    
    if (!validatePassword($data['password'])) {
        die("Password must be exactly 8 characters, only lowercase letters, numbers, and underscore allowed<br>");
    }
    
    if ($data['password'] !== $data['confirm_password']) {
        die("Passwords do not match<br>");
    }
    
    if (!validateRoom($data['room_no'])) {
        die("Please select a valid room<br>");
    }
    
    if (!empty($data['profile_picture']) && !validateProfilePicture($data['profile_picture'])) {
        die("Profile picture must be a valid image file (JPEG, PNG, or GIF)<br>");
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $room_no = $_POST['room_no'];
    $exit = isset($_POST['exit']) ? 'Yes' : 'No';
    
    runAudit($_POST);
    
    // profile picture upload
    $profilePicture = '';
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $file_name = $_FILES['profile_picture']['name'];
        $file_size = $_FILES['profile_picture']['size'];
        $file_tmp = $_FILES['profile_picture']['tmp_name'];
        $file_type = $_FILES['profile_picture']['type'];
        
        // file extension
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_ext = strtolower($ext);
        
        $allowed_extensions = ["jpeg", "jpg", "png", "gif"];
        
        $errors = [];
        
        if (!in_array($file_ext, $allowed_extensions)) {
            $errors[] = "Extension not allowed, please choose a JPEG, PNG or GIF file.";
        }
        
        if ($file_size > 2097152) {
            $errors[] = 'File size must be exactly 2 MB';
        }
        
        if (empty($errors)) {
            $targetPath = $uploadDir . $file_name;
            if (move_uploaded_file($file_tmp, $targetPath)) {
                $profilePicture = $file_name;
            }
        } else {
            print_r($errors);
            die("<br><a href='register.php'>Go Back</a>");
        }
    }
    
    // store user data
    $userData = "Name: $name | Email: $email | Password: $password | Room: $room_no | Exit: $exit | Profile Picture: $profilePicture" . PHP_EOL;
    
    file_put_contents("users.txt", $userData, FILE_APPEND);
    
    echo "<h3>Registration Successful!</h3>";
    echo "<p>Name: " . htmlspecialchars($name) . "</p>";
    echo "<p>Email: " . htmlspecialchars($email) . "</p>";
    echo "<p>Room: " . htmlspecialchars($room_no) . "</p>";
    echo "<p>Exit: " . htmlspecialchars($exit) . "</p>";
    
    if (!empty($profilePicture)) {
        echo "<p>Profile Picture: <img src='uploads/$profilePicture' width='100'></p>";
    }
    
    echo "<br><a href='login.php'>Go to Login Page</a>";
} else {
    echo "Please submit the form first.";
}
?>
