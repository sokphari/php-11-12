<?php

    $sc1 = 100;
    $sc2 = 100;
    $sc3 = 100;
    $sc4 = 100;
    $sc5 = 100;

    //calculate
    $total = $sc1 + $sc2 + $sc3 + $sc4 + $sc5; // qty * price    ; price = 2500  qty = 5 

    //average 
    $average = $total / 5;

    $grad = "";

    //condition 
    // p && q => 1 && 1 = 1 , p || a => 1 || 0 = 1
    if($average>=90 && $average<=100){
        $grad = "A";
        $dis = 10;
    }elseif($average>=80 && $average<90){
        $grad = "B";
    }elseif($average>=70 && $avaerage<80){
        $grad = "C";
    }elseif($average>=60 && $average<70){
        $grad = "D";
    }elseif($average>=50 && $average<60){
        $grad = "E";
    }else{
        $grad = "F";
    }

    $payment = $total - ($toal * $dis/100);

    //Display data 

    echo "Sc1 = $sc1"."<br>";
    echo 'Sc2 = '.$sc2.'<br>';
    echo 'Sc3 = '.$sc3.'<br>';
    echo 'Sc4 = '.$sc4.'<br>';
    echo 'Sc5 = '.$sc5.'<br>';
    echo 'Total = '.$total.'<br>';
    echo 'Average = '.$average.'<br>';
    echo 'Grade = '.$grad.'<br>';



?>