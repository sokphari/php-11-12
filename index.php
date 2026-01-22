<?php

    // Variable 
    // javascript var let const
    //php int float double string boolean = true and false

    $a = 10; //int 
    $b = 10.10; // flaot
    $name = "Sokphary"; //string
    $bool = false; // boolean



    //display data

    echo "Value a : " . $a ."<br>";
    echo "Value b : " . $b."<br>";
    echo "Value name : " . $name."<br>";
    echo "Value bool : " . $bool;


    $id = 10;
    $name = "sokphary";
    $gender = "Male";

    $id1 = 20;

    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- style bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NAME</th>
                    <th>Gender</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td> <?php echo $id ?> </td>
                    <td> <?php echo $name ?></td>
                    <td> <?php echo $gender ?></td>
                    <td> 
                        <a href="" class="btn btn-primary">EDIT</a>
                        <a href="" class="btn btn-warning">DELETE </a>
                    </td>
                </tr>
                <tr>
                    <td> <?php echo $id1 ?> </td>
                    <td> <?php echo $name ?></td>
                    <td> <?php echo $gender ?></td>
                    <td> 
                        <a href="" class="btn btn-primary">EDIT</a>
                        <a href="" class="btn btn-warning">DELETE </a>
                    </td>
                </tr>
                <tr>
                    <td> <?php echo $id ?> </td>
                    <td> <?php echo $name ?></td>
                    <td> <?php echo $gender ?></td>
                    <td> 
                        <a href="" class="btn btn-primary">EDIT</a>
                        <a href="" class="btn btn-warning">DELETE </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>



