<!-- function have 2 type -->
<!-- 1 . build in function -->
<!-- 2 . user define function -->



<!-- 1. function return --> <!-- return with parameter && non parameter  -->
<!-- 2. function non return -> return with parameter && none parameter  -->


<?php

//function non return non parameter
function sum(){
    $a = 10; $b =10;
    $sum = $a + $b;
    echo $sum;
}
//function non return with parameter
function sub($x,$y){
    $sub= $x - $y;
    echo $sub;
}

//function return non parameter
function mul(){
    $z = 10; $c = 10;
    $mul = $z * $c;
    return $mul;
}

//function return with parameter

function Greeting($i,$j){
    $greet = $i + $j;
    return $greet;
}

//calling function use in main like c++


sum(); // result 20
echo "<br>".sum()*100;
echo "<br>";
sub(100,50); //agurment return = 50

//--------------
//funciton return
echo "<br>";
echo 'Return Function:'.mul(); //result 100
echo '<br>';
echo 'Return Function calculator :'.mul()*100; //result 100 * 100 = 10000

//function return with parameter
echo "<br>";
echo 'Return Function:'.Greeting(100,100);
echo '<br>';
echo 'Return Function calculator :'.Greeting(100,100)*100;

