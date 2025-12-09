<?php
session_start();
require_once 'configuration.php';
if(!isset($_SESSION['user_id'])){
    header("Location: main.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <img src="logo.png" alt="Logo" style="height:40px;">
        </div>
        <div class="menu">
            <a href="dashboard.php">Home</a>
            <a href="friend_list.php">Friend List</a>
            <a href="my_profile.php">My Profile</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="head">
        <h1><b>My Posts</b></h1>
    </div>

    <div class="container">
        <div class="feed">
            <?php
            $sql = "SELECT posts.*, users.first_name, users.last_name 
                    FROM posts 
                    JOIN users ON posts.user_id = users.id 
                    WHERE posts.user_id = $user_id 
                    ORDER BY posts.created_at DESC";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $post_id = $row['post_id'];
                    $formatted_time = date("d/m/Y h:i A", strtotime($row['created_at']));
                    $like_count = $conn->query("SELECT COUNT(*) as cnt FROM post_likes WHERE post_id=$post_id")->fetch_assoc()['cnt'];
                    $comment_count = $conn->query("SELECT COUNT(*) as cnt FROM post_comments WHERE post_id=$post_id")->fetch_assoc()['cnt'];

                    echo '<div class="post">';
                    echo '<div class="post_header">';
                    echo '<b>'.$row['first_name'].' '.$row['last_name'].'</b>';
                    echo ' <span class="time">'.$formatted_time.'</span>';
                    echo '</div>';

                    echo '<div class="post_content">'.$row['content'].'</div>';
                    if(!empty($row['image'])){
                        echo '<img src="'.$row['image'].'" class="post_image" style="max-width:100%; margin-top:10px;">';
                    }

                    echo '<div class="post_action">';
                    echo '<button onclick="likePost('.$post_id.')">Like ('.$like_count.')</button>';
                    echo '<button onclick="toggleCommentBox('.$post_id.')">Comment ('.$comment_count.')</button>';
                    echo '</div>';

                    echo '<div id="comment_container_'.$post_id.'" class="comment_container">';
                    echo '<div class="comment_box" style="flex:1;">';
                    echo '<textarea id="comment_text_'.$post_id.'" placeholder="Write your comment"></textarea>';
                    echo '<button onclick="submitComment('.$post_id.')">Post</button>';
                    echo '</div>';

                    echo '<div id="comment_list_'.$post_id.'" class="comment_list">';
                    $comments_sql = "SELECT post_comments.*, users.first_name, users.last_name 
                                     FROM post_comments 
                                     JOIN users ON post_comments.user_id = users.id 
                                     WHERE post_id = $post_id 
                                     ORDER BY commented_at ASC";
                    $comments_result = $conn->query($comments_sql);
                    if($comments_result->num_rows > 0){
                        while($c = $comments_result->fetch_assoc()){
                            $comment_time = date("d/m/Y h:i A", strtotime($c['commented_at']));
                            echo '<div class="single_comment">';
                            echo '<b>'.$c['first_name'].' '.$c['last_name'].'</b>: '.$c['comment'];
                            echo ' <span style="font-size:12px; color:#555;">'.$comment_time.'</span>';
                            echo '</div>';
                        }
                    } else {
                        echo '<div>No comments yet.</div>';
                    }

                    echo '</div>'; 
                    echo '</div>'; 
                    echo '</div><br>'; 
                }
            } else {
                echo '<p>No posts yet.</p>';
            }
            ?>
        </div>
    </div>

    <script>
        function likePost(post_id){
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "like_post.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onload = function(){
                if(this.responseText === "already_liked"){
                    alert("You already liked this post!");
                } else {
                    var btn = document.querySelector('button[onclick="likePost('+post_id+')"]');
                    btn.innerText = "Like (" + this.responseText + ")";
                    btn.disabled = true; 
                }
            };
            xhr.send("post_id=" + post_id);
        }

        function toggleCommentBox(post_id){
            var container = document.getElementById('comment_container_'+post_id);
            container.style.display = (container.style.display === "flex") ? "none" : "flex";
        }

        function submitComment(post_id){
            var comment = document.getElementById('comment_text_'+post_id).value.trim();
            if(comment.length===0) return;

            var xhr = new XMLHttpRequest();
            xhr.open("POST", "add_comment.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onload = function(){
                if(this.responseText.trim() !== ""){
                    var list = document.getElementById("comment_list_"+post_id);
                    list.innerHTML += this.responseText;
                    document.getElementById("comment_text_"+post_id).value = "";

                    var btn = document.querySelector('button[onclick="toggleCommentBox('+post_id+')"]');
                    var count = list.querySelectorAll(".single_comment").length;
                    btn.innerText = "Comment (" + count + ")";
                }
            };
            xhr.send("post_id="+post_id+"&comment="+encodeURIComponent(comment));
        }
    </script>
</body>
</html>
