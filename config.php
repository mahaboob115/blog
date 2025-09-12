<?php
session_start();

$host = 'localhost';
$db = 'blog';
$user = 'root';
$pass = '';

try{
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    die("Database connection failed: ".$e->getMessage());
}

// CSRF Token functions
function generateToken(){
    if(empty($_SESSION['token'])){
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['token'];
}
function verifyToken($token){
    return isset($_SESSION['token']) && hash_equals($_SESSION['token'], $token);
}
?>





