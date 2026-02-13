<?php
include('db.php');

$id = intval($_POST['user_id'] ?? 0);

if ($id <= 0) {
    echo "invalid id";
    exit;
}

$delete = "DELETE FROM `users-tb` WHERE `user_id` = $id";
$res = mysqli_query($config, $delete);

if (!$res) {
    echo "SQL error: " . mysqli_error($config);
    exit;
}

if (mysqli_affected_rows($config) > 0) {
    echo 'success';
} else {
    echo 'not found id';
}