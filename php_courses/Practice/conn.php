<?php


$conn=new mysqli("Localhost", "root", "", "DB1");

if($conn->connect_error){
    echo ($conn->error);
}else{
    // echo "connected Seccessfully";
}

?>