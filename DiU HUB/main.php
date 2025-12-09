<?php
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interface</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form_box active" id="login-form">
            <?php
            if(isset($_SESSION['login_error'])){
                echo "<p class='error'>".$_SESSION['login_error']."</p>";
                unset($_SESSION['login_error']);
            }
            
            ?>
            <form action="login_register.php" method ="post">
                <h2>Login</h2>
                <input type="email" name="email" placeholder="Type your email">
                <input type="password" name="password" placeholder="Type your password">
                <button type="submit" name="login">Login</button>
                <p>Don't have any account??? <a href="#" onclick="showform('register-form')">Register</a> </p>
            </form>
        </div>

        <div class="form_box" id="register-form">
            <form action="login_register.php" method ="post">
            <?php
            if(isset($_SESSION['register_error'])){
                echo "<p class='error'>".$_SESSION['register_error']."</p>";
                unset($_SESSION['register_error']);
            }
            if(isset($_SESSION['register_success'])){
                echo "<p class='success'>".$_SESSION['register_success']."</p>";
                unset($_SESSION['register_success']);
            }
            ?>

                <h2>Registration</h2>
                <input type="text" name="fname" placeholder="First Name">
                <input type="text" name="lname" placeholder="Last Name">
                <input type="email" name="email" placeholder="Type your Email">
                <input type="password" name="password" placeholder="Type your Password">
                <button type="submit" name="register">Register</button>
                <p>Allready have an account??? <a href="#" onclick="showform('login-form')">Login</a> </p>
            </form>
        </div>
    </div>
    <script src="javascript.js"></script>
    <script>
    window.onload = function() {
        <?php
        if(isset($_SESSION['active_form'])){
            echo "showform('".$_SESSION['active_form']."');";
            unset($_SESSION['active_form']);
        }
        ?>
    };
    </script>
</body>
</html>