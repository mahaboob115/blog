<?php
require 'config.php';
$error = '';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(!verifyToken($_POST['token'])) die("CSRF mismatch!");
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role']=='admin'?'admin':'editor';

    if(!$username || !$password){
        $error = "All fields are required!";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username=:username");
        $stmt->execute([':username'=>$username]);
        if($stmt->fetch()){
            $error = "Username already exists!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users(username,password,role) VALUES(:username,:password,:role)");
            $stmt->execute([
                ':username'=>$username,
                ':password'=>password_hash($password,PASSWORD_DEFAULT),
                ':role'=>$role
            ]);
            header("Location: login.php");
            exit;
        }
    }
}
$token = generateToken();
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<style>
body{font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;background:#f4f4f4;margin:0;}
header{background:#007BFF;color:white;padding:15px;text-align:center;}
header h2{margin:0;}
.container{width:90%;max-width:400px;margin:50px auto;background:white;padding:30px;border-radius:10px;box-shadow:0 3px 6px rgba(0,0,0,0.1);}
h3{text-align:center;margin-bottom:20px;}
input,select{width:100%;padding:10px;margin:10px 0;border-radius:5px;border:1px solid #ccc;font-size:16px;}
button{width:100%;padding:10px;background:#28a745;color:white;border:none;border-radius:5px;font-size:16px;font-weight:bold;cursor:pointer;transition:0.3s;}
button:hover{background:#218838;}
.error{color:red;text-align:center;}
.links{text-align:center;margin-top:15px;}
.links a{color:#007BFF;text-decoration:none;margin:0 5px;}
.links a:hover{text-decoration:underline;}
</style>
</head>
<body>
<header>
<h2>Register for Blog</h2>
</header>
<div class="container">
<h3>Register</h3>
<?php if($error) echo "<p class='error'>$error</p>"; ?>
<form method="post">
<input type="hidden" name="token" value="<?php echo $token; ?>">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<select name="role">
<option value="editor">Editor</option>
<option value="admin">Admin</option>
</select>
<button type="submit">Register</button>
</form>
<div class="links">
<a href="login.php">Login</a> | <a href="index.php">Home</a>
</div>
</div>
</body>
</html>



