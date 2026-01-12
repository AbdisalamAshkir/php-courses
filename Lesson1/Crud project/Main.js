$(document).ready(function(){

    // Show modal for Add new student
    $("#adingNewStudenty").click(function(){
        $("#studentyModel").modal("show");
        $("#studentyForm")[0].reset();
        $("#form_action").val("register");
        $("#id").prop("readonly", false); // allow new id
        $("#saveBtn").text("Save Student");
    });

    // Load all students on page load
    LoadingData();

    // Handle form submit (Add/Update)
    $("#studentyForm").submit(function(event){
        event.preventDefault();

        let form_data = new FormData(this);
        form_data.append("action", $("#form_action").val());

        $.ajax({
            method: "POST",
            dataType: "json",
            url: "api.php",
            data: form_data,
            contentType: false,
            processData: false,
            success: function(data) {
                alert(data.data);
                $("#studentyModel").modal("hide");
                $("#studentyForm")[0].reset();
                $("#studentyTable tbody").empty();
                LoadingData();
            }
        });
    });

    // Load students into table
    function LoadingData(){
        let sendingData = { action: "readAll" };

        $.ajax({
            method: "POST",
            dataType: "json",
            url: "api.php",
            data: sendingData,
            success: function(data){
                let status = data.status;
                let response = data.data;

                let tr = '';
                if(status){
                    response.forEach(item=>{
                        tr += "<tr>";
                        tr += `<td>${item.id}</td>`;
                        tr += `<td>${item.name}</td>`;
                        tr += `<td>${item.class}</td>`;
                        tr += `<td>
                                <a class="btn btn-info update_info" update_id=${item.id}><i class='fa fa-edit'></i></a>
                                <a class='btn btn-danger delete_info' delete_id=${item.id}><i class='fa fa-trash'></i></a>
                               </td>`;
                        tr += "</tr>";
                    });
                    $("#studentyTable tbody").html(tr);
                }
            }
        });
    }

    // Fetch data for edit
    function fetchInfo(id){
        let sendingData = { action: "readStudentInformation", id: id };

        $.ajax({
            method: "POST",
            dataType: "json",
            url: "api.php",
            data: sendingData,
            success: function(data){
                let status = data.status;
                let response = data.data;

                if(status && response.length > 0){
                    let student = response[0];

                    $("#studentyModel").modal("show");
                    $("#id").val(student.id).prop("readonly", true); // lock id when editing
                    $("#name").val(student.name);
                    $("#class").val(student.class);

                    $("#form_action").val("updateStudent");
                    $("#saveBtn").text("Update Student");
                }
            }
        });
    }

    // Update button click
    $("#studentyTable").on("click", "a.update_info", function(){
        let id = $(this).attr("update_id");
        fetchInfo(id);
    });

    // Delete button click
    $("#studentyTable").on("click", "a.delete_info", function(){
        let id = $(this).attr("delete_id");
        if(confirm("Are you sure you want to delete this student?")){
            $.ajax({
                method: "POST",
                dataType: "json",
                url: "api.php",
                data: { action: "deleteStudent", id: id },
                success: function(data){
                    alert(data.data);
                    $("#studentyTable tbody").empty();
                    LoadingData();
                }
            });
        }
    });

});
