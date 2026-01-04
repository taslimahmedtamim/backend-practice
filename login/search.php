<?php
include("connection.php");

if(isset($_POST['submit'])){
    $id = $_POST['id'];

    $sql = "select * from studentinfo where ID=$id";
    $run = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_array($run)){
        $ID = $row["ID"];
        $Name = $row["FirstName"];
        $Email = $row["Email"];
        echo $id. " ". $Name." ".$Email."<br>";
    }
}
?>
