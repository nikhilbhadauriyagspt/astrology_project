<?php
require_once 'config.php';
use App\Services\AstrologyService;

$sign = $_GET['sign'] ?? 'aries';
$astroService = new AstrologyService();
$today = date('Y-m-d\TH:i:sP');

$prediction = $astroService->getDailyHoroscope($sign, $today);

$page_title = ucfirst($sign) . " Daily Horoscope - " . date('d M, Y');
$current_page = "horoscope";
include 'header.php';
?>

<section class="as_breadcrum_wrapper">
    <div class="container text-center">
        <h1><?php echo ucfirst($sign); ?> Daily Horoscope</h1>
        <p class="lead text-white"><?php echo date('l, d F Y'); ?></p>
    </div>
</section>

<section class="as_horoscope_details as_padderTop80 as_padderBottom80 bg-light">
    <div class="container">
        <?php if ($prediction['status'] === 'success'): 
            $resData = $prediction['data']['data'] ?? [];
            $daily = $resData['daily_predictions'][0] ?? null;
            $signInfo = $daily['sign_info'] ?? null;
        ?>
            <div class="row">
                <div class="col-lg-8">
                    <!-- 1. Sign Quick Info -->
                    <?php if($signInfo): ?>
                    <div class="as_sign_meta p-4 bg-white shadow-sm rounded mb-4 d-flex justify-content-around text-center">
                        <div>
                            <span class="text-muted small d-block">Ruling Planet</span>
                            <strong class="text-primary"><?php echo $daily['sign']['lord']['name']; ?></strong>
                        </div>
                        <div class="border-start border-end px-4">
                            <span class="text-muted small d-block">Element</span>
                            <strong><?php echo $signInfo['triplicity']; ?></strong>
                        </div>
                        <div>
                            <span class="text-muted small d-block">Modality</span>
                            <strong><?php echo $signInfo['quadruplicity']; ?></strong>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- 2. Main Predictions Loop -->
                    <?php if (isset($daily['predictions'])): ?>
                        <?php foreach($daily['predictions'] as $item): ?>
                            <div class="card border-0 shadow-sm mb-4 rounded-3 overflow-hidden">
                                <div class="card-header bg-white border-0 pt-4 px-4">
                                    <h3 class="h4 text-primary mb-0">
                                        <?php 
                                            $icon = 'fa-star';
                                            if($item['type'] == 'Love') $icon = 'fa-heart';
                                            if($item['type'] == 'Career') $icon = 'fa-briefcase';
                                            if($item['type'] == 'Health') $icon = 'fa-medkit';
                                        ?>
                                        <i class="fas <?php echo $icon; ?> me-2"></i> <?php echo $item['type']; ?> Prediction
                                    </h3>
                                </div>
                                <div class="card-body p-4">
                                    <p class="as_prediction_text"><?php echo $item['prediction']; ?></p>
                                    
                                    <div class="row mt-4">
                                        <div class="col-md-4 mb-3">
                                            <div class="p-3 bg-light rounded text-center h-100">
                                                <span class="d-block small text-muted mb-1">Seek</span>
                                                <small class="fw-bold"><?php echo $item['seek']; ?></small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="p-3 bg-light rounded text-center h-100">
                                                <span class="d-block small text-muted mb-1">Challenge</span>
                                                <small class="fw-bold text-danger"><?php echo $item['challenge']; ?></small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="p-3 bg-light rounded text-center h-100">
                                                <span class="d-block small text-muted mb-1">Insight</span>
                                                <small class="fw-bold text-success"><?php echo $item['insight']; ?></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- 3. Celestial Aspects -->
                    <?php if (!empty($daily['aspects'])): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h4 class="text-dark border-bottom pb-2 mb-3">Celestial Influences</h4>
                            <div class="row">
                                <?php foreach($daily['aspects'] as $aspect): 
                                    // Handle nested structure safely
                                    $p1 = is_array($aspect['planet_one']) ? ($aspect['planet_one']['name'] ?? 'Planet') : $aspect['planet_one'];
                                    $p2 = isset($aspect['planet_two']) ? (is_array($aspect['planet_two']) ? ($aspect['planet_two']['name'] ?? 'Planet') : $aspect['planet_two']) : 
                                         (isset($aspect['planet_Two']) ? (is_array($aspect['planet_Two']) ? ($aspect['planet_Two']['name'] ?? 'Planet') : $aspect['planet_Two']) : 'Planet');
                                    $asp = is_array($aspect['aspect']) ? ($aspect['aspect']['name'] ?? 'Aspect') : $aspect['aspect'];
                                ?>
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex align-items-center p-2 border-bottom border-light">
                                            <i class="fas fa-dot-circle text-warning me-2"></i>
                                            <span><strong><?php echo $p1; ?></strong> <?php echo $asp; ?> <strong><?php echo $p2; ?></strong></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="col-lg-4">
                    <!-- 4. Transits Sidebar -->
                    <div class="as_sidebar bg-white p-4 shadow-sm rounded mb-4">
                        <h4 class="mb-3 border-bottom pb-2">Current Transits</h4>
                        <div class="as_transit_list">
                            <?php if(!empty($daily['transits'])): ?>
                                <?php foreach($daily['transits'] as $transit): ?>
                                    <div class="d-flex justify-content-between py-2 border-bottom border-light small">
                                        <span><i class="fas fa-moon me-2 text-primary"></i> <?php echo $transit['name']; ?></span>
                                        <span class="text-muted">in <?php echo $transit['zodiac']['name']; ?> (H<?php echo $transit['house_number']; ?>)</span>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 5. Sign Navigation -->
                    <div class="as_sidebar bg-dark text-white p-4 shadow-sm rounded">
                        <h4 class="mb-4 text-white">All Zodiac Signs</h4>
                        <div class="row g-2">
                            <?php foreach($astroService->getZodiacSigns() as $zSign): ?>
                                <div class="col-6">
                                    <a href="horoscope-details.php?sign=<?php echo $zSign; ?>" class="btn btn-sm btn-outline-light w-100 <?php echo ($sign == $zSign) ? 'active' : ''; ?>">
                                        <?php echo ucfirst($zSign); ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mt-4 p-4 rounded text-center shadow-sm" style="background: linear-gradient(45deg, #f37335, #fdc830); color: #fff;">
                        <h5>Detailed Personal Consultation</h5>
                        <p class="small">Get deep insights into your destiny from Acharya Rajeev Kaushik.</p>
                        <a href="appointment.php" class="btn btn-light btn-sm fw-bold">Book Now</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center">
                <h3>Prediction Temporarily Unavailable</h3>
                <p>We are unable to fetch today's data. Please try again after some time.</p>
                <?php if (isset($prediction['message'])): ?>
                    <hr><small>Reason: <?php echo $prediction['message']; ?></small>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>

