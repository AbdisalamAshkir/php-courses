<?php


//you can coneect database those two process now we use object oriented
//object oriented
// procedural


//to connect database we need to heve 
// 1. host
// 2. user
// 3. password
// 4. database

// create connection
$conn =new mysqli("localhost", "root", "", "vanila");

// check if connection is successful
if ($conn->connect_error){
    echo ($conn->error);
}else{
    // echo "connected successfully";
}


?>