<?php
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=:id");
$stmt->execute([':id'=>$id]);
$post = $stmt->fetch();

if(!$post || ($_SESSION['role']!='admin' && $_SESSION['user_id']!=$post['user_id'])){
    die("Unauthorized access!");
}

$error = '';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(!verifyToken($_POST['token'])) die("CSRF mismatch!");
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if(!$title || !$content){
        $error = "All fields are required!";
    } else {
        $stmt = $pdo->prepare("UPDATE posts SET title=:title, content=:content WHERE id=:id");
        $stmt->execute([':title'=>$title, ':content'=>$content, ':id'=>$id]);
        header("Location: dashboard.php");
        exit;
    }
}
$token = generateToken();
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Post</title>
<style>
body{font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f4f4f4; margin:0;}
header{background:#007BFF; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;}
header div{display:flex; gap:10px; align-items:center;}
header a{color:white; text-decoration:none; padding:7px 12px; border-radius:5px; font-weight:bold; transition:0.3s;}
header a:hover{opacity:0.8;}
.container{max-width:600px; margin:30px auto; background:white; padding:25px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);}
h2{margin-bottom:20px; color:#007BFF;}
label{display:block; margin:10px 0 5px; font-weight:bold;}
input[type=text], textarea{width:100%; padding:10px; border-radius:5px; border:1px solid #ccc; font-size:16px; resize:none;}
button{margin-top:15px; padding:10px 15px; background:#28a745; color:white; border:none; border-radius:5px; font-weight:bold; cursor:pointer; transition:0.3s;}
button:hover{background:#218838;}
.error{color:red; font-weight:bold; margin:10px 0;}
</style>
</head>
<body>
<header>
    <div>Edit Post</div>
    <div>
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo $_SESSION['role']; ?>)</span>
        <a href="dashboard.php" style="background:#ffc107;">Dashboard</a>
        <a href="logout.php" style="background:#dc3545;">Logout</a>
    </div>
</header>

<div class="container">
    <h2>Edit Post</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="hidden" name="token" value="<?php echo $token; ?>">
        <label>Title:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
        <label>Content:</label>
        <textarea name="content" rows="6" required><?php echo htmlspecialchars($post['content']); ?></textarea>
        <button type="submit">Update Post</button>
    </form>
</div>
</body>
</html>






