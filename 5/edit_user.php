<?php
require_once __DIR__ . '/Database.php';
$db = new Database();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = $db->getUserById($id);

if (!$user) {
    die("User not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $room = $_POST['room_no'] ?? '';
    $db->updateUser($id, $name, $room);
    header("Location: display_users.php");
    exit();
}
?>
<h2>Edit User</h2>
<form method="post">
    Name: <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>"><br><br>
    Room: <select name="room_no">
        <option <?= $user['room_no'] == 'Application1' ? 'selected' : '' ?>>Application1</option>
        <option <?= $user['room_no'] == 'Application2' ? 'selected' : '' ?>>Application2</option>
        <option <?= $user['room_no'] == 'cloud' ? 'selected' : '' ?>>cloud</option>
    </select><br><br>
    <button type="submit">Update</button>
</form>
