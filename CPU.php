<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CPUs — ByteMyBit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="PCBuild.html" class="nav-logo">ByteMy<span>Bit</span></a>
    <div class="nav-links">
        <a href="PCBuild.html">Home</a>
        <a href="build.php">My Build</a>
        <a href="CPU.php" class="active">CPUs</a>
        <a href="GPU.php">GPUs</a>
    </div>
</nav>

<div class="page-header">
    <h1>🖥 <span>CPU</span> Listings</h1>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="cpucmp.php" class="btn btn-outline">⚖ Compare CPUs</a>
        <a href="build.php" class="btn btn-primary">⚡ My Build</a>
    </div>
</div>

<div class="add-form">
    <label>Add to build:</label>
    <form action="addcpu.php" method="get" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
        <input type="text" name="cpu" placeholder="Type exact CPU name...">
        <input type="submit" value="➕ Add CPU to Build">
    </form>
</div>

<div style="padding: 32px 0;">
<?php
    $conn = mysqli_connect("localhost","root","","package");
    $sql = "SELECT name,date,no_of_cores,no_of_threads,fabrication,INSTRUCTION_SET,CACHE,MAX_TDP,BASE_FREQUENCY,MAX_FREQUENCY,PRICE FROM CPU ORDER BY PRICE ASC;";
    $result = $conn->query($sql);
    if($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<div class="component-card fade-up">';
            echo '<h2>' . htmlspecialchars($row["name"]) . '</h2>';
            echo '<table class="specs-table">';
            echo '<tr>';
            echo '<td>Release Date</td><td>' . $row["date"] . '</td>';
            echo '<td>Cores</td><td>' . $row["no_of_cores"] . '</td>';
            echo '<td>Threads</td><td>' . $row["no_of_threads"] . '</td>';
            echo '<td>Fabrication</td><td>' . $row["fabrication"] . ' nm</td>';
            echo '</tr><tr>';
            echo '<td>Instruction Set</td><td>' . $row["INSTRUCTION_SET"] . '-bit</td>';
            echo '<td>Cache</td><td>' . $row["CACHE"] . ' MB</td>';
            echo '<td>Max TDP</td><td>' . $row["MAX_TDP"] . ' W</td>';
            echo '<td>Base Freq</td><td>' . $row["BASE_FREQUENCY"] . ' GHz</td>';
            echo '</tr><tr>';
            echo '<td>Max Freq</td><td>' . $row["MAX_FREQUENCY"] . ' GHz</td>';
            echo '<td class="price-cell">Price</td><td class="price-cell">₹ ' . number_format($row["PRICE"], 2) . '</td>';
            echo '<td colspan="2"></td>';
            echo '</tr>';
            echo '</table>';
            echo '</div>';
        }
    } else {
        echo '<p style="padding:32px; color:#999;">No CPUs found.</p>';
    }
    mysqli_close($conn);
?>
</div>

<footer>
    © 2026 <span>ByteMyBit</span> — All Rights Reserved
</footer>

</body>
</html>
