<?php
    header("Content-Type: application/json; charset=utf-8");    
    $info = [
    "name" => $_POST["username"],
    "email" => $_POST["email"],
    "tel" => $_POST["tel"],
    ];
    
    echo json_encode($info);
?>
