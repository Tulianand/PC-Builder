<?php
$conn = mysqli_connect("localhost", "root", "", "package");

$recommended = false;
$budget = 0;
$builds = [];
$warnings = [];

if (isset($_GET['budget']) && $_GET['budget'] > 0) {
    $budget = (float)$_GET['budget'];
    $recommended = true;

    // Budget tiers: 40% / 65% / 95% of entered budget
    $tiers = [
        'Budget Build'    => $budget * 0.40,
        'Mid-Range Build' => $budget * 0.65,
        'High-End Build'  => $budget * 0.95,
    ];

    // Component allocation percentages of tier total
    // CPU:22%, GPU:30%, RAM:10%, SSD:8%, Motherboard:15%, PSU:8%, Case:7%
    $alloc = [
        'cpu'         => 0.22,
        'gpu'         => 0.30,
        'ram'         => 0.10,
        'ssd'         => 0.08,
        'motherboard' => 0.15,
        'psu'         => 0.08,
        'pc_cabinet'  => 0.07,
    ];

    foreach ($tiers as $tier_name => $tier_budget) {
        $build = ['name' => $tier_name, 'budget' => $tier_budget, 'components' => [], 'total' => 0, 'warnings' => []];

        // Pick CPU within budget
        $cpu_budget = $tier_budget * $alloc['cpu'];
        $r = mysqli_query($conn, "SELECT name, PRICE, INSTRUCTION_SET FROM cpu WHERE PRICE <= $cpu_budget ORDER BY PRICE DESC LIMIT 1");
        $cpu = mysqli_fetch_assoc($r);
        if (!$cpu) {
            $r2 = mysqli_query($conn, "SELECT name, PRICE, INSTRUCTION_SET FROM cpu ORDER BY PRICE ASC LIMIT 1");
            $cpu = mysqli_fetch_assoc($r2);
        }
        $build['components']['CPU'] = $cpu;

        // Pick GPU within budget
        $gpu_budget = $tier_budget * $alloc['gpu'];
        $r = mysqli_query($conn, "SELECT NAME, PRICE FROM gpu WHERE PRICE <= $gpu_budget ORDER BY PRICE DESC LIMIT 1");
        $gpu = mysqli_fetch_assoc($r);
        if (!$gpu) {
            $r2 = mysqli_query($conn, "SELECT NAME, PRICE FROM gpu ORDER BY PRICE ASC LIMIT 1");
            $gpu = mysqli_fetch_assoc($r2);
        }
        $build['components']['GPU'] = $gpu;

        // Pick RAM within budget
        $ram_budget = $tier_budget * $alloc['ram'];
        $r = mysqli_query($conn, "SELECT NAME, PRICE FROM ram WHERE PRICE <= $ram_budget ORDER BY PRICE DESC LIMIT 1");
        $ram = mysqli_fetch_assoc($r);
        if (!$ram) {
            $r2 = mysqli_query($conn, "SELECT NAME, PRICE FROM ram ORDER BY PRICE ASC LIMIT 1");
            $ram = mysqli_fetch_assoc($r2);
        }
        $build['components']['RAM'] = $ram;

        // Pick SSD within budget
        $ssd_budget = $tier_budget * $alloc['ssd'];
        $r = mysqli_query($conn, "SELECT NAME, PRICE FROM ssd WHERE PRICE <= $ssd_budget ORDER BY PRICE DESC LIMIT 1");
        $ssd = mysqli_fetch_assoc($r);
        if (!$ssd) {
            $r2 = mysqli_query($conn, "SELECT NAME, PRICE FROM ssd ORDER BY PRICE ASC LIMIT 1");
            $ssd = mysqli_fetch_assoc($r2);
        }
        $build['components']['SSD'] = $ssd;

        // Pick Motherboard compatible with CPU socket within budget
        $mb_budget = $tier_budget * $alloc['motherboard'];
        $cpu_socket = '';
        if ($cpu) {
            // Determine socket from CPU name
            $cpu_name = strtolower($cpu['name']);
            if (strpos($cpu_name, 'ryzen') !== false || strpos($cpu_name, 'amd') !== false) {
                $cpu_socket = 'AM4';
            } else {
                $cpu_socket = 'LGA1200';
            }
            $r = mysqli_query($conn, "SELECT NAME, PRICE, SOCKETS FROM motherboard WHERE SOCKETS='$cpu_socket' AND PRICE <= $mb_budget ORDER BY PRICE DESC LIMIT 1");
            $mb = mysqli_fetch_assoc($r);
            if (!$mb) {
                $r2 = mysqli_query($conn, "SELECT NAME, PRICE, SOCKETS FROM motherboard WHERE SOCKETS='$cpu_socket' ORDER BY PRICE ASC LIMIT 1");
                $mb = mysqli_fetch_assoc($r2);
            }
            if (!$mb) {
                $r3 = mysqli_query($conn, "SELECT NAME, PRICE, SOCKETS FROM motherboard ORDER BY PRICE ASC LIMIT 1");
                $mb = mysqli_fetch_assoc($r3);
                if ($mb && $mb['SOCKETS'] !== $cpu_socket) {
                    $build['warnings'][] = "⚠️ Motherboard socket ({$mb['SOCKETS']}) does not match CPU socket ($cpu_socket). Consider upgrading your budget.";
                }
            }
        } else {
            $r = mysqli_query($conn, "SELECT NAME, PRICE, SOCKETS FROM motherboard WHERE PRICE <= $mb_budget ORDER BY PRICE DESC LIMIT 1");
            $mb = mysqli_fetch_assoc($r);
        }
        $build['components']['Motherboard'] = $mb;

        // Pick PSU within budget
        $psu_budget = $tier_budget * $alloc['psu'];
        $r = mysqli_query($conn, "SELECT NAME, PRICE FROM psu WHERE PRICE <= $psu_budget ORDER BY PRICE DESC LIMIT 1");
        $psu = mysqli_fetch_assoc($r);
        if (!$psu) {
            $r2 = mysqli_query($conn, "SELECT NAME, PRICE FROM psu ORDER BY PRICE ASC LIMIT 1");
            $psu = mysqli_fetch_assoc($r2);
        }
        $build['components']['PSU'] = $psu;

        // Pick Case within budget
        $case_budget = $tier_budget * $alloc['pc_cabinet'];
        $r = mysqli_query($conn, "SELECT NAME FROM pc_cabinet LIMIT 1");
        $case_item = mysqli_fetch_assoc($r);
        // pc_cabinet has no price in DB, so just pick first available
        $build['components']['PC Case'] = $case_item ? ['NAME' => $case_item['NAME'], 'PRICE' => 0] : null;

        // Calculate total
        foreach ($build['components'] as $comp) {
            if ($comp) $build['total'] += $comp['PRICE'] ?? 0;
        }

        $builds[] = $build;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PC Recommender — ByteMyBit</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Exo+2:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .recommend-hero {
            background: linear-gradient(135deg, #0d1117 0%, #1a1f2e 50%, #0d1117 100%);
            padding: 60px 40px;
            text-align: center;
            border-bottom: 3px solid #e63946;
            position: relative;
            overflow: hidden;
        }
        .recommend-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 50% 50%, rgba(230,57,70,0.08) 0%, transparent 60%);
            pointer-events: none;
        }
        .recommend-hero h1 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            color: #fff;
            margin: 0 0 10px 0;
            letter-spacing: 2px;
        }
        .recommend-hero h1 span { color: #e63946; }
        .recommend-hero p {
            color: #aab;
            font-family: 'Exo 2', sans-serif;
            font-size: 1.05rem;
            margin: 0 0 35px 0;
        }
        .budget-form {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .budget-form label {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.1rem;
            color: #ccc;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .budget-input-wrap {
            position: relative;
        }
        .budget-input-wrap .rupee {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #e63946;
            font-size: 1.1rem;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
        }
        .budget-form input[type="number"] {
            background: rgba(255,255,255,0.07);
            border: 2px solid rgba(230,57,70,0.4);
            border-radius: 8px;
            color: #fff;
            font-family: 'Exo 2', sans-serif;
            font-size: 1.1rem;
            padding: 12px 20px 12px 36px;
            width: 220px;
            outline: none;
            transition: border-color 0.2s;
        }
        .budget-form input[type="number"]:focus {
            border-color: #e63946;
            background: rgba(230,57,70,0.08);
        }
        .btn-recommend {
            background: #e63946;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 13px 32px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-recommend:hover { background: #c1121f; transform: translateY(-1px); }

        .builds-container {
            max-width: 1300px;
            margin: 50px auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 28px;
        }
        .build-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            border: 1px solid #e8e8e8;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .build-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(230,57,70,0.12);
        }
        .build-card-header {
            padding: 20px 24px 16px;
            border-bottom: 3px solid #e63946;
        }
        .build-card-header.budget { background: linear-gradient(135deg, #1a1a2e, #16213e); }
        .build-card-header.mid    { background: linear-gradient(135deg, #0d1117, #1a2744); }
        .build-card-header.high   { background: linear-gradient(135deg, #1a0a0a, #2d1515); }
        .tier-badge {
            display: inline-block;
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 4px;
            margin-bottom: 8px;
        }
        .tier-badge.budget { background: rgba(255,255,255,0.12); color: #7db8ff; }
        .tier-badge.mid    { background: rgba(255,255,255,0.12); color: #ffd166; }
        .tier-badge.high   { background: rgba(230,57,70,0.3); color: #ff6b6b; }
        .build-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: #fff;
            margin: 0 0 4px 0;
        }
        .build-tier-budget {
            font-family: 'Exo 2', sans-serif;
            font-size: 0.88rem;
            color: rgba(255,255,255,0.5);
        }
        .build-components {
            padding: 16px 24px;
        }
        .component-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            gap: 10px;
        }
        .component-row:last-child { border-bottom: none; }
        .comp-label {
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #999;
            min-width: 90px;
        }
        .comp-name {
            font-family: 'Exo 2', sans-serif;
            font-size: 0.92rem;
            color: #1a1a2e;
            font-weight: 500;
            flex: 1;
        }
        .comp-price {
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            color: #e63946;
            white-space: nowrap;
        }
        .comp-free {
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.85rem;
            color: #aaa;
            font-style: italic;
        }
        .build-footer {
            background: #f8f9fa;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 2px solid #eee;
        }
        .total-label {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            color: #555;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .total-price {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.7rem;
            font-weight: 700;
            color: #0d1117;
        }
        .warning-box {
            margin: 0 24px 14px;
            background: #fff8e1;
            border-left: 4px solid #ffc107;
            border-radius: 6px;
            padding: 10px 14px;
        }
        .warning-box p {
            margin: 0;
            font-family: 'Exo 2', sans-serif;
            font-size: 0.88rem;
            color: #7a5500;
        }
        .no-result {
            text-align: center;
            padding: 60px 20px;
            font-family: 'Exo 2', sans-serif;
            color: #888;
            font-size: 1rem;
        }
        .back-bar {
            max-width: 1300px;
            margin: 30px auto 0;
            padding: 0 24px;
            display: flex;
            gap: 12px;
        }
        .back-bar a {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 1px;
            text-decoration: none;
            padding: 9px 22px;
            border-radius: 7px;
            transition: all 0.2s;
        }
        .btn-outline {
            border: 2px solid #e63946;
            color: #e63946;
            background: transparent;
        }
        .btn-outline:hover { background: #e63946; color: #fff; }
        .btn-dark {
            background: #0d1117;
            color: #fff;
            border: 2px solid #0d1117;
        }
        .btn-dark:hover { background: #1a1f2e; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-logo">ByteMyBit</div>
    <div class="nav-links">
        <a href="PCBuild.html">HOME</a>
        <a href="build.php">MY BUILD</a>
        <a href="CPU.php">CPUS</a>
        <a href="GPU.php">GPUS</a>
        <a href="recommend.php" class="active">RECOMMENDER</a>
    </div>
</nav>

<!-- HERO / FORM -->
<div class="recommend-hero">
    <h1>⚡ SMART PC <span>RECOMMENDER</span></h1>
    <p>Enter your total budget and we'll generate 3 optimised PC builds for you — automatically.</p>
    <form class="budget-form" method="GET" action="recommend.php">
        <label>YOUR BUDGET:</label>
        <div class="budget-input-wrap">
            <span class="rupee">₹</span>
            <input type="number" name="budget" min="10000" max="500000" step="1000"
                   placeholder="e.g. 60000"
                   value="<?= htmlspecialchars($_GET['budget'] ?? '') ?>">
        </div>
        <button type="submit" class="btn-recommend">🔍 GENERATE BUILDS</button>
    </form>
</div>

<?php if ($recommended): ?>

<div class="back-bar">
    <a href="PCBuild.html" class="back-bar a btn-outline">← Back to Home</a>
    <a href="build.php" class="back-bar a btn-dark">🛒 Manual Build</a>
</div>

<div class="builds-container">
<?php
$tier_classes = ['budget', 'mid', 'high'];
$tier_labels  = ['BUDGET', 'MID-RANGE', 'HIGH-END'];
$i = 0;
foreach ($builds as $build):
    $tc = $tier_classes[$i];
    $tl = $tier_labels[$i];
    $i++;
?>
    <div class="build-card">
        <div class="build-card-header <?= $tc ?>">
            <div class="tier-badge <?= $tc ?>"><?= $tl ?></div>
            <div class="build-title"><?= $build['name'] ?></div>
            <div class="build-tier-budget">Target: ₹<?= number_format($build['budget']) ?></div>
        </div>

        <?php if (!empty($build['warnings'])): ?>
        <div class="warning-box">
            <?php foreach ($build['warnings'] as $w): ?>
                <p><?= $w ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="build-components">
            <?php
            $labels = ['CPU','GPU','RAM','SSD','Motherboard','PSU','PC Case'];
            foreach ($build['components'] as $label => $comp):
                if (!$comp) continue;
                $name = $comp['NAME'] ?? $comp['name'] ?? 'N/A';
                $price = $comp['PRICE'] ?? 0;
            ?>
            <div class="component-row">
                <span class="comp-label"><?= $label ?></span>
                <span class="comp-name"><?= htmlspecialchars($name) ?></span>
                <?php if ($price > 0): ?>
                    <span class="comp-price">₹<?= number_format($price) ?></span>
                <?php else: ?>
                    <span class="comp-free">included</span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="build-footer">
            <span class="total-label">ESTIMATED TOTAL</span>
            <span class="total-price">₹<?= number_format($build['total']) ?></span>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php elseif (isset($_GET['budget'])): ?>
<div class="no-result">No builds could be generated. Try a higher budget (minimum ₹10,000).</div>
<?php endif; ?>

<footer style="text-align:center; padding:30px; margin-top:40px; color:#aaa; font-family:'Exo 2',sans-serif; font-size:0.85rem; border-top:1px solid #eee;">
    © 2026 <strong style="color:#e63946;">ByteMyBit</strong> — All Rights Reserved
</footer>

</body>
</html>
<?php mysqli_close($conn); ?>
