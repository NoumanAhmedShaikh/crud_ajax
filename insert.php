<?php

include "config.php";

$id = $_POST['id'];
$name = $_POST['name'];
$father_name = $_POST['father_name'];
$email = $_POST['email'];
$phone_no = $_POST['phone_no'];

if($id == "")
{
    mysqli_query($conn,"INSERT INTO crud_ajax(name,father_name,email,phone_no)
        VALUES('$name','$father_name','$email','phone_no')"
    );
}
else
{
    mysqli_query(
        $conn,
        "UPDATE crud_ajax
        SET name='$name',
        father_name = '$father_name',
        email='$email',
        phone_no = 'phone_no'
        WHERE id='$id'"
    );
}