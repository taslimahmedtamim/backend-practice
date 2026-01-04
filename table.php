<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p id="demo"></p>
    <script>
        var t = "<table border='1'>";
            for(var i = 1; i <=5; i++){
                t += "<tr>";
                for(var j = 1; j <=5; j++){
                    t += "<td>  " + i + j + "</td>";
                }
                t += "</tr>";
            }
        t += "</table>";
        document.getElementById("demo").innerHTML = t;
    </script>
</body>
</html>


<?php
    $t = "<table border='1'>";
    for($i = 1; $i <=5; $i++){
        $t .= "<tr>";
        for($j = 1; $j <=5; $j++){
            $t .= "<td>  " . $i . $j . "</td>";
        }
        $t .= "</tr>";
    }
    $t .= "</table>";
    echo $t;
?>

<?php
    echo "<table border='1'>";

    for ($i = 1; $i <= 5; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= 5; $j++) {
            echo "<td>$i$j</td>";
        }
        echo "</tr>";
    }

    echo "</table>";

?>