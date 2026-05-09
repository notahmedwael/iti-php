<?php
require_once __DIR__ . '/Database.php';
$db = new Database();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $user = $db->getUserById($id);
    if ($user && !empty($user['profile_pic']) && file_exists($user['profile_pic'])) {
        unlink($user['profile_pic']);
    }

    $db->deleteUser($id);
    header("Location: display_users.php");
    exit();
}

$users = $db->fetchAllUsers();
?>

<h2>User List</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Photo</th><th>Name</th><th>Email</th><th>Room</th><th>Actions</th>
    </tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?php if (!empty($u['profile_pic'])): ?><img src="<?= htmlspecialchars($u['profile_pic']) ?>" width="60"><?php endif; ?></td>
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
