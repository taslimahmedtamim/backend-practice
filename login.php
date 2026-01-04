<?php
   include("connection.php");
?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <form action="login.php" method = "POST">
        <label for="">Username: </label>
        <input type="text" name="username">
        <br><br>
        <label for="">Password:</label>
        <input type="Password" name="password">
        <br><br>
        <input type="submit" value="Login" name="submit">
        <a href="create.php">create account</a>
    </form>
 </body>
 </html>


<?php
    
   if(isset($_POST['submit'])){
      $user = $_POST['username'];
      $pass = $_POST['password'];
      $sql = "SELECT * FROM registration WHERE username='$user' AND password = '$pass'";
      $result = mysqli_query($con, $sql);
      $count = mysqli_num_rows($result);
      if($count == 1){
         header('location:profile.html');
      }
      else{
         echo "<script>alert('Invalid username or password');</script>";
      }
   }
   mysqli_close($con);
?>