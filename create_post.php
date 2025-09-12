<?php
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$error = '';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(!verifyToken($_POST['token'])){
        die("CSRF token mismatch!");
    }
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if(!$title || !$content){
        $error = "All fields are required!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts(user_id,title,content,created_at) VALUES(:uid,:title,:content,NOW())");
        $stmt->execute([':uid'=>$_SESSION['user_id'],':title'=>$title,':content'=>$content]);
        header("Location: dashboard.php");
        exit;
    }
}
$token = generateToken();
?>
<!DOCTYPE html>
<html>
<head>
<title>Create Post</title>
<style>
body{font-family:sans-serif;background:#f4f4f4;margin:0;}
header{background:#007BFF;color:white;padding:15px;display:flex;justify-content:space-between;align-items:center;}
header a{color:white;text-decoration:none;margin-left:10px;padding:5px 10px;border-radius:5px;}
header a:hover{opacity:0.8;}
.container{width:90%;max-width:700px;margin:20px auto;background:white;padding:20px;border-radius:10px;box-shadow:0 3px 6px rgba(0,0,0,0.1);}
input,textarea{width:100%;padding:10px;margin:5px 0;border:1px solid #ccc;border-radius:5px;}
button{padding:10px 15px;background:#28a745;color:white;border:none;border-radius:5px;cursor:pointer;}
button:hover{background:#218838;}
.error{color:red;}
</style>
</head>
<body>
<header>
<div>Create Post</div>
<div>
<span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo $_SESSION['role']; ?>)</span>
<a href="dashboard.php" style="background:#ffc107;">Dashboard</a>
<a href="logout.php" style="background:#dc3545;">Logout</a>
</div>
</header>
<div class="container">
<?php if($error) echo "<p class='error'>$error</p>"; ?>
<form method="post">
<input type="hidden" name="token" value="<?php echo $token; ?>">
<label>Title:</label>
<input type="text" name="title" required>
<label>Content:</label>
<textarea name="content" rows="6" required></textarea>
<button type="submit">Create</button>
</form>
</div>
</body>
</html>



