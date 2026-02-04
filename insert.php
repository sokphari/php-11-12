<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['pro_name'], $_POST['price'], $_POST['qty'], $_POST['stock'])) {
        $pro_name = $_POST['pro_name'];
        $price    = $_POST['price'];
        $qty      = $_POST['qty'];
        $stock    = $_POST['stock'];

        $sql = "INSERT INTO `product-tb` (`pro_name`,`price`,`qty`,`stock`)
                VALUES ('$pro_name','$price','$qty','$stock')";

        if ($con->query($sql)) {
            echo 'success';
        } else {
            echo 'db error';
        }
    } else {
        echo 'post empty';
    }
}
?>
