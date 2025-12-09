<?php
session_start();
require_once 'configuration.php';
if(!isset($_SESSION['user_id'])){
    header("Location: main.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$content = trim($_POST['content']);
$image_path = "";
if(isset($_FILES['post_image']) && $_FILES['post_image']['error'] == 0){
    $target_dir = "uploads/";
    if(!is_dir($target_dir)){
        mkdir($target_dir, 0777, true);
    }
    $file_name = time() . "_" . basename($_FILES['post_image']['name']);
    $target_file = $target_dir . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];
    if(in_array($file_type, $allowed)){
        if(move_uploaded_file($_FILES['post_image']['tmp_name'], $target_file)){
            $image_path = $target_file;
        }
    }
}
$sql = "INSERT INTO posts (user_id, content, image, created_at) 
        VALUES (?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $user_id, $content, $image_path);

if($stmt->execute()){
    header("Location: dashboard.php");
    exit();
}else{
    echo "Error saving post!";
}
?>
