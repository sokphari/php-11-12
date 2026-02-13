<?php
    include('db.php');
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = $_POST['username'];
        $sex = $_POST['sex'];
        $address = $_POST['address'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $insert = "INSERT INTO `users-tb`
        (username,sex,address,email,password)
        values
        ('$username','$sex','$address','$email','$password')
        ";
        $res = $config->query($insert);
        if($res){
            echo 'success';
        }else{
            echo 'error';
        }
    }