<?php
session_start();
require_once 'configuration.php';
if(!isset($_SESSION['user_id'])){
    exit();
}
$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'];
$comment = $_POST['comment'];

if(!empty($comment)){
    $stmt = $conn->prepare("INSERT INTO post_comments (post_id, user_id, comment, commented_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $post_id, $user_id, $comment);
    if($stmt->execute()){
        $last_id = $conn->insert_id;
        $sql = "SELECT post_comments.*, users.first_name, users.last_name 
                FROM post_comments 
                JOIN users ON post_comments.user_id = users.id 
                WHERE post_comments.comment_id = $last_id";
        $res = $conn->query($sql);
        if($res->num_rows > 0){
            $row = $res->fetch_assoc();
            $time = date("d/m/Y h:i A", strtotime($row['commented_at']));
            echo '<div class="single_comment">';
            echo '<b>'.$row['first_name'].' '.$row['last_name'].'</b>: '.$row['comment'];
            echo ' <span style="font-size:12px; color:#555;">'.$time.'</span>';
            echo '</div>';
        }
    }
}
?>
