<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CPU Comparison — ByteMyBit</title>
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
    <h1>⚖ <span>CPU</span> Comparison</h1>
    <a href="cpucmp.php" class="btn btn-outline">← Compare Again</a>
</div>

<div style="display: flex; gap: 32px; padding: 32px; flex-wrap: wrap; justify-content: center;">

<?php
    $conn = mysqli_connect("localhost", "root", "", "package");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $name1 = $_GET["cpu1"];
    $name2 = $_GET["cpu2"];

    $cpus = [$name1, $name2];

    foreach ($cpus as $cpuname) {
        $sql = "SELECT name,date,no_of_cores,no_of_threads,fabrication,INSTRUCTION_SET,CACHE,MAX_TDP,BASE_FREQUENCY,MAX_FREQUENCY,PRICE FROM CPU WHERE name='$cpuname';";
        $result = $conn->query($sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            echo '<div class="component-card" style="flex:1; min-width:280px; max-width:480px;">';
            echo '<h2>' . htmlspecialchars($row["name"]) . '</h2>';
            echo '<table class="specs-table">';
            echo '<tr><td>Release Date</td><td>' . $row["date"] . '</td></tr>';
            echo '<tr><td>Cores</td><td>' . $row["no_of_cores"] . '</td></tr>';
            echo '<tr><td>Threads</td><td>' . $row["no_of_threads"] . '</td></tr>';
            echo '<tr><td>Fabrication</td><td>' . $row["fabrication"] . ' nm</td></tr>';
            echo '<tr><td>Instruction Set</td><td>' . $row["INSTRUCTION_SET"] . '-bit</td></tr>';
            echo '<tr><td>Cache</td><td>' . $row["CACHE"] . ' MB</td></tr>';
            echo '<tr><td>Max TDP</td><td>' . $row["MAX_TDP"] . ' W</td></tr>';
            echo '<tr><td>Base Frequency</td><td>' . $row["BASE_FREQUENCY"] . ' GHz</td></tr>';
            echo '<tr><td>Max Frequency</td><td>' . $row["MAX_FREQUENCY"] . ' GHz</td></tr>';
            echo '<tr><td class="price-cell">Price</td><td class="price-cell">₹ ' . number_format($row["PRICE"], 2) . '</td></tr>';
            echo '</table>';
            echo '</div>';
        } else {
            echo '<div class="component-card" style="flex:1; min-width:280px;">';
            echo '<p style="color:#999;">❌ CPU not found: <strong>' . htmlspecialchars($cpuname) . '</strong></p>';
            echo '</div>';
        }
    }

    mysqli_close($conn);
?>

</div>

<footer>
    © 2026 <span>ByteMyBit</span> — All Rights Reserved
</footer>

</body>
</html>