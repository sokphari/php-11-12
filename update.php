<?php
include('db.php');

$id = intval($_POST['id'] ?? 0);   // ✅ must match formData.append("id", ...)

if($id <= 0){
    echo "invalid id";
    exit;
}

$username = $_POST['username'] ?? '';
$sex      = $_POST['sex'] ?? '';
$address  = $_POST['address'] ?? '';
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$update = "UPDATE `users-tb` SET
            username='$username',
            sex='$sex',
            address='$address',
            email='$email',
            password='$password'
          WHERE user_id=$id";

$res = mysqli_query($config, $update);

echo ($res ? "success" : "fail");