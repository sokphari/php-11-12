<?php
    include('db.php');
    # insert id , username , address , phone , date , profile
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username = htmlspecialchars($_POST['username']);
        $address  = htmlspecialchars($_POST['address']);
        $phone    = htmlspecialchars($_POST['phone']);
        $date     = htmlspecialchars($_POST['user_date']);
        //move upload file
        $profile = $_FILES['profile']['name'];
        $tmp     = $_FILES['profile']['tmp_name'];
        $path    = 'upload/'.$profile;
        //move file upload to folder
        if(move_uploaded_file($tmp,$path)){
            #insert sql query
            $insert = "INSERT INTO `users-tb`
            (`username`,`address`,`phone`,`user_date`,`profile`)
            values 
            ('$username','$address','$phone','$date','$profile')
            ";
            #excecute code to db
            $res = $config->query($insert);
            if($res){
                echo 'Insert date successfully';
            }else{
                echo 'Error';
            }
        }
    } 
?>