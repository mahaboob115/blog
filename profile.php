<?php
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

// Handle password update
$success = $error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password'])){
    $new_pass = $_POST['new_password'];
    if(strlen($new_pass) < 6){
        $error = "Password must be at least 6 characters!";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET password = :pass WHERE id = :id");
        $stmt->execute([
            ':pass' => password_hash($new_pass, PASSWORD_DEFAULT),
            ':id' => $_SESSION['user_id']
        ]);
        $success = "Password updated successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<style>
body{font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f4f4f4; margin:0; padding:0;}
header{background:#007BFF; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center;}
header h2{margin:0;}
header nav a{color:white; text-decoration:none; margin-left:15px; padding:7px 12px; border-radius:5px; transition:0.3s;}
header nav a:hover{opacity:0.8;}
.container{max-width:500px; margin:50px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);}
h3{text-align:left; margin-bottom:15px;}
p{margin:8px 0; font-size:16px;}
input{width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc; font-size:16px;}
button{width:100%; padding:10px; background:#28a745; color:white; border:none; border-radius:5px; font-size:16px; cursor:pointer; transition:0.3s;}
button:hover{background:#218838;}
.message{text-align:center; font-weight:bold; margin:10px 0;}
.error{color:red;}
.success{color:green;}
</style>
</head>
<body>

<header>
<h2>Profile</h2>
<nav>
<a href="dashboard.php" style="background:#ffc107;">Dashboard</a>
<a href="index.php" style="background:#17a2b8;">Home</a>
<a href="logout.php" style="background:#dc3545;">Logout</a>
</nav>
</header>

<div class="container">
<h3>Account Details</h3>
<p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
<p><strong>Role:</strong> <?php echo $_SESSION['role']; ?></p>

<h3>Change Password</h3>
<?php if($error) echo "<p class='message error'>$error</p>"; ?>
<?php if($success) echo "<p class='message success'>$success</p>"; ?>
<form method="post">
    <input type="password" name="new_password" placeholder="New Password" required>
    <button type="submit">Update Password</button>
</form>
</div>

</body>
</html>

