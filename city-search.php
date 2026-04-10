<?php
require_once 'config.php';
use App\Services\AstrologyService;

$query = $_GET['term'] ?? '';
$results = [];

if (strlen($query) >= 2) {
    $astroService = new AstrologyService();
    // The endpoint is location/search
    $res = $astroService->fetch('location/search', ['q' => $query]);

    // DEBUG: Log response to a local file to see what's happening
    file_put_contents('api_debug.log', date('Y-m-d H:i:s') . " - Query: $query - Response: " . json_encode($res) . PHP_EOL, FILE_APPEND);

    if (isset($res['status']) && $res['status'] === 'success' && !empty($res['data']['data'])) {
        foreach ($res['data']['data'] as $city) {
            $state = !empty($city['state']) ? $city['state'] : '';
            $label = $city['name'] . ($state ? ", $state" : "") . " (" . ($city['country'] ?? 'IN') . ")";

            $results[] = [
                'id' => $city['latitude'] . ',' . $city['longitude'],
                'label' => $label,
                'value' => $city['name'] . ($state ? ", $state" : "")
            ];
        }
    }
}

header('Content-Type: application/json');
echo json_encode($results);
?>