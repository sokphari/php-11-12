<?php
include('db.php');

$select = "SELECT * FROM `users-tb` ORDER BY user_id DESC";
$res = mysqli_query($config, $select);

while($row = mysqli_fetch_assoc($res)){
    echo '
    <tr>
        <td>'.$row["user_id"].'</td>
        <td>'.$row["username"].'</td>
        <td>'.$row["sex"].'</td>
        <td>'.$row["address"].'</td>
        <td>'.$row["email"].'</td>
        <td>'.$row["password"].'</td>
        <td>
            <button type="button" onclick="editUser('.$row["user_id"].')">Edit</button>
            <button type="button" onclick="deleteUser('.$row["user_id"].')">Delete</button>
        </td>
    </tr>';
}