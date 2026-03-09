<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPUs — ByteMyBit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <a href="PCBuild.html" class="nav-logo">ByteMy<span>Bit</span></a>
    <div class="nav-links">
        <a href="PCBuild.html">Home</a>
        <a href="build.php">My Build</a>
        <a href="CPU.php">CPUs</a>
        <a href="GPU.php" class="active">GPUs</a>
    </div>
</nav>
<div class="page-header">
    <h1>🎮 <span>GPU</span> Listings</h1>
    <a href="build.php" class="btn btn-primary">⚡ My Build</a>
</div>
<div class="add-form">
    <label>Add to build:</label>
    <form action="addgpu.php" method="get" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <input type="text" name="gpu" placeholder="Type exact GPU name...">
        <input type="submit" value="➕ Add GPU to Build">
    </form>
</div>
<div style="padding:32px 0;">
<?php
    $conn = mysqli_connect("localhost","root","","package");
    $sql = "SELECT NAME,ARCHITECTURE,VARIANT,LAUNCH_DATE,TDP,PRICE,FABRICATION,M_SIZE,M_BANDWIDTH,M_TYPE FROM gpu ORDER BY PRICE ASC;";
    $result = $conn->query($sql);
    if($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<div class="component-card fade-up">';
            echo '<h2>'.htmlspecialchars($row["NAME"]).'</h2>';
            echo '<table class="specs-table"><tr>';
            echo '<td>Architecture</td><td>'.$row["ARCHITECTURE"].'</td>';
            echo '<td>Variant</td><td>'.$row["VARIANT"].'</td>';
            echo '<td>Launch Date</td><td>'.$row["LAUNCH_DATE"].'</td>';
            echo '<td>TDP</td><td>'.$row["TDP"].' W</td>';
            echo '</tr><tr>';
            echo '<td>Fabrication</td><td>'.$row["FABRICATION"].' nm</td>';
            echo '<td>Memory</td><td>'.$row["M_SIZE"].' GB</td>';
            echo '<td>Bandwidth</td><td>'.$row["M_BANDWIDTH"].' GB/s</td>';
            echo '<td>Mem Type</td><td>'.$row["M_TYPE"].'</td>';
            echo '</tr><tr>';
            echo '<td class="price-cell">Price</td><td class="price-cell">₹ '.number_format($row["PRICE"],2).'</td>';
            echo '<td colspan="6"></td></tr></table></div>';
        }
    }
    mysqli_close($conn);
?>
</div>
<footer>© 2026 <span>ByteMyBit</span> — All Rights Reserved</footer>
</body>
</html>
