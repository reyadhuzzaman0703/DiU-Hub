<?php
session_start();
require_once 'configuration.php';
if(!isset($_SESSION['user_id'])){
    header("Location: main.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Friend List</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <img src="logo.png" alt="Logo" style="height:40px;">
        </div>
        <div class="menu">
            <a href="dashboard.php">Home</a>
            <a href="friend_list.php" class="active">Friend List</a>
            <a href="my_profile.php">My Profile</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Friend List</h2>
        <?php
        $sql = "SELECT first_name, last_name, email FROM users ORDER BY id ASC";
        $result = $conn->query($sql);

        if($result->num_rows > 0){
            echo '<table border="1" cellpadding="5" cellspacing="0">';
            echo '<tr><th>SL.</th><th>Name</th><th>Email</th></tr>';
            $count = 1;
            while($row = $result->fetch_assoc()){
                echo '<tr>';
                echo '<td>'.$count.'</td>';
                echo '<td>'.$row['first_name'].' '.$row['last_name'].'</td>';
                echo '<td>'.$row['email'].'</td>';
                echo '</tr>';
                $count++;
            }
            echo '</table>';
        } else {
            echo '<p>No registered users yet.</p>';
        }
        ?>
    </div>
</body>
</html>
