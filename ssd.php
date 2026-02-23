<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SSDs</title>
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
    <div class="bord"><h1 style="color:rgb(34,20,155);">SSDs</h1></div>
    <br>
    <div style="text-align:center">
        <a href="build.php"><button>🔧 BUILD</button></a>
        &nbsp;
        <a href="PCBuild.html"><button>🏠 HOME</button></a>
    </div>
    <br>
    <form action="addssd.php" method="get" style="text-align:center">
        SSD Name: <input type="text" name="ssd" style="font-size:18px; padding:5px;">
        <input type="submit" value="ADD SSD TO YOUR BUILD" style="padding:5px 20px; font-weight:bold;">
    </form>
    <br>
    <?php
        $conn = mysqli_connect("localhost","root","","package");
        $sql = "SELECT NAME, STORAGE, PRICE, AGE, READ_SPEED, WRITE_SPEED FROM SSD;";
        $result = $conn->query($sql);
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<h2>".$row["NAME"]."</h2>";
                echo '<table><tr>
                <td><b>STORAGE:</b><br>'.$row["STORAGE"].' GB</td>
                <td><b>READ SPEED:</b><br>'.$row["READ_SPEED"].' MB/s</td>
                <td><b>WRITE SPEED:</b><br>'.$row["WRITE_SPEED"].' MB/s</td>
                <td><b>AGE:</b><br>'.$row["AGE"].' months</td>
                <td><b>PRICE: ₹</b>'.$row["PRICE"].'</td>
                </tr></table>';
            }
        }
        mysqli_close($conn);
    ?>
</body>
</html>