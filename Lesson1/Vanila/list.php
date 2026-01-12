

  <?php

  include 'conn.php';

  ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" 
     rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" 
     crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-sm-8">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Class</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $query = "SELECT * FROM student";
                        $result = $conn->query($query);
                        $htmlTable = "";
                        if ($result){
                            
                     

                             $htmlTable .= "<tr>";
                            while($row = $result->Fetch_assoc()){

                                $htmlTable .= "<td>".$row ["id"]."</td>";
                                $htmlTable .= "<td>".$row ["name"]."</td>";
                                $htmlTable .= "<td>".$row ["class"]."</td>";
                        // we create a link to update the student info 
                        $Update_Link="index.php?"."id=".$row["id"]."&name=".$row["name"]."&class=".$row["class"];
                        $delete_Links="operation.php?"."id=".$row['id'];

                                $htmlTable .= "<td>".'<a href="'.$Update_Link.'" class="btn btn-success p-1">update </a>'.
                                '<a href="'.$delete_Links.'" class="btn btn-danger m-1 p-1">Delete </a>'."</td>";
                                $htmlTable .= "</tr>";
                               
                            }

                               echo $htmlTable;

                        }else {
                             echo $conn->error;
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
 integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" 
crossorigin="anonymous"></script>
</body>
</html>