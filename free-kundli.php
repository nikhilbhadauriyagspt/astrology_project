<?php
require_once 'config.php';
use App\Services\AstrologyService;

$astroService = new AstrologyService();
$result = null;
$extraData = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $gender = $_POST['gender'] ?? 'male';
    $dob = $_POST['dob'] ?? '';
    $tob = $_POST['tob'] ?? '12:00';
    $place = $_POST['place'] ?? 'New Delhi';
    $lat = (isset($_POST['lat']) && $_POST['lat'] !== '') ? $_POST['lat'] : '28.6139'; 
    $lng = (isset($_POST['lng']) && $_POST['lng'] !== '') ? $_POST['lng'] : '77.2090';
    $is_advanced = isset($_POST['is_advanced']);

    $datetime = $dob . 'T' . date('H:i:s', strtotime($tob)) . '+05:30';

    $result = $astroService->fetch('astrology/chart', [
        'datetime' => $datetime, 'coordinates' => "$lat,$lng", 'ayanamsa' => 1, 'chart_type' => 'lagna', 'chart_style' => 'north-indian', 'format' => 'svg'
    ]);

    if (isset($result['status']) && $result['status'] === 'success') {
        $extraData['planets_standard'] = $astroService->getPlanets($lat, $lng, $datetime);
        $extraData['birth_panchang'] = $astroService->getDailyPanchang($lat, $lng, $datetime);
        $extraData['mangal'] = $astroService->getAdvancedMangalDosha($lat, $lng, $datetime);
        $extraData['advanced_kundli'] = $astroService->getDetailedKundli($lat, $lng, $datetime);
        $extraData['kp'] = $astroService->getKpSystem($lat, $lng, $datetime);
        $extraData['ashtakavarga'] = $astroService->getAshtakavarga($lat, $lng, $datetime);
        
        if ($is_advanced) {
            $extraData['sade_sati'] = $astroService->getSadeSati($lat, $lng, $datetime);
        }

        $lead_id = null;
        try {
            $db = \App\Database::getInstance();
            $fullResponse = json_encode([
                'is_advanced' => $is_advanced,
                'chart' => $result['data'],
                'planets' => $extraData['planets_standard']['data'] ?? [],
                'panchang' => $extraData['birth_panchang']['data'] ?? [],
                'mangal' => $extraData['mangal']['data'] ?? [],
                'advanced' => $extraData['advanced_kundli']['data'] ?? [],
                'kp' => $extraData['kp']['data'] ?? [],
                'ashtakavarga' => $extraData['ashtakavarga']['data'] ?? [],
                'sade_sati' => $extraData['sade_sati']['data'] ?? []
            ]);
            
            $calcType = $is_advanced ? 'advanced_kundli' : 'free_kundli';
            $stmt = $db->prepare("INSERT INTO leads (full_name, gender, dob, tob, birth_place, latitude, longitude, calculation_type, raw_response) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $gender, $dob, $tob, $place, $lat, $lng, $calcType, $fullResponse]);
            $lead_id = $db->lastInsertId();
        } catch(Exception $e) {}
    } else {
        $error = $result['message'] ?? 'API connection failed.';
    }
}

$page_title = "Detailed Kundli Report - Acharya Rajeev Kaushik";
include 'header.php';
?>

