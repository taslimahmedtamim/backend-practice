<?php
    echo "<ul>";
    for($i = 1; $i <= 10; $i++) {
        echo "<li>Item " . $i . "</li>";
    }
    echo "</ul>";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p id = "demo"></p>
    <script>
        var list = "<ul>";
            for(var i = 1; i<=10; i++){
                list+= "<li> Item : " + i + "</li>";
            }
        list += "</ul>";
        document.getElementById("demo").innerHTML = list;
    </script>
</body>
</html>