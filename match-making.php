<?php
require_once 'config.php';

use App\Services\AstrologyService;

$astroService = new AstrologyService();
$result = null;
$match_type = $_POST['match_type'] ?? 'advanced';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['m_name'])) {
    // 1. Male Data
    $m_name = $_POST['m_name'] ?? '';
    $m_dob = $_POST['m_dob'] ?? '';
    $m_tob = $_POST['m_tob'] ?? '12:00';
    $m_lat = $_POST['m_lat'] ?? '28.6139';
    $m_lng = $_POST['m_lng'] ?? '77.2090';

    // 2. Female Data
    $f_name = $_POST['f_name'] ?? '';
    $f_dob = $_POST['f_dob'] ?? '';
    $f_tob = $_POST['f_tob'] ?? '12:00';
    $f_lat = $_POST['f_lat'] ?? '28.6139';
    $f_lng = $_POST['f_lng'] ?? '77.2090';

    // 3. Fetch from API
    $params = [
        'girl_dob' => $f_dob . 'T' . $f_tob . ':00+05:30',
        'girl_coordinates' => "$f_lat,$f_lng",
        'boy_dob' => $m_dob . 'T' . $m_tob . ':00+05:30',
        'boy_coordinates' => "$m_lat,$m_lng",
        'ayanamsa' => 1
    ];

    $endpoint = ($match_type === 'advanced') ? 'astrology/kundli-matching/advanced' : 'astrology/kundli-matching';
    $result = $astroService->fetch($endpoint, $params);

    // 4. Save Lead
    if (isset($result['status']) && $result['status'] === 'success') {
        try {
            $db = \App\Database::getInstance();
            $fullResponse = json_encode([
                'matching' => $result['data']['data'] ?? [],
                'boy_info' => ['name' => $m_name, 'dob' => $m_dob, 'tob' => $m_tob],
                'girl_info' => ['name' => $f_name, 'dob' => $f_dob, 'tob' => $f_tob],
                'match_type' => $match_type
            ]);
            $stmt = $db->prepare("INSERT INTO leads (full_name, dob, tob, calculation_type, raw_response) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute(["$m_name & $f_name", $m_dob, $m_tob, "matching_$match_type", $fullResponse]);
        } catch (Exception $e) {
        }
    }
}

$page_title = "Kundli Matching - Acharya Rajeev Kaushik";
$current_page = "free_services";
include 'header.php';
?>

<style>
    :root {
        --primary-color: #f37335;
        --secondary-color: #fdc830;
        --boy-color: #3498db;
        --girl-color: #e91e63;
        --bg-light: #fdf7f0;
    }

    .as_matching_container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .match-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        border: none;
    }

    .form-header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        padding: 30px;
        color: #fff;
        text-align: center;
    }

    .gender-icon {
        width: 60px;
        height: 60px;
        line-height: 60px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 24px;
        margin-bottom: 15px;
    }

    .boy-icon {
        background: rgba(52, 152, 219, 0.1);
        color: var(--boy-color);
    }

    .girl-icon {
        background: rgba(233, 30, 99, 0.1);
        color: var(--girl-color);
    }

    .form-section-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f0f0f0;
        display: flex;
        align-items: center;
    }

    .match-type-toggle {
        display: flex;
        background: #f0f0f0;
        padding: 5px;
        border-radius: 50px;
        margin: 20px auto;
        max-width: 500px;
    }

    .match-type-toggle input {
        display: none;
    }

    .match-type-toggle label {
        flex: 1;
        text-align: center;
        padding: 10px 20px;
        cursor: pointer;
        border-radius: 50px;
        margin: 0;
        transition: all 0.3s;
        font-weight: 600;
        color: #666;
    }

    .match-type-toggle input:checked+label {
        background: var(--primary-color);
        color: #fff;
        box-shadow: 0 4px 10px rgba(243, 115, 53, 0.3);
    }

    /* Result UI Styles */
    .result-header {
        text-align: center;
        padding: 40px 20px;
        background: var(--bg-light);
        border-bottom: 1px dashed #ddd;
    }

    .score-meter {
        width: 150px;
        height: 150px;
        margin: 0 auto 20px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border-radius: 50%;
        border: 8px solid var(--primary-color);
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
    }

    .score-value {
        font-size: 48px;
        font-weight: 800;
        color: var(--primary-color);
    }

    .score-max {
        font-size: 16px;
        color: #999;
        font-weight: 600;
    }

    .koot-card {
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 20px;
        height: 100%;
        transition: all 0.3s;
        background: #fff;
    }

    .koot-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        border-color: var(--primary-color);
    }

    .koot-name {
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
    }

    .koot-points {
        background: var(--bg-light);
        color: var(--primary-color);
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
    }

    .dosha-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 14px;
        margin-top: 5px;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }

    .badge-danger {
        background: #f8d7da;
        color: #721c24;
    }

    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }

    @media print {

        .as_header_wrapper,
        .as_breadcrum_wrapper,
        .as_footer_wrapper,
        .as_btn,
        .nav-pills,
        .as_btn_outline {
            display: none !important;
        }

        body {
            background: #fff !important;
        }

        .match-card {
            box-shadow: none !important;
            border: 1px solid #eee !important;
        }

        .bg-light {
            background: #fff !important;
        }

        .tab-content>.tab-pane {
            display: block !important;
            opacity: 1 !important;
        }
    }

    .ui-autocomplete {
        z-index: 9999 !important;
        background: #fff !important;
        border: 1px solid #ddd !important;
        border-radius: 8px !important;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        max-height: 250px;
        overflow-y: auto;
        width: 300px;
    }

    .ui-menu-item {
        padding: 12px 15px !important;
        border-bottom: 1px solid #f8f8f8;
        cursor: pointer;
        list-style: none;
        font-size: 14px;
    }

    .ui-menu-item:hover {
        background: #fff8f0 !important;
        color: #f37335 !important;
    }
