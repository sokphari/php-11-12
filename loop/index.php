<!-- for loop -->
<!-- start ; condition ; step -->
 <!-- [10,10,10]
 0,1,2 -->
 <?php
    // for($i = 1; $i <=10; $i+=2){ //i = 7 + 2 = 9
    //     echo $i."Hello World"."<br>";
    // }
    // 1 , 3 , 5 , 7 , 9

// while loop 
//syntax:
//start;
//while(condition){
//  statement
//  step++;
//}

    // $i = 10;
    // while($i<=50){
    //     echo $i."Hello Etec";
    //     $i++;
    // }

   //do while loop
    //    syntax :

    //    start;
    //     do{
    //         //statement
    //         step++;
    //     }while(condition);

    // $j = 100;
    // do{
    //     echo $j.'Hello Crush??';
    //     $j+=10; // j = 100 + 10;
    // }while($j<=1000);

    //foreach use with array object or with array one d and two d
    //syntax:
    //foreach($collection as $item){
    //    statement;
    //}

    $array = [
        'id'=>100,
        'name' => 'sokphary',
        'gender' => 'male',
        'phone' => 23456789
    ];
    // echo $array['id'];
    // echo $array['name'];
    // echo $array['gender'];
    // echo $array['phone'];
    // foreach($array as $value){
    //     echo $value;
    // }
    print_r($array)

?>

