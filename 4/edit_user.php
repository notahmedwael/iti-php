<?php
try {
    $pdo = new PDO("sqlite:users.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("DB Error: " . $e->getMessage());
}

$id = $_GET['id'];
$user = $pdo->query("SELECT * FROM users WHERE id = $id")->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pdo->prepare("UPDATE users SET name = ?, room_no = ? WHERE id = ?")
        ->execute([$_POST['name'], $_POST['room_no'], $id]);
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
