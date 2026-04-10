<?php
require_once 'config.php';
use App\Services\AstrologyService;

$astroService = new AstrologyService();
$responses = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? 'John Doe';
    $dob = $_POST['dob'] ?? date('Y-m-d');
    $datetime = $dob . 'T10:00:00+05:30';

    $parts = explode(' ', trim($name));
    $first = $parts[0] ?? '';
    $last = count($parts) > 1 ? end($parts) : '';
    $middle = (count($parts) > 2) ? $parts[1] : '';

    // Test specific endpoints with different parameter combinations
    $tests = [
        'Soul Urge (With All Params)' => [
            'endpoint' => 'numerology/soul-urge-number',
            'params' => [
                'first_name' => $first,
                'middle_name' => $middle,
                'last_name' => $last,
                'additional_vowel' => 'false'
            ]
        ],
        'Personality (With All Params)' => [
            'endpoint' => 'numerology/personality-number',
            'params' => [
                'first_name' => $first,
                'middle_name' => $middle,
                'last_name' => $last,
                'additional_consonant' => 'false'
            ]
        ],
        'Maturity (With All Params)' => [
            'endpoint' => 'numerology/maturity-number',
            'params' => [
                'datetime' => $datetime,
                'first_name' => $first,
                'middle_name' => $middle,
                'last_name' => $last
            ]
        ]
    ];

    foreach ($tests as $title => $t) {
        $responses[$title] = $astroService->fetch($t['endpoint'], $t['params']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Numerology Debugger Fix</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #1a1a1a; color: #fff; padding: 40px; }
        .response { background: #000; padding: 20px; border-radius: 10px; margin-top: 20px; border-left: 5px solid #f37335; }
        pre { color: #00ff00; font-family: 'Courier New', monospace; font-size: 13px; overflow-x: auto; white-space: pre-wrap; }
        .status { padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .success { background: #1b4332; color: #74c69d; }
        .error { background: #5a181b; color: #ff8b94; }
    </style>
</head>
<body>
    <div style="max-width: 900px; margin: 0 auto;">
        <h1>Numerology Parameter Debugger</h1>
        <form method="POST">
            <input type="text" name="name" value="<?php echo $_POST['name'] ?? 'Rajeev Kaushik'; ?>" style="padding:10px; width:300px;">
            <input type="date" name="dob" value="<?php echo $_POST['dob'] ?? '1985-05-15'; ?>" style="padding:10px;">
            <button type="submit" style="padding:10px 20px;">RUN TEST</button>
        </form>

        <?php if (!empty($responses)): ?>
            <?php foreach($responses as $title => $res): ?>
                <div class="response">
                    <h3><?php echo $title; ?></h3>
                    <span class="status <?php echo $res['status'] === 'success' ? 'success' : 'error'; ?>"><?php echo strtoupper($res['status']); ?></span>
                    <pre><?php print_r($res); ?></pre>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>