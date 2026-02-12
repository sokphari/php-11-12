<?php
    session_start();
    include('../config.php');
    if(isset($_POST['register'])){
        $name = htmlspecialchars($_POST['name']);
        if(!filter_var($_POST['email'],FILTER_VALIDATE_EMAIL));
        $email = $_POST['email'];
        $gender = htmlspecialchars($_POST['gender']);
        $password = $_POST['password'];

        $insert = "INSERT INTO `users_tb` 
        (name,email,gender,password)
        values
        ('$name','$email','$gender','$password')
        ";

        $res = mysqli_query($config,$insert);
        if($res){
            header('location: ../auth/login.php');
            exit;
        }else{
            header('location: ../auth/register.php');
            exit;
        }

    }
    if(isset($_POST['login'])){
        $email = $_POST['email'];
        $password = $_POST['password'];
        global $config;
        $select = "SELECT email,password,role FROM `users_tb` 
        WHERE `email`='$email' AND `password`='$password'
        ";
        $res = mysqli_query($config,$select);
        if($res){
            if(mysqli_num_rows($res)>0){
                $user = $res->fetch_assoc();
                // setcookie('is_login',$user['email'],time()+3600,'/');
                // setcookie('role',$user['role'],time()+3600,'/');
                $_SESSION['is_login'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                if($user['role']==0){
                    header('location: ../client/index.php');
                    exit;
                }else{
                    header('location: ../admin/dashboard.php');
                    exit;
                }
            }else{
                header('location: ../auth/register.php');
            }
        }

    }

?>
<!-- 60 * 60 = 3600 -->