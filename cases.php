<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Cases — ByteMyBit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <a href="PCBuild.html" class="nav-logo">ByteMy<span>Bit</span></a>
    <div class="nav-links">
        <a href="PCBuild.html">Home</a>
        <a href="build.php">My Build</a>
        <a href="CPU.php">CPUs</a>
        <a href="GPU.php">GPUs</a>
    </div>
</nav>
<div class="page-header">
    <h1>🖥 <span>PC Cases</span> Listings</h1>
    <a href="build.php" class="btn btn-primary">⚡ My Build</a>
</div>
<div class="add-form">
    <label>Add to build:</label>
    <form action="addcase.php" method="get" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <input type="text" name="case" placeholder="Type exact Case name...">
        <input type="submit" value="➕ Add Case to Build">
    </form>
</div>
<div style="padding:32px 0;">
<?php
    $conn = mysqli_connect("localhost","root","","package");
    $sql = "SELECT NAME,VOLUME,MAX_MOTHERBOARD_SIZE,MAX_COOLER_HEIGHT,WEIGHT,MAX_VC_LENGTH,WATER_COOLING_SUPPORT,NO_OF_EXPANSION_SLOTS FROM pc_cabinet ORDER BY NAME ASC;";
    $result = $conn->query($sql);
    if($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<div class="component-card fade-up">';
            echo '<h2>'.htmlspecialchars($row["NAME"]).'</h2>';
            echo '<table class="specs-table"><tr>';
            echo '<td>Volume</td><td>'.$row["VOLUME"].' L</td>';
            echo '<td>Max MB Size</td><td>'.$row["MAX_MOTHERBOARD_SIZE"].'</td>';
            echo '<td>Max Cooler Height</td><td>'.$row["MAX_COOLER_HEIGHT"].' mm</td>';
            echo '<td>Weight</td><td>'.$row["WEIGHT"].' kg</td>';
            echo '</tr><tr>';
            echo '<td>Max GPU Length</td><td>'.$row["MAX_VC_LENGTH"].' mm</td>';
            echo '<td>Water Cooling</td><td>'.($row["WATER_COOLING_SUPPORT"] ? "✅ Yes" : "❌ No").'</td>';
            echo '<td>Expansion Slots</td><td>'.$row["NO_OF_EXPANSION_SLOTS"].'</td>';
            echo '<td></td></tr></table></div>';
        }
    }
    mysqli_close($conn);
?>
</div>
<footer>© 2026 <span>ByteMyBit</span> — All Rights Reserved</footer>
</body>
</html>
