<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PC Cases</title>
    <style>
        body { background:#f2f2f2; font-family: verdana; }
        .bord { border:5px solid black; border-radius:25px; background:white; text-align:center; padding:10px; }
        table, th, td { border:2px solid black; border-collapse:collapse; padding:8px; text-align:center; }
        table { width:95%; margin:auto; }
        button { padding:5px 40px; font-weight:bold; cursor:pointer; transition:0.3s; }
        button:hover { background:#008CBA; color:white; }
        a { text-decoration:none; }
        h2 { text-align:center; color: rgb(34,20,155); }
    </style>
</head>
<body>
    <div class="bord"><h1 style="color:rgb(34,20,155);">PC Cases</h1></div>
    <br>
    <div style="text-align:center">
        <a href="build.php"><button>🔧 BUILD</button></a>
        &nbsp;
        <a href="PCBuild.html"><button>🏠 HOME</button></a>
    </div>
    <br>
    <form action="addcase.php" method="get" style="text-align:center">
        Case Name: <input type="text" name="case" style="font-size:18px; padding:5px;">
        <input type="submit" value="ADD CASE TO YOUR BUILD" style="padding:5px 20px; font-weight:bold;">
    </form>
    <br>
    <?php
        $conn = mysqli_connect("localhost","root","","package");
        $sql = "SELECT NAME, VOLUME, MAX_MOTHERBOARD_SIZE, MAX_COOLER_HEIGHT, WEIGHT, MAX_VC_LENGTH, WATER_COOLING_SUPPORT, NO_OF_EXPANSION_SLOTS FROM PC_CABINET;";
        $result = $conn->query($sql);
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<h2>".$row["NAME"]."</h2>";
                echo '<table><tr>
                <td><b>VOLUME:</b><br>'.$row["VOLUME"].' L</td>
                <td><b>MAX MB SIZE:</b><br>'.$row["MAX_MOTHERBOARD_SIZE"].'</td>
                <td><b>MAX COOLER HEIGHT:</b><br>'.$row["MAX_COOLER_HEIGHT"].' mm</td>
                <td><b>WEIGHT:</b><br>'.$row["WEIGHT"].' kg</td>
                </tr><tr>
                <td><b>MAX GPU LENGTH:</b><br>'.$row["MAX_VC_LENGTH"].' mm</td>
                <td><b>WATER COOLING:</b><br>'.($row["WATER_COOLING_SUPPORT"] ? "Yes" : "No").'</td>
                <td><b>EXPANSION SLOTS:</b><br>'.$row["NO_OF_EXPANSION_SLOTS"].'</td>
                <td><b>PRICE:</b> Check store</td>
                </tr></table>';
            }
        }
        mysqli_close($conn);
    ?>
</body>
</html>