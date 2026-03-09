<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAMs — ByteMyBit</title>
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
    <h1>💾 <span>RAM</span> Listings</h1>
    <a href="build.php" class="btn btn-primary">⚡ My Build</a>
</div>
<div class="add-form">
    <label>Add to build:</label>
    <form action="addram.php" method="get" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <input type="text" name="ram" placeholder="Type exact RAM name...">
        <input type="submit" value="➕ Add RAM to Build">
    </form>
</div>
<div style="padding:32px 0;">
<?php
    $conn = mysqli_connect("localhost","root","","package");
    $sql = "SELECT NAME,PRICE,MEMORY,AGE,FREQUENCY,LATENCY,PROTOCOL FROM ram ORDER BY PRICE ASC;";
    $result = $conn->query($sql);
    if($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<div class="component-card fade-up">';
            echo '<h2>'.htmlspecialchars($row["NAME"]).'</h2>';
            echo '<table class="specs-table"><tr>';
            echo '<td>Memory</td><td>'.$row["MEMORY"].' GB</td>';
            echo '<td>Frequency</td><td>'.$row["FREQUENCY"].' MHz</td>';
            echo '<td>Latency</td><td>'.$row["LATENCY"].' ns</td>';
            echo '<td>Protocol</td><td>'.$row["PROTOCOL"].'</td>';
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
