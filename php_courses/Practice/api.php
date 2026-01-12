<?php

header("content-type: Application/json");

include("conn.php");

$action =$_POST['action']??null;
if($action ===null){
    echo json_encode(["status"=>false, "data"=>"Action is required"]);
    exit;
}


function readAll($conn){
    $data=array();
    $query = "SELECT * FROM students";
    $result = $conn->query($query);

    if($result){
        while($row=$result->fetch_assoc()){
            $data[]=$row;
        }
        echo json_encode(["status"=>true, "data"=>$data]);
    }else{
        echo json_encode(["status"=>false, "data"=>$conn->error]);
    }
}


function readStudentinformstion($conn){
    $id=_POST['id'];
    $query = "SELECT * FROM students WHERE id='$id'";

$result=$conn->query($query);
$data=[];
if($result){
    while($row=$result->fetch_assoc()){
        $data[]=$row;
    }
    echo json_encode(["status"=>true, "data"=>$data]);
}else{
    echo json_encode(["status"=>false, "data"=>$conn->error]);
}



}

?>