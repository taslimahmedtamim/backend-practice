 <!-- <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <form action="index.php" method = "POST">
        <label for="">Username: </label>
        <input type="text" name="username">
        <br><br>
        <label for="">Password:</label>
        <input type="Password" name="password">
        <br><br>
        <input type="submit" value="Login">
    </form>
 </body>
 </html>
 -->

 
<!-- insert data into database -->
 <?php
    include("connection.php");
   //  $greetings = "Welcome to the Home Page!<br>";
   //  echo "{$greetings} <br> {$_POST["username"]} <br> {$_POST["password"]}";

   $sql = "INSERT INTO info (username, password)
   VALUES ('momo','1915251')";
   mysqli_query($con, $sql);
   mysqli_close($con);

 ?>