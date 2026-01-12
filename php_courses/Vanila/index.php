<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register student</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" 
     rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" 
     crossorigin="anonymous">
</head>
<body>

<?php
if(isset($_GET["id"])){
    $id =$_GET["id"];
    $name =$_GET["name"];
    $class=$_GET["class"];
}else{
    $id = "";
    $name = "";
    $class = "";
}

?>
    <div class="container">
        <div class="row  justify-content-center mt-4">
            <div class="col-sml-8">
                <div class="card">
                    <div class="card-body ">
                        <!-- // we add operation.php and method=post -->
                        <form action="operation.php"  method="POST">
                            <div class="form-groups m-2">
                                <!-- <label for="id">StudentyId</label> -->
                                <input type="text" name="student_id" id="" class="form-control"
                                 placeholder="Enter  Student Id" value= "<?php echo $id; ?>">
                            </div>
                            <div class="form-group m-2">
                                <input type="text" name="student_name" id="" class="form-control"
                                placeholder= "Enter Student Name" value= "<?php echo $name; ?>" >
                            </div>
                             <div class="form-group m-2">
                                <input type="text" name="student_class" id="" class="form-control"
                                placeholder= "Enter Student Class"  value= "<?php echo $class; ?>">
                            </div>

                            <button type="submit"  name="insert" class="btn btn-success m-2">Save info</button>
                             <button type="submit"  name="update" class="btn btn-info m-2">update info</button>


                        </form>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
 integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" 
crossorigin="anonymous"></script>
</body>
</html>