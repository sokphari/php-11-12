<?php

//code , name , qty , price , total = qty * price , payment ,discount

$code_product = 1101;
$name_product = "Coca Cola";
$qty = 100;
$product_price = 5000;
$total_product = $qty * $product_price;

//Condition
if($total_product>=1 && $total_product<=10){
    $discount = 10;
}else if($total_product>=10 && $total_product<=20){
    $discount = 20;
}elseif($total_product>=20 && $total_product<=30){
    $discount = 30;
}elseif($total_product>=30 && $total_product<=40){
    $discount = 40;
}elseif($total_product>=40 && $total_product<=50){
    $discount = 50;
}elseif($total_product>=50 && $total_product<=60){
    $discount = 60;
}else{
    $discount = 70;
}
///payment to staff
$payment = $total_product - ($total_product * $discount/100);

//display information product invoice
echo "Code Product : ".$code_product."<br>";
echo "Name Product : ".$name_product."<br>";
echo "Qty Product : ".$qty."<br>";
echo "Price Product : ".$product_price."<br>";
echo "Total Product : ".$total_product."<br>";
echo "Dis Product : ".$discount."<br>";
echo "Payment Product : ".$payment."<br>";