<?php
require 'config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin') die("Access denied");
$users = $pdo->query("SELECT id,username,role FROM users")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Manage Users</title></head>
<body>
<header><div>Manage Users</div><div><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></header>
<div class="container">
<table border="1" cellpadding="10"><tr><th>ID</th><th>Username</th><th>Role</th></tr>
<?php foreach($users as $u): ?>
<tr><td><?php echo $u['id']; ?></td><td><?php echo htmlspecialchars($u['username']); ?></td><td><?php echo $u['role']; ?></td></tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>

