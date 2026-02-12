<?php
    session_start();
    include('../config.php');
    // if(!isset($_COOKIE['is_login'])){
    if(!isset($_SESSION['is_login'])){
        header('location: ../auth/login.php');
        exit;
    }else{
        if($user['role'] && $user['role']==0){
            header('location: ../client/index.php');
            exit;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Dashboard</h3>
    <a href="../auth/logout.php">logout</a>
</body>
</html>