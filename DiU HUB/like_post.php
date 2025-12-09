<?php
session_start();
require_once 'configuration.php';
if(!isset($_SESSION['user_id'])){
    echo "login_required";
    exit();
}
$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'];
$check = $conn->query("SELECT * FROM post_likes WHERE user_id='$user_id' AND post_id='$post_id'");
if($check->num_rows > 0){
    echo "already_liked";
    exit();
}
$conn->query("INSERT INTO post_likes (user_id, post_id) VALUES ('$user_id','$post_id')");
$res = $conn->query("SELECT COUNT(*) as cnt FROM post_likes WHERE post_id='$post_id'");
$row = $res->fetch_assoc();
echo $row['cnt'];
?>