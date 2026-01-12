<?php

 
include 'conn.php';    



if(isset($_POST['insert'])){
    $studentId=$_POST['student_id'];
    $studentName=$_POST['student_name'];
    $studentClass=$_POST['student_class'];

    // prepare the query
      $query = "INSERT INTO student(id, name, class) VALUES('$studentId','$studentName','$studentClass')";

   

    // execute the query
    $result= $conn->query($query);
    if($result){
        echo "Data inserted successfully";
          header("Location: list.php");
    }else{
        echo $conn->error;
    }

}elseif(isset($_POST['update'])){
    $studentId=$_POST['student_id'];
    $studentName=$_POST['student_name'];
    $studentClass=$_POST['student_class'];

    // prepare the query
     $query = "UPDATE student set name='$studentName', class='$studentClass' WHERE id='$studentId'";
  
    // execute the query
    $result= $conn->query($query);
    if($result){
        echo "Data updated successfully";
        header("Location: list.php");
    }else{
        echo $conn->error;
    }

}

if(isset($_GET['id'])){
    $studentId=$_GET['id'];
   

    // prepare the query
     $query = "DELETE FROM student WHERE id='$studentId'";
  
    // execute the query
    $result= $conn->query($query);
    if($result){
        echo "Data deleted successfully";
        header("Location: list.php");
    }else{
        echo $conn->error;
    }

}
    
    