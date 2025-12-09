<?php
session_start();
require_once 'configuration.php';
if(!isset($_SESSION['user_id'])) {
    exit('Login required');
}
if(isset($_GET['query'])){
    $query = $conn->real_escape_string($_GET['query']);
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT id, first_name, last_name, email 
            FROM users 
            WHERE (first_name LIKE '%$query%' OR last_name LIKE '%$query%') 
              AND id != '$user_id'
            LIMIT 10";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        echo '<ul>';
        while($row = $result->fetch_assoc()){
            echo '<li>'.$row['first_name'].' '.$row['last_name'].' ('.$row['email'].')</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>No friends found.</p>';
    }
}
?>
