<?php
require 'config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin') die("Access denied");
?>
<!DOCTYPE html>
<html>
<head><title>Manage Accounts</title></head>
<body>
<header><div>Manage Accounts</div><div><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></header>
<div class="container">
<p>Here admin can manage accounts (future development)</p>
</div>
</body>
</html>
