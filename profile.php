<?php
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");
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
</div>

</body>
</html>

