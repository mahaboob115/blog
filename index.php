<?php
require 'config.php';
$limit = 5;
$page = max(1,(int)($_GET['page'] ?? 1));
$offset = ($page-1)*$limit;
$search = trim($_GET['search'] ?? '');

// Total posts
$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE title LIKE :search OR content LIKE :search");
$totalStmt->execute([':search'=>"%$search%"]);
$totalPosts = $totalStmt->fetchColumn();
$totalPages = ceil($totalPosts/$limit);

// Fetch posts
$stmt = $pdo->prepare("
    SELECT posts.*, users.username 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    WHERE posts.title LIKE :search OR posts.content LIKE :search 
    ORDER BY posts.created_at DESC 
    LIMIT :offset,:limit
");
$stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Blog Home</title>
<style>
body{font-family:'Segoe UI', Tahoma, Geneva, Verdana,sans-serif;margin:0;background:#f4f4f4;}
header{background:#007BFF;color:white;padding:15px 20px;display:flex;justify-content:space-between;align-items:center;}
header a{color:white;text-decoration:none;margin-left:10px;padding:5px 10px;border-radius:5px;}
header a:hover{opacity:0.8;}
.container{width:90%;max-width:1000px;margin:20px auto;}
.search-bar{margin-bottom:20px;}
.search-bar input{width:70%;padding:10px;border:1px solid #ccc;border-radius:5px;}
.search-bar button{padding:10px 15px;border:none;background:#28a745;color:white;border-radius:5px;cursor:pointer;}
.search-bar button:hover{background:#218838;}
.card{background:white;padding:20px;margin-bottom:20px;border-radius:10px;box-shadow:0 3px 6px rgba(0,0,0,0.1);}
.card h3{margin-top:0;}
.card small{color:#555;}
.card .actions{margin-top:10px;}
.card .actions a{padding:5px 10px;text-decoration:none;border-radius:5px;margin-right:5px;}
.card .actions a.edit{background:#ffc107;color:white;}
.card .actions a.edit:hover{background:#e0a800;}
.card .actions a.delete{background:#dc3545;color:white;}
.card .actions a.delete:hover{background:#c82333;}
.pagination{margin-top:20px;text-align:center;}
.pagination a{padding:8px 12px;margin:0 5px;border:1px solid #007BFF;color:#007BFF;border-radius:5px;text-decoration:none;}
.pagination a:hover{background:#007BFF;color:white;}
.pagination a.active{background:#007BFF;color:white;font-weight:bold;}
</style>
</head>
<body>
<header>
<div><h2 style="display:inline;">Blog System</h2></div>
<div style="display:flex;align-items:center;">
<?php if(isset($_SESSION['user_id'])): ?>
    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo $_SESSION['role']; ?>)</span>
    <a href="profile.php" style="background:#17a2b8;">Profile</a>
    <?php if($_SESSION['role']=='admin'): ?>
        <a href="manage_users.php" style="background:#6c757d;">Manage Users</a>
        <a href="dashboard.php" style="background:#ffc107;">Manage Posts</a>
        <a href="manage_accounts.php" style="background:#28a745;">Manage Accounts</a>
    <?php else: ?>
        <a href="dashboard.php" style="background:#ffc107;">My Posts</a>
    <?php endif; ?>
    <a href="logout.php" style="background:#dc3545;">Logout</a>
<?php else: ?>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
<?php endif; ?>
</div>
</header>

<div class="container">
<form class="search-bar" method="get">
<input type="text" name="search" placeholder="Search posts..." value="<?php echo htmlspecialchars($search); ?>">
<button type="submit">Search</button>
</form>

<?php foreach($posts as $p): ?>
<div class="card">
<h3><?php echo htmlspecialchars($p['title']); ?></h3>
<p><?php echo nl2br(htmlspecialchars($p['content'])); ?></p>
<small>By <?php echo htmlspecialchars($p['username']); ?> | <?php echo $p['created_at']; ?></small>
<?php if(isset($_SESSION['user_id']) && ($_SESSION['role']=='admin' || $_SESSION['user_id']==$p['user_id'])): ?>
<div class="actions">
<a href="edit_post.php?id=<?php echo $p['id']; ?>" class="edit">Edit</a>
<a href="delete_post.php?id=<?php echo $p['id']; ?>" class="delete" onclick="return confirm('Are you sure?');">Delete</a>
</div>
<?php endif; ?>
</div>
<?php endforeach; ?>

<div class="pagination">
<?php for($i=1;$i<=$totalPages;$i++): ?>
<a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" class="<?php echo ($i==$page)?'active':''; ?>"><?php echo $i; ?></a>
<?php endfor; ?>
</div>
</div>
</body>
</html>




