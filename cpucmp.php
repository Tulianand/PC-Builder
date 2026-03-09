<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compare CPUs — ByteMyBit</title>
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
    <h1>⚖ <span>Compare</span> CPUs</h1>
</div>

<div class="add-form">
    <form action="cpu_compare.php" method="get" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
        <label>CPU 1:</label>
        <input type="text" name="cpu1" placeholder="Type exact CPU name...">
        <label>CPU 2:</label>
        <input type="text" name="cpu2" placeholder="Type exact CPU name...">
        <input type="submit" value="⚖ Compare">
    </form>
</div>

<footer>
    © 2026 <span>ByteMyBit</span> — All Rights Reserved
</footer>

</body>
</html>