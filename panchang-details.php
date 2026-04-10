<?php
require_once 'config.php';
use App\Services\AstrologyService;

$astroService = new AstrologyService();
$lat = $_GET['lat'] ?? 28.6139;
$lng = $_GET['lng'] ?? 77.2090;
$today = date('Y-m-d\TH:i:sP');

$panchang = $astroService->getAdvancedPanchang($lat, $lng, $today);
$choghadiya = $astroService->getChoghadiya($lat, $lng, $today);
$hora = $astroService->getHora($lat, $lng, $today);

// Save as lead for admin to track
try {
    $db = \App\Database::getInstance();
    $fullResponse = json_encode([
        'panchang' => $panchang['data']['data'] ?? [],
        'choghadiya' => $choghadiya['data']['data'] ?? [],
        'hora' => $hora['data']['data'] ?? []
    ]);
    $stmt = $db->prepare("INSERT INTO leads (full_name, dob, tob, calculation_type, raw_response) VALUES (?, ?, ?, 'panchang_advanced', ?)");
    $stmt->execute(["Panchang Guest", date('Y-m-d'), date('H:i:s'), 'panchang_advanced', $fullResponse]);
} catch(Exception $e) {}

$page_title = "Complete Daily Panchang & Muhurat";
$current_page = "free_services";
include 'header.php';
?>

<section class="as_breadcrum_wrapper">
    <div class="container text-center">
        <h1>Advanced Daily Panchang</h1>
        <p>Muhurat, Choghadiya, Hora and Auspicious timings for today.</p>
    </div>
</section>

<section class="as_panchang_details as_padderTop80 as_padderBottom80 bg-light">
    <div class="container">
        <!-- 1. Muhurat Highlights -->
        <div class="row mb-5">
            <?php if ($panchang['status'] === 'success'): 
                $p = $panchang['data']['data']['advanced_panchang'];
            ?>
                <div class="col-lg-6">
                    <div class="card h-100 p-4 border-0 shadow-sm bg-success text-white">
                        <h4 class="mb-3 text-white"><i class="fas fa-sun me-2"></i> Auspicious Muhurats</h4>
                        <table class="table table-borderless text-white mb-0">
                            <tr><td><strong>Abhijit Muhurat:</strong></td><td><?php echo $p['abhijit_muhurat']['start'] . ' - ' . $p['abhijit_muhurat']['end']; ?></td></tr>
                            <tr><td><strong>Amrit Kaal:</strong></td><td><?php echo $p['amrit_kaal'][0]['start'] . ' - ' . $p['amrit_kaal'][0]['end']; ?></td></tr>
                            <tr><td><strong>Brahma Muhurat:</strong></td><td><?php echo $p['brahma_muhurat']['start'] . ' - ' . $p['brahma_muhurat']['end']; ?></td></tr>
                        </table>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100 p-4 border-0 shadow-sm bg-danger text-white">
                        <h4 class="mb-3 text-white"><i class="fas fa-moon me-2"></i> Inauspicious Timings</h4>
                        <table class="table table-borderless text-white mb-0">
                            <tr><td><strong>Rahu Kaal:</strong></td><td><?php echo $p['rahu_kaal']['start'] . ' - ' . $p['rahu_kaal']['end']; ?></td></tr>
                            <tr><td><strong>Yamaganda:</strong></td><td><?php echo $p['yamaganda']['start'] . ' - ' . $p['yamaganda']['end']; ?></td></tr>
                            <tr><td><strong>Gulik Kaal:</strong></td><td><?php echo $p['gulika_kaal']['start'] . ' - ' . $p['gulika_kaal']['end']; ?></td></tr>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- 2. Choghadiya -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card p-4 border-0 shadow-sm">
                    <h4 class="mb-4 text-primary"><i class="fas fa-clock me-2"></i> Today's Choghadiya (Day & Night)</h4>
                    <?php if ($choghadiya['status'] === 'success'): 
                        $cData = $choghadiya['data']['data']['muhurat'] ?? [];
                    ?>
                        <div class="table-responsive">
                            <table class="table table-bordered text-center">
                                <thead class="bg-dark text-white">
                                    <tr><th>Name</th><th>Type</th><th>Time Period</th><th>Vela</th></tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($cData)): foreach($cData as $c): ?>
                                        <tr class="<?php echo (strtolower($c['type']) == 'auspicious') ? 'table-success' : 'table-light'; ?>">
                                            <td><strong><?php echo $c['name']; ?></strong></td>
                                            <td><?php echo $c['type']; ?></td>
                                            <td><?php echo date('h:i A', strtotime($c['start'])) . ' - ' . date('h:i A', strtotime($c['end'])); ?></td>
                                            <td><?php echo $c['vela'] ?? '--'; ?></td>
                                        </tr>
                                    <?php endforeach; else: ?>
                                        <tr><td colspan="4">Choghadiya data currently unavailable.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 3. Hora -->
        <div class="row">
            <div class="col-12">
                <div class="card p-4 border-0 shadow-sm">
                    <h4 class="mb-4 text-info"><i class="fas fa-hourglass-half me-2"></i> Planetary Hora</h4>
                    <?php if ($hora['status'] === 'success'): 
                        $hData = $hora['data']['data']['hora_timing'] ?? [];
                    ?>
                        <div class="row">
                            <?php if(!empty($hData)): foreach($hData as $h): ?>
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <div class="p-3 border rounded text-center <?php echo (strtolower($h['type']) == 'good') ? 'bg-success text-white' : ''; ?>">
                                        <span class="d-block small <?php echo (strtolower($h['type']) == 'good') ? 'text-white' : 'text-muted'; ?>">
                                            <?php echo date('h:i A', strtotime($h['start'])) . ' - ' . date('h:i A', strtotime($h['end'])); ?>
                                        </span>
                                        <h5 class="mb-0"><?php echo $h['hora']['name'] ?? 'Planet'; ?> Hora</h5>
                                        <small class="opacity-75"><?php echo $h['type']; ?></small>
                                    </div>
                                </div>
                            <?php endforeach; else: ?>
                                <div class="col-12 text-center">Hora data currently unavailable.</div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>