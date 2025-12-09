<?php
session_start();
require_once 'configuration.php';
if(isset($_POST['register'])){
    $first_name = $_POST['fname'];
    $last_name = $_POST['lname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'],PASSWORD_BCRYPT);
    $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
    if($checkEmail->num_rows > 0){
        $_SESSION['register_error'] = 'Email is already registered!!!!!';
        $_SESSION['active_form'] = 'register-form';
    }else{
        $conn->query("INSERT INTO users (first_name, last_name, email, password) VALUES ('$first_name','$last_name','$email','$password')");
        $_SESSION['register_success'] = 'Registration Successfull!!!';
        $_SESSION['active_form'] = 'login-form';
    }
    header("Location: main.php");
    exit();
}
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if($result->num_rows == 0){
        $_SESSION['login_error'] = "Email not Found!!!!";
        $_SESSION['active_form'] = "login-form";
        header("Location: main.php");
        exit();
    }else{
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['first_name'];
            $_SESSION['login_success'] = "Login Successfull!!!";
            header("Location: dashboard.php");
            exit();
        }else{
            $_SESSION['login_error'] = "Incorrect Password";
            $_SESSION['active_form'] = "login-form";
            header("Location: main.php");
            exit();
        }
    }
}
?>