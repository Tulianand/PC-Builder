<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Adding Case — PC Builder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <a href="PCBuild.html" class="nav-logo">PC<span>BUILD</span></a>
    <div class="nav-links">
        <a href="PCBuild.html">Home</a>
        <a href="build.php">My Build</a>
        <a href="cases.php" class="active">Cases</a>
    </div>
</nav>
<div style="max-width:600px; margin:60px auto; padding:0 24px; text-align:center;">
<?php
    $conn = mysqli_connect("localhost","root","","package");
    $case = mysqli_real_escape_string($conn, $_GET["case"]);

    $result = $conn->query("SELECT NAME FROM pc_cabinet WHERE NAME='$case'");
    if ($result && $result->num_rows > 0) {
        $conn->query("INSERT INTO MYBUILD(NAME,PRICE) VALUES ('$case', 0) ON DUPLICATE KEY UPDATE PRICE=0");
        echo '<div style="background:white; border:1px solid #e0e0e8; border-radius:12px; padding:40px; box-shadow:0 4px 24px rgba(0,0,0,0.08);">';
        echo '<div style="font-size:3rem;">✅</div>';
        echo '<h2 style="font-family:Rajdhani,sans-serif; font-size:1.8rem; color:#0d1117; margin:16px 0 8px;">Case Added!</h2>';
        echo '<p style="color:#666; margin-bottom:24px;">'.htmlspecialchars($case).'</p>';
        echo '<div style="margin-top:8px; display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">';
        echo '<a href="build.php" class="btn btn-primary">⚡ View My Build</a>';
        echo '<a href="PCBuild.html" class="btn btn-dark">🏠 Home</a>';
        echo '</div></div>';
    } else {
        echo '<div style="background:#fff5f5; border:1px solid #fcc; border-radius:12px; padding:40px;">';
        echo '<div style="font-size:3rem;">❌</div>';
        echo '<h2 style="color:#c0392b; margin:16px 0 8px;">Case Not Found</h2>';
        echo '<p style="color:#666;">'.htmlspecialchars($case).' was not found in the database.</p>';
        echo '<a href="cases.php" class="btn btn-primary" style="margin-top:20px; display:inline-block;">← Back to Cases</a>';
        echo '</div>';
    }
    mysqli_close($conn);
?>
</div>
<footer>© 2026 <span>PC BUILD</span> — All Rights Reserved</footer>
</body>
</html>
