<!DOCTYPE html>
<html>
<head>
    <title>AJAX CRUD</title>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial;
            background:#f4f4f4;
            padding:30px;
        }

        .container{
            max-width:900px;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:10px;
        }

        input{
            width:100%;
            padding:10px;
            margin:10px 0;
        }

        button{
            padding:10px 20px;
            background:#007bff;
            color:white;
            border:none;
            cursor:pointer;
        }

        table{
            width:100%;
            margin-top:20px;
            border-collapse:collapse;
        }

        table,th,td{
            border:1px solid #ddd;
        }

        th,td{
            padding:10px;
            text-align:center;
        }

        .delete{
            background:red;
        }

        .edit{
            background:green;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>AJAX CRUD</h2>

    <input type="hidden" id="id">

    <input type="text" id="name" placeholder="Enter Name">

    <input type="text" id="father_name" placeholder="Enter Father Name">

    <input type="email" id="email" placeholder="Enter Email">

    <input type="number" id="phone_no" placeholder="92-xxxxxxxxxx">

    <button id="save">Save</button>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Father Name</th>
                <th>Email</th>
                <th>Phone No</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="table-data"></tbody>
    </table>

</div>

<script>

loadData();

function loadData()
{
    $.ajax({
        url:"fetch.php",
        type:"GET",
        success:function(data){
            $("#table-data").html(data);
        }
    });
}

$("#save").click(function(){

    let id = $("#id").val();
    let name = $("#name").val();
    let father_name = $("#father_name").val();
    let email = $("#email").val();
    let phone_no = $("#phone_no").val();

    $.ajax({
        url:"insert.php",
        type:"POST",
        data:{
            id:id,
            name:name,
            father_name:father_name,
            email:email,
            phone_no:phone_no
        },
        success:function(response){

            loadData();

            $("#id").val('');
            $("#name").val('');
            $("#father_name").val();
            $("#email").val('');
            $("#phone_no").val('');

            $("#save").text("Save");
        }
    });
});

$(document).on("click",".delete",function(){

    let id = $(this).data("id");

    $.ajax({
        url:"delete.php",
        type:"POST",
        data:{id:id},
        success:function(){
            loadData();
        }
    });

});

$(document).on("click",".edit",function(){

    $("#id").val($(this).data("id"));
    $("#name").val($(this).data("name"));
    $("#father_name").val($(this).data("name"));
    $("#email").val($(this).data("email"));
    $("#phone_no").val($(this).data("phone_no"));

    $("#save").text("Update");

});

</script>

</body>
</html>