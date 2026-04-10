<?php
require_once 'config.php';
use App\Services\AstrologyService;

$astroService = new AstrologyService();
$responses = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Basic Info (if single testing)
    $dob = $_POST['dob'] ?? date('Y-m-d');
    $tob = $_POST['tob'] ?? '12:00';
    $lat = $_POST['lat'] ?? 28.6139;
    $lng = $_POST['lng'] ?? 77.2090;
    $datetime = $dob . 'T' . $tob . ':00+05:30';

    // 2. Matching Info
    $m_dob = $_POST['m_dob'] ?? '';
    $m_tob = $_POST['m_tob'] ?? '12:00';
    $m_lat = $_POST['m_lat'] ?? '28.6139';
    $m_lng = $_POST['m_lng'] ?? '77.2090';

    $f_dob = $_POST['f_dob'] ?? '';
    $f_tob = $_POST['f_tob'] ?? '12:00';
    $f_lat = $_POST['f_lat'] ?? '28.6139';
    $f_lng = $_POST['f_lng'] ?? '77.2090';

    if (!empty($m_dob) && !empty($f_dob)) {
        // Run Matching Test
        $params = [
            'boy_dob' => $m_dob . 'T' . $m_tob . ':00+05:30',
            'boy_coordinates' => "$m_lat,$m_lng",
            'girl_dob' => $f_dob . 'T' . $f_tob . ':00+05:30',
            'girl_coordinates' => "$f_lat,$f_lng",
            'ayanamsa' => 1
        ];
        $responses['ADVANCED KUNDLI MATCHING (RAW)'] = $astroService->fetch('astrology/kundli-matching/advanced', $params);
    } else {
        // Run Single Kundli Tests
        $responses['Single Kundli (Planet Positions)'] = $astroService->getPlanets($lat, $lng, $datetime);
        $responses['Single Kundli (Detailed)'] = $astroService->getDetailedKundli($lat, $lng, $datetime);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Advanced API Tester - Acharya Rajeev Kaushik</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #f8fafc; padding: 40px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; }
        .card { background: #1e293b; padding: 25px; border-radius: 15px; border: 1px solid #334155; }
        h2 { color: #38bdf8; border-bottom: 2px solid #334155; padding-bottom: 10px; margin-top: 0; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #94a3b8; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #334155; background: #0f172a; color: #fff; }
        button { background: #38bdf8; color: #0f172a; padding: 15px 40px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; font-size: 16px; transition: 0.3s; }
        button:hover { background: #7dd3fc; transform: translateY(-2px); }
        .response-box { background: #000; padding: 25px; border-radius: 15px; margin-top: 40px; border: 1px solid #334155; }
        pre { color: #4ade80; font-size: 13px; overflow-x: auto; white-space: pre-wrap; word-wrap: break-word; }
        .success { color: #4ade80; }
        .error { color: #f87171; }
    </style>
</head>
<body>

    <h1 style="text-align:center; color:#38bdf8;">Kundli & Matching API Tester</h1>
    <p style="text-align:center; color:#94a3b8; margin-bottom:40px;">Test Advanced Matching or Single Kundli Endpoints</p>

    <form method="POST">
        <div class="grid">
            <!-- Boy / Single Person -->
            <div class="card">
                <h2>Boy Details (or Single Test)</h2>
                <label>Date of Birth</label>
                <input type="date" name="m_dob" value="<?php echo $_POST['m_dob'] ?? ''; ?>">
                <label>Time of Birth</label>
                <input type="time" name="m_tob" value="<?php echo $_POST['m_tob'] ?? '12:00'; ?>">
                <label>Latitude</label>
                <input type="text" name="m_lat" value="<?php echo $_POST['m_lat'] ?? '28.6139'; ?>">
                <label>Longitude</label>
                <input type="text" name="m_lng" value="<?php echo $_POST['m_lng'] ?? '77.2090'; ?>">
            </div>

            <!-- Girl -->
            <div class="card">
                <h2>Girl Details (Only for Matching)</h2>
                <label>Date of Birth</label>
                <input type="date" name="f_dob" value="<?php echo $_POST['f_dob'] ?? ''; ?>">
                <label>Time of Birth</label>
                <input type="time" name="f_tob" value="<?php echo $_POST['f_tob'] ?? '12:00'; ?>">
                <label>Latitude</label>
                <input type="text" name="f_lat" value="<?php echo $_POST['f_lat'] ?? '28.6139'; ?>">
                <label>Longitude</label>
                <input type="text" name="f_lng" value="<?php echo $_POST['f_lng'] ?? '77.2090'; ?>">
            </div>
        </div>

        <button type="submit">GENERATE RAW API RESPONSE</button>
    </form>

    <?php if (!empty($responses)): ?>
        <?php foreach($responses as $title => $res): ?>
            <div class="response-box">
                <h2 style="color:#4ade80;"><?php echo $title; ?></h2>
                <p>Status: <b class="<?php echo $res['status']; ?>"><?php echo strtoupper($res['status']); ?></b></p>
                <hr style="border:0; border-top:1px solid #334155; margin:20px 0;">
                <pre><?php print_r($res); ?></pre>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</body>
</html>