</style>

<section class="as_breadcrum_wrapper">
    <div class="container text-center">
        <h1 class="text-white">Kundli Matching</h1>
        <ul class="breadcrumb justify-content-center">
            <li><a href="index.php">Home</a></li>
            <li>Match Making</li>
        </ul>
    </div>
</section>

<section class="as_padderTop80 as_padderBottom80 bg-light">
    <div class="container">
        <div class="as_matching_container">
            <?php if (!$result): ?>
                <!-- Input Form -->
                <div class="match-card">
                    <div class="form-header">
                        <h2>Check Marriage Compatibility</h2>
                        <p>Detailed analysis of 36 Gunas and Manglik Dosha</p>
                    </div>

                    <form method="POST" class="p-4 p-md-5">
                        <div class="match-type-toggle">
                            <input type="radio" name="match_type" id="type_basic" value="basic" <?php echo $match_type === 'basic' ? 'checked' : ''; ?>>
                            <label for="type_basic">Basic (36 Guna)</label>

                            <input type="radio" name="match_type" id="type_advanced" value="advanced" <?php echo $match_type === 'advanced' ? 'checked' : ''; ?>>
                            <label for="type_advanced">Advanced Report</label>
                        </div>

                        <div class="row">
                            <!-- Male Details -->
                            <div class="col-md-6 mb-4 mb-md-0 border-md-right">
                                <div class="form-section-title">
                                    <span class="gender-icon boy-icon me-2"><i class="fas fa-male"></i></span>
                                    Boy's Details
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Full Name</label>
                                    <input type="text" name="m_name" class="form-control rounded-pill" placeholder="Enter boy's name" required>
                                </div>
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-bold">Birth Date</label>
                                        <input type="date" name="m_dob" class="form-control rounded-pill" required>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-bold">Birth Time</label>
                                        <input type="time" name="m_tob" class="form-control rounded-pill" required>
                                    </div>
                                </div>
                                <div class="mb-3 position-relative">
                                    <label class="form-label fw-bold">Birth Place</label>
                                    <input type="text" id="boy_city" class="form-control rounded-pill city_search" placeholder="City name" required autocomplete="off">
                                    <input type="hidden" name="m_lat" id="boy_lat">
                                    <input type="hidden" name="m_lng" id="boy_lng">
                                </div>
                            </div>

                            <!-- Female Details -->
                            <div class="col-md-6">
                                <div class="form-section-title">
                                    <span class="gender-icon girl-icon me-2"><i class="fas fa-female"></i></span>
                                    Girl's Details
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Full Name</label>
                                    <input type="text" name="f_name" class="form-control rounded-pill" placeholder="Enter girl's name" required>
                                </div>
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-bold">Birth Date</label>
                                        <input type="date" name="f_dob" class="form-control rounded-pill" required>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-bold">Birth Time</label>
                                        <input type="time" name="f_tob" class="form-control rounded-pill" required>
                                    </div>
                                </div>
                                <div class="mb-3 position-relative">
                                    <label class="form-label fw-bold">Birth Place</label>
                                    <input type="text" id="girl_city" class="form-control rounded-pill city_search" placeholder="City name" required autocomplete="off">
                                    <input type="hidden" name="f_lat" id="girl_lat">
                                    <input type="hidden" name="f_lng" id="girl_lng">
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <button type="submit" class="as_btn px-5 py-3 shadow-lg">
                                <i class="fas fa-heart me-2"></i> Get Match Report
                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <!-- Result Display -->
                <div class="match-card">
                    <?php if ($result['status'] === 'success'):
                        $data = $result['data']['data'] ?? [];
                        $gunaMilan = $data['guna_milan'] ?? [];
                        $message = $data['message'] ?? [];
                        $girlDosha = $data['girl_mangal_dosha_details'] ?? null;
                        $boyDosha = $data['boy_mangal_dosha_details'] ?? null;
                    ?>
                        <!-- Score Section -->
                        <div class="result-header">
                            <div class="score-meter">
                                <div>
                                    <div class="score-value"><?php echo $gunaMilan['total_points'] ?? '0'; ?></div>
                                    <div class="score-max">OUT OF 36</div>
                                </div>
                            </div>
                            <h3 class="fw-bold"><?php echo ($gunaMilan['total_points'] >= 18) ? 'Compatible Match' : 'Not Recommended'; ?></h3>
                            <div class="alert mt-4 mx-md-5 border-0 rounded-4 <?php echo ($message['type'] === 'good') ? 'alert-success' : 'alert-warning'; ?>">
                                <p class="mb-0 lead"><strong>Conclusion:</strong> <?php echo $message['description'] ?? 'Analysis complete.'; ?></p>
                            </div>
                        </div>

                        <div class="p-4 p-md-5">
                            <!-- Birth Details Section -->
                            <div class="row mb-5">
                                <div class="col-md-6 mb-3">
                                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                                        <div class="bg-primary text-white p-3 text-center fw-bold">
                                            <i class="fas fa-male me-2"></i> Boy's Profile
                                        </div>
                                        <div class="p-4">
                                            <div class="d-flex justify-content-between mb-2"><span>Nakshatra:</span> <span class="fw-bold"><?php echo $data['boy_info']['nakshatra']['name'] ?? 'N/A'; ?></span></div>
                                            <div class="d-flex justify-content-between mb-2"><span>Rasi:</span> <span class="fw-bold"><?php echo $data['boy_info']['rasi']['name'] ?? 'N/A'; ?></span></div>
                                            <div class="d-flex justify-content-between mb-2"><span>Rasi Lord:</span> <span class="fw-bold"><?php echo $data['boy_info']['rasi']['lord']['name'] ?? 'N/A'; ?></span></div>
                                            <div class="d-flex justify-content-between"><span>Varna:</span> <span class="fw-bold"><?php echo $data['boy_info']['koot']['varna'] ?? 'N/A'; ?></span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                                        <div class="bg-danger text-white p-3 text-center fw-bold">
                                            <i class="fas fa-female me-2"></i> Girl's Profile
                                        </div>
                                        <div class="p-4">
                                            <div class="d-flex justify-content-between mb-2"><span>Nakshatra:</span> <span class="fw-bold"><?php echo $data['girl_info']['nakshatra']['name'] ?? 'N/A'; ?></span></div>
                                            <div class="d-flex justify-content-between mb-2"><span>Rasi:</span> <span class="fw-bold"><?php echo $data['girl_info']['rasi']['name'] ?? 'N/A'; ?></span></div>
                                            <div class="d-flex justify-content-between mb-2"><span>Rasi Lord:</span> <span class="fw-bold"><?php echo $data['girl_info']['rasi']['lord']['name'] ?? 'N/A'; ?></span></div>
                                            <div class="d-flex justify-content-between"><span>Varna:</span> <span class="fw-bold"><?php echo $data['girl_info']['koot']['varna'] ?? 'N/A'; ?></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Information Tabs -->
                            <ul class="nav nav-pills mb-4 justify-content-center" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active rounded-pill px-4" id="pills-guna-tab" data-bs-toggle="pill" data-bs-target="#pills-guna" type="button" role="tab">36 Guna Milan</button>
                                </li>
                                <?php if ($match_type === 'advanced'): ?>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link rounded-pill px-4" id="pills-dosha-tab" data-bs-toggle="pill" data-bs-target="#pills-dosha" type="button" role="tab">Manglik Dosha</button>
                                    </li>
                                <?php endif; ?>
                            </ul>

                            <div class="tab-content" id="pills-tabContent">
                                <!-- Guna Milan Tab -->
                                <div class="tab-pane fade show active" id="pills-guna" role="tabpanel">
                                    <div class="row">
                                        <?php if (isset($gunaMilan['guna'])): foreach ($gunaMilan['guna'] as $g): ?>
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <div class="koot-card">
                                                        <div class="koot-name">
                                                            <span><?php echo $g['name']; ?></span>
                                                            <span class="koot-points"><?php echo $g['obtained_points']; ?> / <?php echo $g['maximum_points']; ?></span>
                                                        </div>
                                                        <div class="small text-muted mb-2">
                                                            <strong>Boy:</strong> <?php echo $g['boy_koot']; ?> |
                                                            <strong>Girl:</strong> <?php echo $g['girl_koot']; ?>
                                                        </div>
                                                        <p class="small mb-0 text-dark"><?php echo substr($g['description'], 0, 100); ?>...</p>
                                                    </div>
                                                </div>
                                        <?php endforeach;
                                        endif; ?>
                                    </div>
                                </div>

                                <!-- Dosha Tab (Only for Advanced) -->
                                <?php if ($match_type === 'advanced'): ?>
                                    <div class="tab-pane fade" id="pills-dosha" role="tabpanel">
                                        <div class="row">
                                            <!-- Boy Dosha -->
                                            <div class="col-md-6 mb-4">
                                                <div class="card border-0 bg-light p-4 rounded-4 h-100">
                                                    <h5 class="fw-bold text-primary"><i class="fas fa-male me-2"></i> Boy's Mangal Dosha</h5>
                                                    <?php if ($boyDosha): ?>
                                                        <div class="dosha-badge <?php echo $boyDosha['has_dosha'] ? 'badge-danger' : 'badge-success'; ?>">
                                                            <?php echo $boyDosha['has_dosha'] ? 'Manglik (' . $boyDosha['dosha_type'] . ')' : 'Non-Manglik'; ?>
                                                        </div>
                                                        <p class="mt-3 small"><?php echo $boyDosha['description']; ?></p>
                                                    <?php else: ?>
                                                        <p>Details not available.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <!-- Girl Dosha -->
                                            <div class="col-md-6 mb-4">
                                                <div class="card border-0 bg-light p-4 rounded-4 h-100">
                                                    <h5 class="fw-bold text-danger"><i class="fas fa-female me-2"></i> Girl's Mangal Dosha</h5>
                                                    <?php if ($girlDosha): ?>
                                                        <div class="dosha-badge <?php echo $girlDosha['has_dosha'] ? 'badge-danger' : 'badge-success'; ?>">
                                                            <?php echo $girlDosha['has_dosha'] ? 'Manglik (' . $girlDosha['dosha_type'] . ')' : 'Non-Manglik'; ?>
                                                        </div>
                                                        <p class="mt-3 small"><?php echo $girlDosha['description']; ?></p>
                                                    <?php else: ?>
                                                        <p>Details not available.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="text-center mt-5">
                                <a href="match-making.php" class="as_btn as_btn_outline">Check Another Match</a>
                                <button onclick="window.print()" class="as_btn ms-2"><i class="fas fa-print"></i> Print Report</button>
                            </div>
                        </div>

                    <?php else: ?>
                        <div class="p-5 text-center">
                            <div class="text-danger mb-4"><i class="fas fa-exclamation-triangle fa-3x"></i></div>
                            <h4>API Error</h4>
                            <p><?php echo $result['message'] ?? 'Could not fetch matching data. Please try again.'; ?></p>
                            <a href="match-making.php" class="as_btn mt-3">Try Again</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    jQuery(document).ready(function($) {
        $(".city_search").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "https://nominatim.openstreetmap.org/search",
                    dataType: "json",
                    data: {
                        q: request.term,
                        format: "json",
                        addressdetails: 1,
                        limit: 10,
                        "accept-language": "en"
                    },
                    success: function(data) {
                        response($.map(data, function(item) {
                            return {
                                label: item.display_name,
                                value: item.display_name,
                                lat: item.lat,
                                lon: item.lon
                            };
                        }));
                    }
                });
            },
            minLength: 3,
            select: function(event, ui) {
                var targetId = $(this).attr('id');
                if (targetId === 'boy_city') {
                    $("#boy_lat").val(ui.item.lat);
                    $("#boy_lng").val(ui.item.lon);
                } else {
                    $("#girl_lat").val(ui.item.lat);
                    $("#girl_lng").val(ui.item.lon);
                }
            }
        });
    });
</script>

<?php include 'footer.php'; ?>
