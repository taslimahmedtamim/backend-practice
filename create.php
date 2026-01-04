<?php
    include("connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
</head>
<body>
    <form action="create.php" method = "POST">
        <label for="">Username: </label>
        <input type="text" name="username">
        <br><br>
        <label for="">Password:</label>
        <input type="Password" name="password">
        <br><br>
        <input type="submit" value="Create Account" name="submit">
    </form>
</body>
</html>

<?php

    if(isset($_POST['submit'])){
        $user = $_POST['username'];
        $pass = $_POST['password'];
        $sql = "INSERT INTO registration (username, password) VALUES ('$user', '$pass')";
        $result = mysqli_query($con, $sql);
    }

    mysqli_close($con);
?>