<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your ByteMyBit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="PCBuild.html" class="nav-logo">ByteMy<span>Bit</span></a>
    <div class="nav-links">
        <a href="PCBuild.html">Home</a>
        <a href="build.php" class="active">My Build</a>
        <a href="CPU.php">CPUs</a>
        <a href="GPU.php">GPUs</a>
    </div>
</nav>

<div class="build-container">
    <div class="build-title">Your PC Build</div>

    <form action="mainbuild.php" method="get">

        <div class="build-row">
            <div class="build-label">CPU</div>
            <input class="build-input" type="text" name="cpu" placeholder="e.g. AMD Ryzen 5 3600">
            <input class="build-submit" type="submit" value="ADD">
        </div>

        <div class="build-row">
            <div class="build-label">Motherboard</div>
            <input class="build-input" type="text" name="mb" placeholder="e.g. Asus Prime A320M-K">
            <input class="build-submit" type="submit" value="ADD">
        </div>

        <div class="build-row">
            <div class="build-label">GPU</div>
            <input class="build-input" type="text" name="gpu" placeholder="e.g. NVIDIA GeForce 1060">
            <input class="build-submit" type="submit" value="ADD">
        </div>

        <div class="build-row">
            <div class="build-label">RAM</div>
            <input class="build-input" type="text" name="ram" placeholder="e.g. Corsair Vengeance LPX">
            <input class="build-submit" type="submit" value="ADD">
        </div>

        <div class="build-row">
            <div class="build-label">SSD</div>
            <input class="build-input" type="text" name="ssd" placeholder="e.g. Samsung 860 Evo">
            <input class="build-submit" type="submit" value="ADD">
        </div>

        <div class="build-row">
            <div class="build-label">PSU</div>
            <input class="build-input" type="text" name="psu" placeholder="e.g. Corsair CX">
            <input class="build-submit" type="submit" value="ADD">
        </div>

        <div class="build-row">
            <div class="build-label">Case</div>
            <input class="build-input" type="text" name="case" placeholder="e.g. Aerocool Aero-1000">
            <input class="build-submit" type="submit" value="ADD">
        </div>

        <div style="margin-top:20px; text-align:right;">
            <input class="btn btn-primary" type="submit" value="⚡ SUBMIT FULL BUILD" style="font-size:1rem; padding:14px 32px;">
        </div>

    </form>

    <div class="browse-btns">
        <span style="font-family:'Rajdhani',sans-serif; font-weight:700; color:#999; font-size:0.85rem; letter-spacing:1px; text-transform:uppercase; align-self:center;">Browse:</span>
        <a href="CPU.php" class="browse-btn">CPUs</a>
        <a href="Motherboard.php" class="browse-btn">Motherboards</a>
        <a href="GPU.php" class="browse-btn">GPUs</a>
        <a href="RAM.php" class="browse-btn">RAM</a>
        <a href="ssd.php" class="browse-btn">SSD</a>
        <a href="psu.php" class="browse-btn">PSU</a>
        <a href="cases.php" class="browse-btn">Cases</a>
    </div>
</div>

<footer>
    © 2026 <span>ByteMyBit</span> — All Rights Reserved
</footer>

</body>
</html>
