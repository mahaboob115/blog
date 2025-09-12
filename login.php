<?php
require 'config.php';
$error = '';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=:username");
    $stmt->execute([':username'=>$username]);
    $user = $stmt->fetch();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}
$token = generateToken();
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;background:#f4f4f4;margin:0;}
header{background:#007BFF;color:white;padding:15px;text-align:center;}
header h2{margin:0;}
.container{width:90%;max-width:400px;margin:50px auto;background:white;padding:30px;border-radius:10px;box-shadow:0 3px 6px rgba(0,0,0,0.1);}
h3{text-align:center;margin-bottom:20px;}
input{width:100%;padding:10px;margin:10px 0;border-radius:5px;border:1px solid #ccc;font-size:16px;}
button{width:100%;padding:10px;background:#007BFF;color:white;border:none;border-radius:5px;font-size:16px;font-weight:bold;cursor:pointer;transition:0.3s;}
button:hover{background:#0056b3;}
.error{color:red;text-align:center;}
.links{text-align:center;margin-top:15px;}
.links a{color:#007BFF;text-decoration:none;margin:0 5px;}
.links a:hover{text-decoration:underline;}
</style>
</head>
<body>
<header>
<h2>Login to Blog</h2>
</header>
<div class="container">
<h3>Login</h3>
<?php if($error) echo "<p class='error'>$error</p>"; ?>
<form method="post">
<input type="hidden" name="token" value="<?php echo $token; ?>">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<div class="links">
<a href="register.php">Register</a> | <a href="index.php">Home</a>
</div>
</div>
</body>
</html>




