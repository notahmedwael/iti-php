<?php
require_once __DIR__ . '/Database.php';
$db = new Database();

function validateEmail(string $email): bool {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return false;
    $emailPattern = '/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
    return (bool)preg_match($emailPattern, $email);
}

function validateName(string $name): bool {
    return (bool)preg_match("/^[a-zA-Z ]*$/", $name);
}

function validatePassword(string $password): bool {
    if (strlen($password) !== 8) return false;
    if (!preg_match('/^[a-z0-9_]+$/', $password)) return false;
    if (preg_match('/[A-Z]/', $password)) return false;
    return true;
}

function validateRoom(string $room): bool {
    return in_array($room, ['Application1', 'Application2', 'cloud']);
}

function validateProfilePicture(array $file): bool {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    if ($file['size'] > $maxSize) return false;
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    return in_array($mimeType, $allowedTypes);
}

function runAudit(array $data): void {
    if (!validateName($data['name'])) die("Fix the name - only letters and spaces allowed<br>");
    if (!validateEmail($data['email'])) die("Fix the email - invalid format<br>");
    if (!validatePassword($data['password'])) die("Password must be exactly 8 characters, only lowercase letters, numbers, and underscore allowed<br>");
    if ($data['password'] !== $data['confirm_password']) die("Passwords do not match<br>");
    if (!validateRoom($data['room_no'])) die("Please select a valid room<br>");
    if (!isset($_FILES['profile_picture']) || !validateProfilePicture($_FILES['profile_picture'])) {
        die("Profile picture must be a valid image file (JPEG, PNG, or GIF)<br>");
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    runAudit($_POST);

    $name = $_POST['name'];
    $email = $_POST['email'];
    $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $room_no = $_POST['room_no'];
    $exit_int = isset($_POST['exit']) ? 1 : 0;

    try {
        $newUserId = $db->insertUser($name, $email, $passwordHash, $room_no, $exit_int);

        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $fileName = "user_" . $newUserId . "." . strtolower($ext);
            $targetPathRel = 'uploads/' . $fileName;
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetPath)) {
                $db->updateProfilePic($newUserId, $targetPathRel);
            }
        }

        header("Location: display_users.php");
        exit();

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            die("Error: That email is already registered. <a href='register.php'>Go back</a>");
        }
        die("Database Error: " . $e->getMessage());
    }
} else {
    echo "Please submit the form first.";
}
?>
