<?php
    include("connection.php");

    $sql = "SELECT * FROM registration";
    $result = mysqli_query($con,$sql);
    $row = mysqli_fetch_all($result, MYSQLI_ASSOC);
    $data = json_encode($row, JSON_PRETTY_PRINT);
    $file = "jFile".date("d-m-Y").".json";
    
    if(file_put_contents("json/{$file}", $data)){
        echo "File created successfully";
    }
    else{
        echo "Error creating file"; 
    }

?>