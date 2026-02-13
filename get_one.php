<?php
include('db.php');

$id = intval($_POST['user_id'] ?? 0);
if($id <= 0){
    echo "invalid";
    exit;
}

$select = "SELECT * FROM `users-tb` WHERE user_id=$id LIMIT 1";
$res = mysqli_query($config, $select);

if(mysqli_num_rows($res) == 1){
    $row = mysqli_fetch_assoc($res);
    echo json_encode($row);
} else {
    echo "notfound";
}