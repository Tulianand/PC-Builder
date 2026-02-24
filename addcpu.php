<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Adding CPU — PC Builder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <a href="PCBuild.html" class="nav-logo">PC<span>BUILD</span></a>
    <div class="nav-links">
        <a href="PCBuild.html">Home</a>
        <a href="build.php">My Build</a>
        <a href="CPU.php" class="active">CPUs</a>
        <a href="GPU.php">GPUs</a>
    </div>
</nav>
<div style="max-width:600px; margin:60px auto; padding:0 24px; text-align:center;">
<?php
    $conn = mysqli_connect("localhost","root","","package");
    $cpu = mysqli_real_escape_string($conn, $_GET["cpu"]);

    // Drop and recreate MYBUILD (fresh build start)
    $conn->query("DROP TABLE IF EXISTS MYBUILD");
    $conn->query("CREATE TABLE MYBUILD (SNO int unique auto_increment, NAME varchar(50) primary key, PRICE numeric(10,2))");

    $result = $conn->query("SELECT PRICE FROM CPU WHERE NAME='$cpu'");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $conn->query("INSERT INTO MYBUILD(NAME,PRICE) VALUES ('$cpu','".$row['PRICE']."')");
        echo '<div style="background:white; border:1px solid #e0e0e8; border-radius:12px; padding:40px; box-shadow:0 4px 24px rgba(0,0,0,0.08);">';
        echo '<div style="font-size:3rem;">✅</div>';
        echo '<h2 style="font-family:Rajdhani,sans-serif; font-size:1.8rem; color:#0d1117; margin:16px 0 8px;">CPU Added!</h2>';
        echo '<p style="color:#666; margin-bottom:8px;">'.htmlspecialchars($cpu).'</p>';
        echo '<p style="font-family:Rajdhani,sans-serif; font-size:1.4rem; color:#e63946; font-weight:700;">₹ '.number_format($row['PRICE'],2).'</p>';
        echo '<div style="margin-top:28px; display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">';
        echo '<a href="Motherboard.php" class="btn btn-primary">Next: Add Motherboard →</a>';
        echo '<a href="build.php" class="btn btn-dark">My Build</a>';
        echo '</div></div>';
    } else {
        echo '<div style="background:#fff5f5; border:1px solid #fcc; border-radius:12px; padding:40px;">';
        echo '<div style="font-size:3rem;">❌</div>';
        echo '<h2 style="color:#c0392b; margin:16px 0 8px;">CPU Not Found</h2>';
        echo '<p style="color:#666;">'.htmlspecialchars($cpu).' was not found in the database.</p>';
        echo '<a href="CPU.php" class="btn btn-primary" style="margin-top:20px; display:inline-block;">← Back to CPUs</a>';
        echo '</div>';
    }
    mysqli_close($conn);
?>
</div>
<footer>© 2026 <span>PC BUILD</span> — All Rights Reserved</footer>
</body>
</html>
