<?php

include "config.php";

$id = $_POST['id'];

mysqli_query(
    $conn,
    "DELETE FROM crud_ajax WHERE id='$id'"
);