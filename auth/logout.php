<?php
    session_start();
    include('../config.php');
    // setcookie('is_login',$user['email'],time()-3600,'/');
    // setcookie('role',$user['role'],time()-3600,'/');
    session_destroy();
    unset($_SESSION['is_login']);
    unset($_SESSION['role']);
    header('location: login.php');
?>