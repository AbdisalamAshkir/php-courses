<?php
header("Content-type: Application/json");
include("Conn.php");

// Safely check action
$action = $_POST['action'] ?? null;
if ($action === null) {
    echo json_encode(["status"=>false, "data"=>"Action is required"]);
    exit;
}

function readAll($conn){
    $data =array();
    $query = "SELECT * FROM `students`";
    $result =  $conn->query($query);

    if($result){
        while($row = $result->fetch_assoc()){
            $data[]= $row;
        }
        echo json_encode(["status"=>true,"data"=>$data]);
    }else{
        echo json_encode(["status"=>false,"data"=>$conn->error]);
    }
}

function readStudentInformation($conn){
    $id=$_POST['id'];
    $query = "SELECT * FROM `students` WHERE id = '$id'";
    $result =  $conn->query($query);

    $data=[];
    if($result){
        while($row = $result->fetch_assoc()){
            $data[]= $row;
        }
        echo json_encode(["status"=>true,"data"=>$data]);
    }else{
        echo json_encode(["status"=>false,"data"=>$conn->error]);
    }
}

function register($conn){
    $student_id =$_POST["id"];
    $student_Name =$_POST["name"];
    $student_Class =$_POST["class"];

    $query = "INSERT INTO students(id,name,class) VALUES ('$student_id', '$student_Name', '$student_Class')";
    $result = $conn->query($query);

    if($result){
        echo json_encode(["status"=>true,"data"=>"Student registered successfully"]);
    }else{
        echo json_encode(["status"=>false,"data"=>$conn->error]);
    }
}

function updateStudent($conn){
    $student_id = $_POST["id"];
    $student_Name = $_POST["name"];
    $student_Class = $_POST["class"];

    $query = "UPDATE students SET name='$student_Name', class='$student_Class' WHERE id='$student_id'";
    $result = $conn->query($query);

    if($result){
        echo json_encode(["status"=>true,"data"=>"Student updated successfully"]);
    }else{
        echo json_encode(["status"=>false,"data"=>$conn->error]);
    }
}

function deleteStudent($conn){
    $student_id = $_POST["id"];
    $query = "DELETE FROM students WHERE id='$student_id'";
    $result = $conn->query($query);

    if($result){
        echo json_encode(["status"=>true,"data"=>"Student deleted successfully"]);
    }else{
        echo json_encode(["status"=>false,"data"=>$conn->error]);
    }
}

// Call function based on action
if(function_exists($action)){
    $action($conn);
}else{
    echo json_encode(["status"=>false, "data"=>"Invalid action"]);
}
?>
