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
        $error = "All fields required!";
    } else {
        $stmt = $pdo->prepare("UPDATE posts SET title=:title, content=:content WHERE id=:id");
        $stmt->execute([':title'=>$title,':content'=>$content,':id'=>$id]);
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
/* same styling as create_post.php */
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
<?php if($error) echo "<p class='error'>$error</p>"; ?>
<form method="post">
<input type="hidden" name="token" value="<?php echo $token; ?>">
<label>Title:</label>
<input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
<label>Content:</label>
<textarea name="content" rows="6" required><?php echo htmlspecialchars($post['content']); ?></textarea>
<button type="submit">Update</button>
</form>
</div>
</body>
</html>





