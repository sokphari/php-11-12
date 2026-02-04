<?php
    try{
        $con = new mysqli('localhost','root','','php-11');
        echo 'success';
    }catch(Exception $e){
        echo 'Error'.$e->getMessage();
    }
?>