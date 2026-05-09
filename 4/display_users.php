<?php
try {
    $pdo = new PDO("sqlite:users.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) { die("DB Error: " . $e->getMessage()); }

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    $stmt = $pdo->prepare("SELECT profile_pic FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && !empty($user['profile_pic']) && file_exists($user['profile_pic'])) {
        unlink($user['profile_pic']);
    }

    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    header("Location: display_users.php");
    exit();
}

$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>User List</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Photo</th><th>Name</th><th>Email</th><th>Room</th><th>Actions</th>
    </tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><img src="<?= $u['profile_pic'] ?>" width="60"></td>
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['room_no']) ?></td>
        <td>
            <a href="edit_user.php?id=<?= $u['id'] ?>">Edit</a> |
            <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<br><a href="register.php">Add New User</a>