<style>
    .report-section { background: #fff; border-radius: 20px; padding: 40px; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #f0f0f0; }
    .section-header { border-bottom: 2px solid #f37335; padding-bottom: 15px; margin-bottom: 30px; display: flex; align-items: center; }
    .section-header i { background: #f37335; color: #fff; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 12px; margin-right: 15px; font-size: 20px; }
    .section-header h3 { margin: 0; color: #333; font-weight: 700; font-size: 24px; }
    .info-box { background: #fff8f3; border-radius: 15px; padding: 20px; border: 1px solid #ffe4d1; height: 100%; }
    .as_chart_container svg { width: 100%; height: auto; max-width: 600px; display: block; margin: 0 auto; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.1)); border-radius: 15px; background: #fff; padding: 20px; }
    .planet-table th { background: #333 !important; color: #fff !important; }
    .yoga-card { background: #fff; border-left: 5px solid #f37335; border-radius: 10px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); height: 100%; transition: 0.3s; }
    .yoga-card:hover { transform: translateY(-5px); }
    .dasha-item { border-bottom: 1px solid #eee; padding: 15px 0; }
    .dasha-item:last-child { border: none; }
    .mangal-box { border-radius: 20px; padding: 40px; border: 2px dashed; }
    .mangal-present { background: #fff5f5; border-color: #feb2b2; color: #c53030; }
    .mangal-absent { background: #f0fff4; border-color: #9ae6b4; color: #276749; }
</style>

<section class="as_breadcrum_wrapper text-center"><div class="container"><h1 class="text-white">Janam Kundli Report</h1></div></section>

<section class="as_kundli_wrapper as_padderTop80 as_padderBottom80 bg-light">
    <div class="container">
        <?php if (!$result): ?>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card p-5 border-0 shadow-lg rounded-4">
                        <h3 class="as_orange_color text-center mb-4">Native Birth Details</h3>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3"><label class="fw-bold"><i class="fas fa-user me-2"></i>Full Name</label><input type="text" name="name" class="form-control" required></div>
                                <div class="col-md-6 mb-3"><label class="fw-bold"><i class="fas fa-venus-mars me-2"></i>Gender</label><select name="gender" class="form-control"><option value="male">Male</option><option value="female">Female</option></select></div>
                                <div class="col-md-6 mb-3"><label class="fw-bold"><i class="fas fa-calendar-alt me-2"></i>Date of Birth</label><input type="date" name="dob" class="form-control" required></div>
                                <div class="col-md-6 mb-3"><label class="fw-bold"><i class="fas fa-clock me-2"></i>Time of Birth</label><input type="time" name="tob" class="form-control" required></div>
                                <div class="col-md-12 mb-4"><label class="fw-bold"><i class="fas fa-map-marker-alt me-2"></i>Birth Place</label><input type="text" name="place" id="city_search" class="form-control" placeholder="Search City..." required><input type="hidden" name="lat" id="city_lat"><input type="hidden" name="lng" id="city_lng"></div>
                                <div class="col-md-12 mb-4"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_advanced" id="advCheck" checked><label class="form-check-label fw-bold" for="advCheck">Include Detailed Remedies & Yogas</label></div></div>
                                <div class="col-md-12 text-center"><button type="submit" class="as_btn w-100 py-3 shadow">Generate Full Report</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php else: 
            $adv = $extraData['advanced_kundli']['data']['data'] ?? [];
            $panchang = $extraData['birth_panchang']['data']['data'] ?? [];
            $planets = $extraData['planets_standard']['data']['data']['planet_position'] ?? [];
            
            // Find Ascendant (Lagna) from planets array
            $lagnaRasi = 'N/A';
            foreach($planets as $p) {
                if($p['name'] === 'Ascendant') {
                    $lagnaRasi = $p['rasi']['name'] ?? 'N/A';
                    break;
                }
            }
        ?>
            <div class="row">
                <div class="col-lg-12">
                    <!-- Report Header -->
                    <div class="report-section text-center">
                        <h2 class="as_orange_color mb-2">Professional Astrological Analysis</h2>
                        <p class="text-muted">Personalized report for <strong><?php echo htmlspecialchars($name); ?></strong></p>
                        <hr>
                        <div class="row text-start mt-4 g-4">
                            <div class="col-md-3 col-6"><strong><i class="fas fa-calendar me-2"></i>DOB:</strong><br><?php echo date('d M, Y', strtotime($dob)); ?></div>
                            <div class="col-md-3 col-6"><strong><i class="fas fa-clock me-2"></i>Time:</strong><br><?php echo date('h:i A', strtotime($tob)); ?></div>
                            <div class="col-md-3 col-6"><strong><i class="fas fa-venus-mars me-2"></i>Gender:</strong><br><?php echo ucfirst($gender); ?></div>
                            <div class="col-md-3 col-6"><strong><i class="fas fa-map-marker-alt me-2"></i>Place:</strong><br><?php echo htmlspecialchars($place); ?></div>
                        </div>
                        
                        <!-- Zodiac & Rasi Highlights -->
                        <div class="row mt-4 g-3">
                            <?php 
                            $nd = $adv['nakshatra_details'] ?? [];
                            $zodiacs = [
                                ['label' => 'Moon Sign (Rasi)', 'val' => $nd['chandra_rasi']['name'] ?? 'N/A', 'icon' => 'moon', 'color' => '#4a5568'],
                                ['label' => 'Sun Sign', 'val' => $nd['soorya_rasi']['name'] ?? 'N/A', 'icon' => 'sun', 'color' => '#ed8936'],
                                ['label' => 'Nakshatra', 'val' => $nd['nakshatra']['name'] ?? 'N/A', 'icon' => 'star', 'color' => '#ecc94b'],
                                ['label' => 'Ascendant (Lagna)', 'val' => $lagnaRasi, 'icon' => 'arrow-up', 'color' => '#48bb78']
                            ];
                            foreach($zodiacs as $z): ?>
                            <div class="col-md-3 col-6">
                                <div class="p-3 rounded-4 border bg-white shadow-sm h-100">
                                    <div class="d-flex align-items-center justify-content-center mb-2">
                                        <i class="fas fa-<?php echo $z['icon']; ?> me-2" style="color: <?php echo $z['color']; ?>"></i>
                                        <span class="small text-muted fw-bold"><?php echo $z['label']; ?></span>
                                    </div>
                                    <h4 class="mb-0 fw-bold" style="color: <?php echo $z['color']; ?>"><?php echo $z['val']; ?></h4>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Panchang Details -->
                    <div class="report-section">
                        <div class="section-header"><i class="fas fa-sun"></i><h3>Birth Panchang Details</h3></div>
                        <div class="row g-4">
                            <?php 
                            $pConfig = [
                                'tithi' => ['name' => 'Tithi', 'icon' => 'moon', 'color' => '#6b46c1'],
                                'nakshatra' => ['name' => 'Nakshatra', 'icon' => 'star', 'color' => '#d69e2e'],
                                'yoga' => ['name' => 'Yoga', 'icon' => 'dharmachakra', 'color' => '#3182ce'],
                                'karana' => ['name' => 'Karana', 'icon' => 'circle', 'color' => '#e53e3e']
                            ];
                            foreach($pConfig as $key => $conf): 
                                $pData = $panchang[$key] ?? [];
                                $val = 'N/A';
                                if (is_array($pData)) {
                                    $first = $pData[0] ?? $pData;
                                    $val = $first['name'] ?? 'N/A';
                                }
                            ?>
                            <div class="col-md-3 col-6">
                                <div class="info-box text-center">
                                    <i class="fas fa-<?php echo $conf['icon']; ?> fa-2x mb-3" style="color: <?php echo $conf['color']; ?>"></i>
                                    <div class="text-muted small"><?php echo $conf['name']; ?></div>
                                    <h5 class="mb-0 fw-bold"><?php echo $val; ?></h5>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Additional Traits -->
                    <div class="report-section">
                        <div class="section-header"><i class="fas fa-fingerprint"></i><h3>Personalized Astrological Traits</h3></div>
                        <div class="row g-3">
                            <?php 
                            $traits = $adv['nakshatra_details']['additional_info'] ?? [];
                            $tConfig = [
                                'deity' => ['l' => 'Deity', 'i' => 'fa-pray'],
                                'ganam' => ['l' => 'Ganam', 'i' => 'fa-users'],
                                'animal_sign' => ['l' => 'Yoni (Animal)', 'i' => 'fa-paw'],
                                'nadi' => ['l' => 'Nadi', 'i' => 'fa-vial'],
                                'color' => ['l' => 'Lucky Color', 'i' => 'fa-palette'],
                                'best_direction' => ['l' => 'Best Direction', 'i' => 'fa-compass'],
                                'birth_stone' => ['l' => 'Birth Stone', 'i' => 'fa-gem'],
                                'symbol' => ['l' => 'Symbol', 'i' => 'fa-shapes']
                            ];
                            foreach($tConfig as $key => $cfg): if(empty($traits[$key])) continue; ?>
                            <div class="col-md-3 col-6">
                                <div class="p-3 border rounded-3 bg-white h-100 shadow-sm border-start border-4" style="border-left-color: #f37335 !important;">
                                    <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size:10px;"><i class="fas <?php echo $cfg['i']; ?> me-1"></i><?php echo $cfg['l']; ?></small>
                                    <span class="fw-bold text-dark"><?php echo $traits[$key]; ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Lagna Chart -->
                    <div class="report-section">
                        <div class="section-header"><i class="fas fa-dharmachakra"></i><h3>Janam Kundli (Lagna Chart)</h3></div>
                        <div class="as_chart_container"><?php echo $result['data']; ?></div>
                        <p class="text-center mt-4 text-muted small">This chart represents the position of planets at the exact moment of your birth.</p>
                    </div>

                    <!-- Planetary Positions -->
                    <div class="report-section">
                        <div class="section-header"><i class="fas fa-star"></i><h3>Planetary Status & Houses</h3></div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle planet-table">
                                <thead><tr><th>Planet</th><th>House</th><th>Rasi</th><th>Degree</th><th>Nakshatra</th><th>Lord</th><th>Status</th></tr></thead>
                                <tbody>
                                    <?php 
                                    $planets = $extraData['planets_standard']['data']['data']['planet_position'] ?? [];
                                    foreach($planets as $p): ?>
                                    <tr>
                                        <td><strong><?php echo $p['name']; ?></strong></td>
                                        <td><span class="badge bg-dark rounded-circle" style="width:30px;height:30px;line-height:22px;"><?php echo $p['position']; ?></span></td>
                                        <td><?php echo $p['rasi']['name']; ?></td>
                                        <td><?php echo round($p['degree'], 2); ?>&deg;</td>
                                        <td><?php echo $p['nakshatra']['name'] ?? '--'; ?></td>
                                        <td><?php echo $p['rasi']['lord']['name'] ?? '--'; ?></td>
                                        <td><span class="badge <?php echo ($p['is_retrograde'] ?? false) ? 'bg-danger' : 'bg-success'; ?>"><?php echo ($p['is_retrograde'] ?? false) ? 'Retrograde' : 'Direct'; ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Mangal Dosha -->
                    <div class="report-section">
                        <div class="section-header"><i class="fas fa-exclamation-triangle"></i><h3>Mangal Dosha Analysis</h3></div>
                        <?php $m = $extraData['mangal']['data']['data'] ?? []; ?>
                        <div class="mangal-box <?php echo ($m['has_dosha'] ?? false) ? 'mangal-present' : 'mangal-absent'; ?>">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center d-none d-md-block"><i class="fas <?php echo ($m['has_dosha'] ?? false) ? 'fa-bolt' : 'fa-check-circle'; ?> fa-5x"></i></div>
                                <div class="col-md-10">
                                    <h3>Status: <?php echo ($m['has_dosha'] ?? false) ? 'Manglik' : 'Non-Manglik'; ?></h3>
                                    <p class="lead mt-2"><?php echo $m['description'] ?? ''; ?></p>
                                    <?php if(!empty($m['remedies'])): ?>
                                        <div class="mt-4 p-4 bg-white rounded-4 shadow-sm text-dark">
                                            <h5 class="mb-3 text-primary"><i class="fas fa-hand-holding-heart me-2"></i>Suggested Remedies:</h5>
                                            <ul class="list-unstyled">
                                                <?php foreach($m['remedies'] as $r) echo "<li class='mb-2'><i class='fas fa-check text-success me-2'></i>$r</li>"; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sade Sati -->
                    <?php if(!empty($extraData['sade_sati']['data']['data'])): 
                        $ss = $extraData['sade_sati']['data']['data']; ?>
                    <div class="report-section">
                        <div class="section-header"><i class="fas fa-user-shield"></i><h3>Sade Sati (Saturn Transit) Analysis</h3></div>
                        <div class="p-4 rounded-4 <?php echo ($ss['is_in_sade_sati'] ?? false) ? 'bg-light border border-danger' : 'bg-light border border-success'; ?>">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-info-circle fa-2x me-3 <?php echo ($ss['is_in_sade_sati'] ?? false) ? 'text-danger' : 'text-success'; ?>"></i>
                                <h4 class="mb-0">Current Status: <?php echo ($ss['is_in_sade_sati'] ?? false) ? 'Active' : 'Not Active'; ?></h4>
                            </div>
                            <p class="mb-2"><strong>Phase:</strong> <?php echo $ss['transit_phase'] ?? 'N/A'; ?></p>
                            <p class="text-muted"><?php echo $ss['description'] ?? ''; ?></p>
                        </div>
                    </div>
                    <?php endif; ?>


                    <!-- KP System -->
                    <?php if(!empty($extraData['kp']['data']['data'])): 
                        $kp = $extraData['kp']['data']['data']; ?>
                    <div class="report-section">
                        <div class="section-header"><i class="fas fa-microchip"></i><h3>KP System (Krishnamurti Paddhati)</h3></div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-dark"><tr><th>Planet</th><th>Longitude</th><th>Nakshatra</th><th>Sub Lord</th><th>Sub-Sub Lord</th></tr></thead>
                                <tbody>
                                    <?php foreach($kp['planetary_links'] ?? [] as $pl): ?>
                                    <tr>
                                        <td><strong><?php echo $pl['planet_name']; ?></strong></td>
                                        <td><?php echo round($pl['longitude'], 2); ?>&deg;</td>
                                        <td><?php echo $pl['nakshatra_name']; ?></td>
                                        <td><?php echo $pl['sub_lord']; ?></td>
                                        <td><?php echo $pl['sub_sub_lord']; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Ashtakavarga -->
                    <?php if(!empty($extraData['ashtakavarga']['data']['data'])): 
                        $av = $extraData['ashtakavarga']['data']['data']; ?>
                    <div class="report-section">
                        <div class="section-header"><i class="fas fa-table"></i><h3>Ashtakavarga Points</h3></div>
                        <div class="row g-3">
                            <?php foreach($av['ashtakavarga'] ?? [] as $planet_av): ?>
                            <div class="col-md-4">
                                <div class="p-3 border rounded shadow-sm bg-light">
                                    <h6 class="fw-bold mb-2"><?php echo $planet_av['planet']; ?></h6>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php foreach($planet_av['points'] as $sign => $pts): ?>
                                        <div class="badge bg-white text-dark border p-2" style="width: 45px;">
                                            <div class="small text-muted" style="font-size:8px;"><?php echo $sign; ?></div>
                                            <div><?php echo $pts; ?></div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Yogas -->
                    <div class="report-section">
                        <div class="section-header"><i class="fas fa-gem"></i><h3>Important Yogas in Your Kundli</h3></div>
                        <div class="row g-4">
                            <?php 
                            $count = 0;
                            foreach(($adv['yoga_details'] ?? []) as $cat): 
                                foreach($cat['yoga_list'] as $y): if(!($y['has_yoga'] ?? false)) continue; $count++; ?>
                                <div class="col-md-6">
                                    <div class="yoga-card">
                                        <h5 class="as_orange_color fw-bold"><i class="fas fa-award me-2"></i><?php echo $y['name']; ?></h5>
                                        <p class="text-muted small mb-0 mt-2"><?php echo $y['description']; ?></p>
                                    </div>
                                </div>
                            <?php endforeach; endforeach; 
                            if($count == 0) echo "<div class='col-12 text-center'>No specific major yogas identified.</div>";
                            ?>
                        </div>
                    </div>

                    <!-- Dasha -->
                    <div class="report-section">
                        <div class="section-header"><i class="fas fa-history"></i><h3>Vimshottari Dasha Periods</h3></div>
                        
                        <?php if(!empty($adv['dasha_balance'])): ?>
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-balance-scale me-2"></i><strong>Dasha Balance at Birth:</strong> 
                            <?php echo $adv['dasha_balance']['lord']['name']; ?> - <?php echo $adv['dasha_balance']['description']; ?>
                        </div>
                        <?php endif; ?>

                        <div class="accordion" id="dashaAccordion">
                            <?php 
                            $dashas = $adv['dasha_periods'] ?? [];
                            foreach($dashas as $i => $d): 
                                $isCurr = (time() >= strtotime($d['start']) && time() <= strtotime($d['end']));
                            ?>
                            <div class="accordion-item mb-3 border shadow-sm rounded-3 overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?php echo $isCurr ? '' : 'collapsed'; ?> <?php echo $isCurr ? 'bg-primary text-white' : 'bg-light'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#dasha<?php echo $i; ?>">
                                        <div class="d-flex justify-content-between w-100 pe-3 align-items-center">
                                            <span><i class="fas fa-circle me-2 small"></i><strong><?php echo $d['name']; ?> Mahadasha</strong></span>
                                            <span class="small"><?php echo date('M Y', strtotime($d['start'])); ?> - <?php echo date('M Y', strtotime($d['end'])); ?></span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="dasha<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $isCurr ? 'show' : ''; ?>">
                                    <div class="accordion-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover mb-0" style="font-size: 13px;">
                                                <thead class="bg-dark text-white">
                                                    <tr>
                                                        <th class="ps-4">Antardasha (Sub-Period)</th>
                                                        <th>Starts</th>
                                                        <th>Ends</th>
                                                        <th>Pratyantardasha</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($d['antardasha'] ?? [] as $j => $ad): 
                                                        $adCurr = (time() >= strtotime($ad['start']) && time() <= strtotime($ad['end']));
                                                    ?>
                                                    <tr class="<?php echo $adCurr ? 'table-warning fw-bold' : ''; ?>">
                                                        <td class="ps-4"><?php echo $ad['name']; ?></td>
                                                        <td><?php echo date('d M, Y', strtotime($ad['start'])); ?></td>
                                                        <td><?php echo date('d M, Y', strtotime($ad['end'])); ?></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary py-0" style="font-size:10px;" type="button" data-bs-toggle="collapse" data-bs-target="#praty<?php echo $i.'_'.$j; ?>">View Details</button>
                                                        </td>
                                                    </tr>
                                                    <tr class="collapse" id="praty<?php echo $i.'_'.$j; ?>">
                                                        <td colspan="4" class="p-0">
                                                            <div class="bg-light p-3">
                                                                <div class="row g-2">
                                                                    <?php foreach($ad['pratyantardasha'] ?? [] as $pad): ?>
                                                                    <div class="col-md-4">
                                                                        <div class="bg-white p-2 border rounded small">
                                                                            <strong><?php echo $pad['name']; ?>:</strong> 
                                                                            <span class="text-muted"><?php echo date('d M', strtotime($pad['start'])); ?> - <?php echo date('d M', strtotime($pad['end'])); ?></span>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>


                    <!-- Footer Buttons -->
                    <div class="text-center mt-5 no-print">
                        <a href="generate-pdf.php?id=<?php echo $lead_id; ?>" target="_blank" class="as_btn me-2"><i class="fas fa-file-pdf me-2"></i>Download Full PDF Report</a>
                        <a href="free-kundli.php" class="as_btn bg-dark">Check Another Kundli</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
jQuery(document).ready(function($) {
    $("#city_search").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "https://nominatim.openstreetmap.org/search",
                dataType: "json",
                data: { q: request.term, format: "json", limit: 5 },
                success: function(data) {
                    response($.map(data, function(item) {
                        return { label: item.display_name, value: item.display_name, lat: item.lat, lon: item.lon };
                    }));
                }
            });
        },
        minLength: 3,
        select: function(event, ui) {
            $("#city_lat").val(ui.item.lat); $("#city_lng").val(ui.item.lon);
        }
    });
});
</script>

