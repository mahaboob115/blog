<?php
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=:id");
$stmt->execute([':id'=>$id]);
$post = $stmt->fetch();
if($post && ($_SESSION['role']=='admin' || $_SESSION['user_id']==$post['user_id'])){
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id=:id");
    $stmt->execute([':id'=>$id]);
}
header("Location: dashboard.php");
exit;
?>

