<!-- method Post , Get -->
<!-- Method Post Use for Send data from form to $variable  -->
<!-- Method Get Use for get data -->
<!-- Html -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="text" name="name" id="">
        <input type="text" name="gender" id="">
        <input type="text" name="address" id="">
        <input type="file" name="image" id="">
        <button type="submit" name="submit">save</button>
    </form>
</body>
</html>

<?php
    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $address = $_POST['address'];
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name']; //taporary
        $path = 'upload/'.$image;
        move_uploaded_file($tmp,$path);
        echo $name.'<br>';
        echo $gender.'<br>';
        echo $address.'<br>';
        echo '<img src="upload/'.$image.'" alt="">';
    }

?>
