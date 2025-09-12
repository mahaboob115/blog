<?php
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$limit = 5;
$page = max(1,(int)($_GET['page'] ?? 1));
$offset = ($page-1)*$limit;
$search = trim($_GET['search'] ?? '');

if($_SESSION['role']=='admin'){
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE title LIKE :search OR content LIKE :search");
    $countStmt->execute([':search'=>"%$search%"]);
    $totalPosts = $countStmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT posts.*, users.username 
        FROM posts JOIN users ON posts.user_id = users.id 
        WHERE posts.title LIKE :search OR posts.content LIKE :search
        ORDER BY posts.created_at DESC
        LIMIT :offset,:limit
    ");
} else {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE user_id=:uid AND (title LIKE :search OR content LIKE :search)");
    $countStmt->execute([':uid'=>$_SESSION['user_id'], ':search'=>"%$search%"]);
    $totalPosts = $countStmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT posts.*, users.username 
        FROM posts JOIN users ON posts.user_id = users.id 
        WHERE posts.user_id=:uid AND (posts.title LIKE :search OR posts.content LIKE :search)
        ORDER BY posts.created_at DESC
        LIMIT :offset,:limit
    ");
    $stmt->bindValue(':uid', $_SESSION['user_id'], PDO::PARAM_INT);
}

$totalPages = ceil($totalPosts/$limit);
$stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body{margin:0;font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;background:#f4f4f4;}
header{background:#007BFF;color:white;padding:15px 20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
header h2{margin:0;}
header .nav-links a{color:white;text-decoration:none;margin-left:10px;padding:6px 12px;border-radius:5px;font-weight:bold;}
header .nav-links a:hover{opacity:0.8;}
.container{width:90%;max-width:1000px;margin:20px auto;}
.button{padding:10px 15px;background:#28a745;color:white;border:none;border-radius:5px;text-decoration:none;font-weight:bold;margin-bottom:20px;display:inline-block;transition:0.3s;}
.button:hover{background:#218838;}
.search-bar{margin-bottom:20px;display:flex;gap:10px;flex-wrap:wrap;}
.search-bar input{flex:1;padding:10px;border-radius:5px;border:1px solid #ccc;font-size:16px;}
.search-bar button{padding:10px 20px;background:#17a2b8;color:white;border:none;border-radius:5px;font-weight:bold;cursor:pointer;transition:0.3s;}
.search-bar button:hover{background:#138496;}
.card-container{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;}
.card{background:white;padding:20px;border-radius:10px;box-shadow:0 3px 6px rgba(0,0,0,0.1);position:relative;display:flex;flex-direction:column;justify-content:space-between;}
.card h3{margin-top:0;margin-bottom:10px;color:#007BFF;}
.card p{flex:1;color:#333;line-height:1.4;}
.card small{color:#555;}
.card .actions{margin-top:15px;display:flex;gap:10px;flex-wrap:wrap;}
.card .actions a{padding:6px 12px;border-radius:5px;text-decoration:none;color:white;font-weight:bold;transition:0.3s;}
.card .actions a.edit{background:#ffc107;}
.card .actions a.edit:hover{background:#e0a800;}
.card .actions a.delete{background:#dc3545;}
.card .actions a.delete:hover{background:#c82333;}
.pagination{margin-top:20px;text-align:center;display:flex;gap:5px;flex-wrap:wrap;justify-content:center;}
.pagination a{padding:8px 12px;border:1px solid #007BFF;color:#007BFF;border-radius:5px;text-decoration:none;transition:0.3s;}
.pagination a.active, .pagination a:hover{background:#007BFF;color:white;}
@media(max-width:600px){header{flex-direction:column;align-items:flex-start;} header .nav-links{margin-top:10px;}}
</style>
</head>
<body>
<header>
<h2>Dashboard</h2>
<div class="nav-links">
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
</div>
</header>

<div class="container">
<a href="create_post.php" class="button">Create New Post</a>
<form class="search-bar" method="get">
<input type="text" name="search" placeholder="Search posts..." value="<?php echo htmlspecialchars($search); ?>">
<button type="submit">Search</button>
</form>

<div class="card-container">
<?php foreach($posts as $p): ?>
<div class="card">
<h3><?php echo htmlspecialchars($p['title']); ?></h3>
<p><?php echo nl2br(htmlspecialchars($p['content'])); ?></p>
<small>By <?php echo htmlspecialchars($p['username']); ?> | <?php echo $p['created_at']; ?></small>
<?php if($_SESSION['role']=='admin' || $_SESSION['user_id']==$p['user_id']): ?>
<div class="actions">
<a href="edit_post.php?id=<?php echo $p['id']; ?>" class="edit">Edit</a>
<a href="delete_post.php?id=<?php echo $p['id']; ?>" class="delete" onclick="return confirm('Are you sure?');">Delete</a>
</div>
<?php endif; ?>
</div>
<?php endforeach; ?>
</div>

<div class="pagination">
<?php for($i=1;$i<=$totalPages;$i++): ?>
<a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" class="<?php echo ($i==$page)?'active':''; ?>"><?php echo $i; ?></a>
<?php endfor; ?>
</div>
</div>
</body>
</html>
