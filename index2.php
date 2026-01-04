<!-- data fetch from database  -->
 <?php
    include("connection.php");
    
    $sql = "SELECT * FROM info WHERE name='momo'";
    $result = mysqli_query($con, $sql);
    $count = mysqli_num_rows($result);
    
    $count = mysqli_num_rows($result);
    if($count > 0){
        while($row = mysqli_fetch_assoc($result)){
            echo "$row[id]<br>";
            echo "$row[name]<br>";
            echo "$row[password]<br>";
            echo "$row[reg_time]<br>";
        }
    }
    else{
        echo "User not found";
    }
    mysqli_close($con);
 ?>