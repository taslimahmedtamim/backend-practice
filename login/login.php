<?php
include("connection.php");

if(isset($_POST['submit'])){
    $user=$_POST['user'];
    $pass=$_POST['pass'];

    $sql="SELECT * from registration where username='$user' and password='$pass'";
    $result=mysqli_query($conn,$sql);
    $count=mysqli_num_rows($result);
    if($count==1){
        header('location:page_layout.html');
    }
    else{
        echo "<script>alert('invalid username or password');</script>";
    }
}
?>
