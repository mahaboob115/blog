<?php
require 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch current user details
$stmt = $pdo->prepare("SELECT username, role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Update user details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    if ($password) {
        $stmt = $pdo->prepare("UPDATE users SET username=?, password=? WHERE id=?");
        $stmt->execute([$username, $password, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username=? WHERE id=?");
        $stmt->execute([$username, $user_id]);
    }

    $success = "Account updated successfully!";
    // refresh user data
    $stmt = $pdo->prepare("SELECT username, role FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Account</title>
    <style>
        body { font-family: sans-serif; background:#f4f4f4; margin:0; padding:20px; }
        .container { background:#fff; padding:20px; border-radius:10px; width:400px; margin:auto; box-shadow:0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align:center; }
        input[type=text], input[type=password] { width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:5px; }
        button { background:#007BFF; color:#fff; padding:10px 15px; border:none; border-radius:5px; cursor:pointer; }
        button:hover { background:#0056b3; }
        .msg { color:green; text-align:center; }
    </style>
</head>
<body>
<div class="container">
    <h2>Manage Account</h2>
    <?php if (!empty($success)) echo "<p class='msg'>$success</p>"; ?>
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']); ?>" required>

        <label>New Password (leave blank to keep current):</label>
        <input type="password" name="password">

        <button type="submit">Update Account</button>
    </form>
</div>
</body>
</html>
