<?php
    try{
        $config = new mysqli('127.0.0.1','root','','php-11');
        if($config){
            // echo 'connection successfully';
        }
    }catch(Exception $e){
        echo 'Error'.$e->getMessage();
    }
?>