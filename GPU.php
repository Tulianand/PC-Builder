<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GPUs</title>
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
    <div class="bord"><h1 style="color:rgb(34,20,155);">GPUs</h1></div>
    <br>
    <div style="text-align:center">
        <a href="build.php"><button>🔧 BUILD</button></a>
        &nbsp;
        <a href="PCBuild.html"><button>🏠 HOME</button></a>
    </div>
    <br>
    <form action="addgpu.php" method="get" style="text-align:center">
        GPU Name: <input type="text" name="gpu" style="font-size:18px; padding:5px;">
        <input type="submit" value="ADD GPU TO YOUR BUILD" style="padding:5px 20px; font-weight:bold;">
    </form>
    <br>
    <?php
        $conn = mysqli_connect("localhost","root","","package");
        $sql = "SELECT NAME, ARCHITECTURE, VARIANT, LAUNCH_DATE, TDP, PRICE, FABRICATION, M_SIZE, M_BANDWIDTH, M_TYPE FROM GPU;";
        $result = $conn->query($sql);
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<h2>".$row["NAME"]."</h2>";
                echo '<table><tr>
                <td><b>ARCHITECTURE:</b><br>'.$row["ARCHITECTURE"].'</td>
                <td><b>VARIANT:</b><br>'.$row["VARIANT"].'</td>
                <td><b>LAUNCH DATE:</b><br>'.$row["LAUNCH_DATE"].'</td>
                <td><b>TDP:</b><br>'.$row["TDP"].'W</td>
                <td><b>FABRICATION:</b><br>'.$row["FABRICATION"].'nm</td>
                </tr><tr>
                <td><b>MEMORY SIZE:</b><br>'.$row["M_SIZE"].'GB</td>
                <td><b>MEMORY BANDWIDTH:</b><br>'.$row["M_BANDWIDTH"].' GB/s</td>
                <td><b>MEMORY TYPE:</b><br>'.$row["M_TYPE"].'</td>
                <td colspan="2"><b>PRICE: ₹</b>'.$row["PRICE"].'</td>
                </tr></table>';
            }
        }
        mysqli_close($conn);
    ?>
</body>
</html>