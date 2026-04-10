<?php
require_once 'config.php';
use App\Services\AstrologyService;

$astroService = new AstrologyService();
$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = $_POST['name'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $datetime = $dob . 'T10:00:00+05:30';

    $parts = explode(' ', trim($name));
    $first = $parts[0] ?? '';
    $last = count($parts) > 1 ? end($parts) : '';
    $middle = (count($parts) > 2) ? $parts[1] : '';

    // Aggregating multiple endpoints for a "Full Report"
    try {
        $nameParams = [
            'first_name' => $first,
            'middle_name' => $middle ?: '', // Ensure it's at least an empty string
            'last_name' => $last ?: ''      // Ensure last name is also sent
        ];

        $result = [
            'info' => ['name' => $name, 'dob' => $dob],
            'pythagorean' => [
                'life_path' => $astroService->fetch('numerology/life-path-number', ['datetime' => $datetime]),
                'destiny' => $astroService->fetch('numerology/destiny-number', array_merge($nameParams, ['additional_vowel' => 'false'])),
                'soul_urge' => $astroService->fetch('numerology/soul-urge-number', array_merge($nameParams, ['additional_vowel' => 'false'])),
                'personality' => $astroService->fetch('numerology/personality-number', array_merge($nameParams, ['additional_vowel' => 'false'])),
                'maturity' => $astroService->fetch('numerology/maturity-number', array_merge(['datetime' => $datetime], $nameParams)),
                'birthday' => $astroService->fetch('numerology/birthday-number', ['datetime' => $datetime])
            ],
            'chaldean' => [
                'birth' => $astroService->fetch('numerology/chaldean/birth-number', ['datetime' => $datetime]),
                'life_path' => $astroService->fetch('numerology/chaldean/life-path-number', ['datetime' => $datetime])
            ],
            'cycles' => [
                'personal_year' => $astroService->fetch('numerology/personal-year-number', ['datetime' => $datetime, 'reference_year' => (int)date('Y')]),
                'personal_month' => $astroService->fetch('numerology/personal-month-number', ['datetime' => $datetime, 'reference_year' => (int)date('Y'), 'reference_month' => (int)date('m')])
            ]
        ];

        // Save as Lead
        $db = \App\Database::getInstance();
        $stmt = $db->prepare("INSERT INTO leads (full_name, dob, calculation_type, raw_response) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $dob, 'advanced_numerology', json_encode($result)]);

    } catch (Exception $e) {
        $error = "System is temporarily busy. Please try again.";
    }
}

$page_title = "Advanced Numerology Report - Acharya Rajeev Kaushik";
include 'header.php';
?>

<style>
    :root {
        --num-gold: #fdc830;
        --num-orange: #f37335;
        --num-dark: #1a1a1a;
        --num-light: #fdf7f0;
    }

    .as_num_report { max-width: 1000px; margin: 0 auto; }
    
    .hero-card {
        background: linear-gradient(135deg, var(--num-dark), #333);
        border-radius: 24px;
        padding: 40px;
        color: #fff;
        text-align: center;
        margin-bottom: 40px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        position: relative;
        overflow: hidden;
    }

    .hero-card::after {
        content: ""; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
        background: radial-gradient(circle, rgba(253,200,48,0.05) 0%, transparent 70%);
    }

    .num-badge-lg {
        width: 100px; height: 100px; line-height: 100px;
        background: linear-gradient(to bottom, var(--num-gold), var(--num-orange));
        border-radius: 50%; display: inline-block;
        font-size: 48px; font-weight: 800; color: #fff;
        margin-bottom: 15px; box-shadow: 0 10px 25px rgba(243, 115, 53, 0.3);
    }

    .section-card {
        background: #fff; border-radius: 20px; padding: 30px;
        margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid #eee;
    }

    .num-title {
        font-weight: 800; color: var(--num-dark);
        border-left: 5px solid var(--num-orange);
        padding-left: 15px; margin-bottom: 25px;
        text-transform: uppercase; letter-spacing: 1px;
    }

    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
    
    .info-box {
        background: var(--num-light); padding: 20px; border-radius: 15px;
        text-align: center; transition: all 0.3s;
    }
    .info-box:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
    .info-box .label { display: block; font-size: 12px; color: #888; text-transform: uppercase; margin-bottom: 5px; font-weight: 700; }
    .info-box .value { font-size: 24px; font-weight: 800; color: var(--num-orange); }

    .name-chart { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 20px; }
    .name-letter {
        width: 50px; text-align: center; background: #fff;
        border: 2px solid var(--num-orange); border-radius: 10px;
        padding: 10px 0;
    }
    .name-letter .char { font-size: 20px; font-weight: 800; display: block; color: var(--num-dark); }
    .name-letter .val { font-size: 14px; font-weight: 600; color: var(--num-orange); }

    .cycle-card {
        background: #fff; border-radius: 15px; padding: 20px;
        border-top: 4px solid var(--num-gold); height: 100%;
    }

    @media print {
        .as_header_wrapper, .as_breadcrum_wrapper, .as_footer_wrapper, .as_btn, .no-print { display: none !important; }
        .hero-card { background: #000 !important; color: #fff !important; }
        .section-card { box-shadow: none !important; border: 1px solid #ddd !important; }
    }
</style>

<section class="as_breadcrum_wrapper">
    <div class="container text-center">
        <h1 class="text-white">Numerology Report</h1>
        <ul class="breadcrumb justify-content-center">
            <li><a href="index.php">Home</a></li>
            <li>Numerology</li>
        </ul>
    </div>
</section>

<section class="as_padderTop80 as_padderBottom80 bg-light">
    <div class="container">
        <div class="as_num_report">
            <?php if (!$result): ?>
                <!-- Input Form -->
                <div class="section-card shadow-lg text-center p-5">
                    <h2 class="mb-4 fw-bold">Reveal Your Numerological Blueprint</h2>
                    <p class="mb-5 text-muted">Enter your details to generate a comprehensive 12-module numerology report.</p>
                    
                    <form method="POST" class="row justify-content-center text-start">
                        <div class="col-md-5 mb-3">
                            <label class="form-label fw-bold">Full Name (as per documents)</label>
                            <input type="text" name="name" class="form-control rounded-pill p-3" placeholder="e.g. Rajeev Kaushik" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label fw-bold">Date of Birth</label>
                            <input type="date" name="dob" class="form-control rounded-pill p-3" required>
                        </div>
                        <div class="col-md-10 text-center mt-4">
                            <button type="submit" class="as_btn px-5 py-3">Generate Full Report</button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <!-- Report Display -->
                <div class="no-print text-end mb-4">
                    <button onclick="window.print()" class="as_btn as_btn_outline"><i class="fas fa-print me-2"></i> Print PDF</button>
                </div>

                <!-- Hero Section -->
                <div class="hero-card">
                    <h2 class="fw-bold mb-4"><?php echo strtoupper($result['info']['name']); ?>'s Report</h2>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="num-badge-lg"><?php echo $result['pythagorean']['life_path']['data']['data']['life_path_number']['number'] ?? '?'; ?></div>
                            <h5 class="fw-bold">Life Path</h5>
                        </div>
                        <div class="col-md-4">
                            <div class="num-badge-lg"><?php echo $result['pythagorean']['destiny']['data']['data']['destiny_number']['number'] ?? '?'; ?></div>
                            <h5 class="fw-bold">Destiny</h5>
                        </div>
                        <div class="col-md-4">
                            <div class="num-badge-lg"><?php echo $result['pythagorean']['soul_urge']['data']['data']['soul_urge_number']['number'] ?? '?'; ?></div>
                            <h5 class="fw-bold">Soul Urge</h5>
                        </div>
                    </div>
                </div>

                <!-- Pythagorean Section -->
                <div class="section-card">
                    <h3 class="num-title">Core Pythagorean Numbers</h3>
                    <div class="info-grid mb-5">
                        <div class="info-box">
                            <span class="label">Birthday</span>
                            <span class="value"><?php echo $result['pythagorean']['birthday']['data']['data']['birthday_number']['number'] ?? 'N/A'; ?></span>
                        </div>
                        <div class="info-box">
                            <span class="label">Personality</span>
                            <span class="value"><?php echo $result['pythagorean']['personality']['data']['data']['personality_number']['number'] ?? 'N/A'; ?></span>
                        </div>
                        <div class="info-box">
                            <span class="label">Maturity</span>
                            <span class="value"><?php echo $result['pythagorean']['maturity']['data']['data']['maturity_number']['number'] ?? 'N/A'; ?></span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold text-primary">Life Path Interpretation</h5>
                        <p class="lead text-dark"><?php echo $result['pythagorean']['life_path']['data']['data']['life_path_number']['description'] ?? ''; ?></p>
                    </div>
                    <hr>
                    <div class="mb-4">
                        <h5 class="fw-bold text-primary">Destiny Interpretation</h5>
                        <p class="text-dark"><?php echo $result['pythagorean']['destiny']['data']['data']['destiny_number']['description'] ?? ''; ?></p>
                    </div>
                </div>

                <!-- Name Analysis -->
                <div class="section-card bg-dark text-white">
                    <h3 class="num-title text-white border-gold">Name Energy Chart</h3>
                    <p class="small text-muted mb-4">How your name vibrates in the universe:</p>
                    
                    <?php if(isset($result['pythagorean']['destiny']['data']['data']['name_chart'])): 
                        $chart = $result['pythagorean']['destiny']['data']['data']['name_chart'];
                    ?>
                        <div class="name-chart">
                            <?php foreach($chart['first_name'] as $c): ?>
                                <div class="name-letter">
                                    <span class="char"><?php echo $c['character']; ?></span>
                                    <span class="val"><?php echo $c['number']; ?></span>
                                </div>
                            <?php endforeach; ?>
                            <div style="width:100%; height:10px;"></div>
                            <?php foreach($chart['last_name'] as $c): ?>
                                <div class="name-letter" style="border-color: var(--num-gold);">
                                    <span class="char"><?php echo $c['character']; ?></span>
                                    <span class="val" style="color: var(--num-gold);"><?php echo $c['number']; ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="row">
                    <!-- Chaldean System -->
                    <div class="col-md-6 mb-4">
                        <div class="section-card h-100">
                            <h3 class="num-title">Chaldean System</h3>
                            <div class="d-flex justify-content-between mb-3 p-3 bg-light rounded-3">
                                <span class="fw-bold">Chaldean Birth No:</span>
                                <span class="badge bg-primary fs-6"><?php echo $result['chaldean']['birth']['data']['data']['birth_number']['number'] ?? 'N/A'; ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-4 p-3 bg-light rounded-3">
                                <span class="fw-bold">Chaldean Life Path:</span>
                                <span class="badge bg-primary fs-6"><?php echo $result['chaldean']['life_path']['data']['data']['life_path_number']['number'] ?? 'N/A'; ?></span>
                            </div>
                            <p class="small text-muted">Chaldean numerology is often considered more mystical and ancient, focusing on the vibration of each letter.</p>
                        </div>
                    </div>

                    <!-- Future Cycles -->
                    <div class="col-md-6 mb-4">
                        <div class="section-card h-100">
                            <h3 class="num-title">Future Cycles (<?php echo date('Y'); ?>)</h3>
                            <div class="row">
                                <div class="col-6">
                                    <div class="cycle-card text-center">
                                        <span class="small d-block text-uppercase fw-bold text-muted">Year No.</span>
                                        <span class="display-6 fw-bold text-primary"><?php echo $result['cycles']['personal_year']['data']['data']['personal_year_number']['number'] ?? '?'; ?></span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="cycle-card text-center" style="border-top-color: var(--num-orange);">
                                        <span class="small d-block text-uppercase fw-bold text-muted"><?php echo date('M'); ?> No.</span>
                                        <span class="display-6 fw-bold text-orange" style="color: var(--num-orange);"><?php echo $result['cycles']['personal_month']['data']['data']['personal_month_number']['number'] ?? '?'; ?></span>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-4 small">These numbers indicate the general energy you will experience during this specific time period.</p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5 no-print">
                    <a href="numerology.php" class="as_btn as_btn_outline">Calculate New Report</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
