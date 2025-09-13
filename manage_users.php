<?php
require 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// ✅ Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch all users
$stmt = $pdo->query("SELECT id, username, role FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle role update
if (isset($_POST['update_role'])) {
    $user_id = intval($_POST['user_id']);
    $new_role = $_POST['role'];

    // Prevent changing main admin role
    if ($user_id != 1 && ($new_role == 'editor' || $new_role == 'user')) {
        $update = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $update->execute([$new_role, $user_id]);
        header("Location: manage_users.php?msg=Role+updated");
        exit;
    }
}

// Handle delete user (main admin cannot be deleted)
if (isset($_POST['delete_user'])) {
    $user_id = intval($_POST['user_id']);
    if ($user_id != 1) {
        $delete = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $delete->execute([$user_id]);
        header("Location: manage_users.php?msg=User+deleted");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        header { background: #007BFF; color: #fff; padding: 15px; text-align: center; }
        header a { color: #fff; text-decoration: none; margin-left: 10px; }
        .container { width: 80%; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #007BFF; color: white; }
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; }
        .edit { background: #28a745; color: white; }
        .delete { background: #dc3545; color: white; }
        .msg { color: green; margin-bottom: 10px; text-align:center; }
    </style>
</head>
<body>
<header>
    <h2>Manage Users</h2>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</header>

<div class="container">
    <?php if (isset($_GET['msg'])): ?>
        <p class="msg"><?= htmlspecialchars($_GET['msg']); ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['id']; ?></td>
                <td><?= htmlspecialchars($user['username']); ?></td>
                <td>
                    <?php if ($user['id'] == 1): // main admin ?>
                        <?= htmlspecialchars($user['role']); ?>
                    <?php else: ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                            <select name="role">
                                <option value="editor" <?= $user['role']=='editor'?'selected':''; ?>>Editor</option>
                                <option value="user" <?= $user['role']=='user'?'selected':''; ?>>User</option>
                            </select>
                            <button type="submit" name="update_role" class="btn edit">Update</button>
                        </form>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($user['id'] != 1): ?>
                        <form method="POST" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                            <button type="submit" name="delete_user" class="btn delete">Delete</button>
                        </form>
                    <?php else: ?>
                        <!-- Main admin cannot be deleted -->
                        N/A
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>









