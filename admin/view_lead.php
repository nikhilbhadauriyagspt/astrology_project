<?php
require_once '../config.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;
$lead = null;

if ($id) {
    $db = \App\Database::getInstance();
    $stmt = $db->prepare("SELECT * FROM leads WHERE id = ?");
    $stmt->execute([$id]);
    $lead = $stmt->fetch();
}

if (!$lead) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Lead not found.</div><a href='leads.php' class='btn btn-primary'>Back to Leads</a></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Lead Details: #<?php echo $lead['id']; ?></h4>
        <div>
            <a href="../generate-pdf.php?id=<?php echo $lead['id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary me-2"><i class="fas fa-file-pdf"></i> Export PDF</a>
            <a href="leads.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back to List</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h5 class="text-primary mb-3">Basic Information</h5>
                <table class="table table-borderless">
                    <tr><td class="fw-bold text-muted" width="150">Full Name</td><td><?php echo htmlspecialchars($lead['full_name'] ?? ''); ?></td></tr>
                    <tr><td class="fw-bold text-muted">Gender</td><td><?php echo ucfirst($lead['gender'] ?? 'N/A'); ?></td></tr>
                    <tr><td class="fw-bold text-muted">Phone</td><td><?php echo htmlspecialchars($lead['phone'] ?? 'N/A'); ?></td></tr>
                    <tr><td class="fw-bold text-muted">Email</td><td><?php echo htmlspecialchars($lead['email'] ?? 'N/A'); ?></td></tr>
                    <tr><td class="fw-bold text-muted">Calculation Type</td><td><span class="badge bg-info text-dark"><?php echo ucfirst($lead['calculation_type'] ?? ''); ?></span></td></tr>
                    <tr><td class="fw-bold text-muted">Created At</td><td><?php echo date('d M, Y h:i A', strtotime($lead['created_at'] ?? 'now')); ?></td></tr>
                </table>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h5 class="text-primary mb-3">Birth & Location Details</h5>
                <table class="table table-borderless">
                    <tr><td class="fw-bold text-muted" width="150">Date of Birth</td><td><?php echo $lead['dob'] ? date('d M, Y', strtotime($lead['dob'])) : 'N/A'; ?></td></tr>
                    <tr><td class="fw-bold text-muted">Time of Birth</td><td><?php echo $lead['tob'] ? date('h:i A', strtotime($lead['tob'])) : 'N/A'; ?></td></tr>
                    <tr><td class="fw-bold text-muted">Birth Place</td><td><?php echo htmlspecialchars($lead['birth_place'] ?? 'N/A'); ?></td></tr>
                    <tr><td class="fw-bold text-muted">Latitude</td><td><?php echo $lead['latitude'] ?? 'N/A'; ?></td></tr>
                    <tr><td class="fw-bold text-muted">Longitude</td><td><?php echo $lead['longitude'] ?? 'N/A'; ?></td></tr>
                </table>
            </div>
        </div>
        
        <?php if (($lead['payment_status'] ?? '') !== 'pending' || ($lead['amount'] ?? 0) > 0): ?>
        <div class="col-md-12">
            <div class="card border-0 shadow-sm p-4 border-start border-4 border-success mb-4">
                <h5 class="text-success mb-3">Payment Information</h5>
                <table class="table table-borderless">
                    <tr><td class="fw-bold text-muted" width="150">Payment Status</td><td><span class="badge bg-success"><?php echo ucfirst($lead['payment_status'] ?? ''); ?></span></td></tr>
                    <tr><td class="fw-bold text-muted">Amount Paid</td><td>INR <?php echo number_format($lead['amount'] ?? 0, 2); ?></td></tr>
                    <tr><td class="fw-bold text-muted">Stripe/PayPal ID</td><td><?php echo htmlspecialchars($lead['stripe_session_id'] ?? 'N/A'); ?></td></tr>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($lead['raw_response'])): 
            $data = json_decode($lead['raw_response'], true);
        ?>
        <div class="col-md-12">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <?php if ($lead['calculation_type'] === 'free_kundli' || $lead['calculation_type'] === 'advanced_kundli'): ?>
                    <h5 class="text-primary mb-4">Kundli Report Details <?php echo ($lead['calculation_type'] === 'advanced_kundli') ? '(Advanced)' : ''; ?></h5>
                    <ul class="nav nav-tabs mb-4" id="kundliTabs" role="tablist">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-chart">Lagna Chart</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-planets">Planets</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-mangal">Mangal Dosha</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-yoga">Yogas</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-dasha">Dasha</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-kp">KP System</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-ashtakavarga">Ashtakavarga</button></li>
                        <?php if(!empty($data['sade_sati'])): ?>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-sadesati">Sade Sati</button></li>
                        <?php endif; ?>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active text-center" id="tab-chart">
                            <div style="max-width: 500px; margin: 0 auto;"><?php echo $data['chart'] ?? 'Chart not available'; ?></div>
                        </div>
                        <div class="tab-pane fade" id="tab-planets">
                            <table class="table table-sm">
                                <thead><tr><th>Planet</th><th>Rasi</th><th>Degree</th><th>Nakshatra</th></tr></thead>
                                <tbody>
                                    <?php 
                                    $planets = $data['planets_standard']['data']['planet_position'] ?? $data['planets']['data']['planet_position'] ?? [];
                                    if (empty($planets)) {
                                        $divData = $data['planets_divisional']['data']['divisional_positions'] ?? $data['divisional_planets']['data']['divisional_positions'] ?? [];
                                        foreach($divData as $house) { if(!empty($house['planet_positions'])) { foreach($house['planet_positions'] as $p) { $planets[] = $p; } } }
                                    }
                                    
                                    if (!empty($planets)):
                                        foreach($planets as $p): ?>
                                        <tr>
                                            <td><strong><?php echo $p['name'] ?? $p['planet']['name'] ?? 'Unknown'; ?></strong></td>
                                            <td><?php echo $p['rasi']['name'] ?? $p['rasi'] ?? '--'; ?></td>
                                            <td><?php echo round($p['degree'] ?? $p['sign_degree'] ?? 0, 2); ?>°</td>
                                            <td><?php echo $p['nakshatra']['name'] ?? $p['nakshatra'] ?? '--'; ?></td>
                                        </tr>
                                        <?php endforeach; 
                                    else: ?>
                                        <tr><td colspan="4" class="text-center py-4">Planetary data not available.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="tab-mangal">
                            <div class="p-3 rounded border <?php echo ($data['mangal']['data']['has_dosha'] ?? $data['mangal']['has_dosha'] ?? false) ? 'bg-danger-subtle' : 'bg-success-subtle'; ?>">
                                <h6>Status: <?php echo ($data['mangal']['data']['has_dosha'] ?? $data['mangal']['has_dosha'] ?? false) ? 'Manglik' : 'Non-Manglik'; ?></h6>
                                <p><?php echo $data['mangal']['data']['description'] ?? $data['mangal']['description'] ?? ''; ?></p>
                                <?php if(!empty($data['mangal']['data']['remedies'])): ?>
                                    <hr><h6>Remedies:</h6>
                                    <ul><?php foreach($data['mangal']['data']['remedies'] as $r) echo "<li>$r</li>"; ?></ul>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-yoga">
                            <div class="row">
                                <?php 
                                $yData = $data['yoga']['data']['yoga_details'] ?? $data['yoga']['yoga_details'] ?? [];
                                foreach($yData as $cat): 
                                    $list = $cat['yoga_list'] ?? [];
                                    foreach($list as $y): if(!($y['has_yoga'] ?? false)) continue; ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="p-3 bg-light rounded border-start border-3 border-primary">
                                            <h6><?php echo $y['name']; ?></h6><p class="small mb-0"><?php echo $y['description']; ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; endforeach; ?>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-dasha">
                            <table class="table table-sm">
                                <thead><tr><th>Mahadasha</th><th>Start</th><th>End</th></tr></thead>
                                <tbody>
                                    <?php 
                                    $dashaData = $data['dasha']['data']['dasha_periods'] ?? $data['dasha']['dasha_periods'] ?? [];
                                    foreach($dashaData as $d): ?>
                                    <tr><td><strong><?php echo $d['name']; ?></strong></td><td><?php echo date('d M, Y', strtotime($d['start'])); ?></td><td><?php echo date('d M, Y', strtotime($d['end'])); ?></td></tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="tab-kp">
                            <h6>Planetary Positions (KP)</h6>
                            <table class="table table-sm">
                                <thead><tr><th>Planet</th><th>Star Lord</th><th>Sub Lord</th><th>Sub Sub Lord</th></tr></thead>
                                <tbody>
                                    <?php 
                                    $kpData = $data['kp']['data']['planet_positions'] ?? $data['kp']['planet_positions'] ?? [];
                                    if(!empty($kpData)):
                                        foreach($kpData as $p): ?>
                                        <tr><td><?php echo $p['planet_name']; ?></td><td><?php echo $p['star_lord']; ?></td><td><?php echo $p['sub_lord']; ?></td><td><?php echo $p['sub_sub_lord']; ?></td></tr>
                                        <?php endforeach; 
                                    else: ?>
                                        <tr><td colspan="4" class="text-center">KP data not available.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="tab-ashtakavarga">
                            <h6>Sarvashtakavarga Points</h6>
                            <div class="row">
                                <?php 
                                $avData = $data['ashtakavarga']['data']['sarvashtakavarga']['points'] ?? $data['ashtakavarga']['sarvashtakavarga']['points'] ?? [];
                                if(!empty($avData)):
                                    foreach($avData as $rasi => $points): ?>
                                        <div class="col-md-2 col-4 mb-2">
                                            <div class="p-2 border rounded text-center">
                                                <small><?php echo $rasi; ?></small><br><strong><?php echo $points; ?></strong>
                                            </div>
                                        </div>
                                    <?php endforeach; 
                                else: ?>
                                    <div class="col-12 text-center">Ashtakavarga data not available.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-sadesati">
                            <div class="p-3 border rounded">
                                <h6>Sade Sati Information</h6>
                                <p><?php echo $data['sade_sati']['data']['description'] ?? $data['sade_sati']['description'] ?? ''; ?></p>
                            </div>
                        </div>
                    </div>

                <?php elseif ($lead['calculation_type'] === 'matching_advanced'): ?>
                    <h5 class="text-primary mb-4">Kundli Matching Details</h5>
                    <?php 
                        $m = $data['matching'] ?? [];
                        $guna = $m['guna_milan'] ?? [];
                    ?>
                    <div class="row mb-4">
                        <div class="col-md-4 text-center">
                            <div class="p-4 border rounded bg-light">
                                <h1 class="display-4 text-primary"><?php echo $guna['total_points'] ?? 0; ?></h1>
                                <p class="mb-0">Out of 36 Guna</p>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="p-4 bg-info text-white rounded">
                                <h5>Conclusion</h5>
                                <p class="mb-0"><?php echo $m['message']['description'] ?? 'Analysis report.'; ?></p>
                            </div>
                        </div>
                    </div>
                    <table class="table table-sm table-bordered">
                        <thead><tr><th>Guna</th><th>Boy Info</th><th>Girl Info</th><th>Points</th></tr></thead>
                        <tbody>
                            <?php foreach($guna['guna'] ?? [] as $g): ?>
                                <tr><td><?php echo $g['name']; ?></td><td><?php echo $g['boy_koot']; ?></td><td><?php echo $g['girl_koot']; ?></td><td><?php echo $g['obtained_points']; ?> / <?php echo $g['maximum_points']; ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                <?php elseif ($lead['calculation_type'] === 'panchang_advanced'): ?>
                    <h5 class="text-primary mb-4">Panchang & Muhurat Details</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Muhurat Timings</h6>
                            <table class="table table-sm">
                                <?php $p = $data['panchang']['advanced_panchang'] ?? []; ?>
                                <tr><td>Abhijit:</td><td><?php echo $p['abhijit_muhurat']['start'] ?? '--'; ?></td></tr>
                                <tr><td>Rahu Kaal:</td><td><?php echo $p['rahu_kaal']['start'] ?? '--'; ?></td></tr>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .nav-tabs .nav-link { color: #666; font-weight: 600; }
    .nav-tabs .nav-link.active { color: #f37335; border-bottom: 3px solid #f37335 !important; }
    svg { max-width: 100%; height: auto; }
</style>
<?php include 'includes/footer.php'; ?>
