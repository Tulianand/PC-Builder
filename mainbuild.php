<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Build Result — ByteMyBit</title>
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

<div style="max-width:700px; margin:48px auto; padding:0 24px;">
    <div style="font-family:'Rajdhani',sans-serif; font-size:2rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:24px; color:#0d1117;">
        Build Summary
    </div>

<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $conn = mysqli_connect($servername, $username, $password, "package");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Get all inputs
    $cpu  = isset($_GET["cpu"])  ? $_GET["cpu"]  : "";
    $mb   = isset($_GET["mb"])   ? $_GET["mb"]   : "";
    $gpu  = isset($_GET["gpu"])  ? $_GET["gpu"]  : "";
    $ram  = isset($_GET["ram"])  ? $_GET["ram"]  : "";
    $ssd  = isset($_GET["ssd"])  ? $_GET["ssd"]  : "";
    $psu  = isset($_GET["psu"])  ? $_GET["psu"]  : "";
    $case = isset($_GET["case"]) ? $_GET["case"] : "";

    // Create MYBUILD table if not exists
    $createTable = "CREATE TABLE IF NOT EXISTS MYBUILD (
        SNO int unique auto_increment,
        NAME varchar(50) primary key,
        PRICE numeric(10,2)
    )";
    $conn->query($createTable);

    $total = 0;
    $added = [];
    $errors = [];

    // Helper function to add a component
    function addComponent($conn, $name, $table, $label, &$total, &$added, &$errors) {
        if (empty($name)) return;
        $name = mysqli_real_escape_string($conn, $name);
        $priceQuery = $conn->query("SELECT PRICE FROM $table WHERE NAME='$name'");
        if ($priceQuery && $priceQuery->num_rows > 0) {
            $row = $priceQuery->fetch_assoc();
            $price = $row['PRICE'];
            $insert = "INSERT INTO MYBUILD (NAME, PRICE) VALUES ('$name', '$price') ON DUPLICATE KEY UPDATE PRICE='$price'";
            if ($conn->query($insert)) {
                $total += $price;
                $added[] = ['label' => $label, 'name' => $name, 'price' => $price];
            }
        } else {
            $errors[] = "$label '$name' not found in database.";
        }
    }

    // Add each component
    if (!empty($cpu))  addComponent($conn, $cpu,  "CPU",        "CPU",         $total, $added, $errors);
    if (!empty($mb))   addComponent($conn, $mb,   "MOTHERBOARD","Motherboard", $total, $added, $errors);
    if (!empty($gpu))  addComponent($conn, $gpu,  "GPU",        "GPU",         $total, $added, $errors);
    if (!empty($ram))  addComponent($conn, $ram,  "RAM",        "RAM",         $total, $added, $errors);
    if (!empty($ssd))  addComponent($conn, $ssd,  "SSD",        "SSD",         $total, $added, $errors);
    if (!empty($psu))  addComponent($conn, $psu,  "PSU",        "PSU",         $total, $added, $errors);

    // Show added components
    if (!empty($added)) {
        echo '<div style="background:white; border:1px solid #e0e0e8; border-radius:12px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08);">';
        foreach ($added as $item) {
            echo '<div style="display:flex; justify-content:space-between; align-items:center; padding:16px 24px; border-bottom:1px solid #f0f0f5;">';
            echo '<div>';
            echo '<div style="font-size:0.75rem; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#999;">'.$item['label'].'</div>';
            echo '<div style="font-size:1rem; font-weight:600; color:#1a1a2e; margin-top:2px;">'.htmlspecialchars($item['name']).'</div>';
            echo '</div>';
            echo '<div style="font-family:Rajdhani,sans-serif; font-size:1.2rem; font-weight:700; color:#e63946;">₹ '.number_format($item['price'],2).'</div>';
            echo '</div>';
        }
        // Total
        echo '<div style="display:flex; justify-content:space-between; align-items:center; padding:20px 24px; background:#0d1117;">';
        echo '<div style="font-family:Rajdhani,sans-serif; font-size:1.1rem; font-weight:700; color:white; letter-spacing:2px; text-transform:uppercase;">TOTAL ESTIMATE</div>';
        echo '<div style="font-family:Rajdhani,sans-serif; font-size:1.6rem; font-weight:700; color:#e63946;">₹ '.number_format($total,2).'</div>';
        echo '</div>';
        echo '</div>';
    }

    // Show errors
    if (!empty($errors)) {
        echo '<div style="margin-top:20px; padding:16px 20px; background:#fff5f5; border:1px solid #fcc; border-radius:8px;">';
        foreach ($errors as $err) {
            echo '<div style="color:#c0392b; font-size:0.9rem; margin-bottom:4px;">⚠ '.$err.'</div>';
        }
        echo '</div>';
    }

    mysqli_close($conn);
?>

    <div style="margin-top:28px; display:flex; gap:12px; flex-wrap:wrap;">
        <a href="build.php" class="btn btn-primary">← Back to Build</a>
        <a href="PCBuild.html" class="btn btn-dark">🏠 Home</a>
    </div>
</div>

<footer>© 2026 <span>ByteMyBit</span> — All Rights Reserved</footer>
</body>
</html>
