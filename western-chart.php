<?php
require_once 'config.php';
use App\Services\AstrologyService;

$astroService = new AstrologyService();
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $tob = $_POST['tob'] ?? '';
    $place = $_POST['place'] ?? '';
    $lat = $_POST['lat'] ?? 28.6139;
    $lng = $_POST['lng'] ?? 77.2090;

    $db = \App\Database::getInstance();
    $stmt = $db->prepare("INSERT INTO leads (full_name, dob, tob, birth_place, calculation_type) VALUES (?, ?, ?, ?, 'western_natal')");
    $stmt->execute([$name, $dob, $tob, $place]);

    $datetime = $dob . 'T' . $tob . ':00+05:30';
    $result = $astroService->getWesternChart($lat, $lng, $datetime);
}

$page_title = "Western Natal Chart - Acharya Rajeev Kaushik";
$current_page = "free_services";
include 'header.php';
?>

<section class="as_breadcrum_wrapper">
    <div class="container text-center">
        <h1>Western Natal Chart</h1>
        <p>A modern approach to your birth chart using the Placidus house system.</p>
    </div>
</section>

<section class="as_western_wrapper as_padderTop80 as_padderBottom80 bg-light">
    <div class="container">
        <?php if (!$result): ?>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card p-5 border-0 shadow-sm rounded">
                        <h3 class="mb-4 text-center">Generate Western Chart</h3>
                        <form method="POST">
                            <div class="mb-3"><label>Full Name</label><input type="text" name="name" class="form-control" required></div>
                            <div class="row">
                                <div class="col-md-6 mb-3"><label>Date of Birth</label><input type="date" name="dob" class="form-control" required></div>
                                <div class="col-md-6 mb-3"><label>Time of Birth</label><input type="time" name="tob" class="form-control" required></div>
                            </div>
                            <div class="mb-4"><label>Birth Place</label><input type="text" name="place" class="form-control" required></div>
                            <button type="submit" class="as_btn w-100">View Western Analysis</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-12">
                    <div class="as_result_card p-5 bg-white shadow-sm rounded">
                        <?php if ($result['status'] === 'success'): 
                            $data = $result['data']['data'];
                        ?>
                            <div class="row align-items-center">
                                <div class="col-lg-6 text-center">
                                    <h4 class="mb-4">Your Natal Wheel</h4>
                                    <?php echo $data['chart']; // The API returns SVG for western chart too ?>
                                </div>
                                <div class="col-lg-6">
                                    <h4 class="mb-4">Western Planetary Aspects</h4>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped">
                                            <thead><tr><th>Planet</th><th>Sign</th><th>Degree</th><th>House</th></tr></thead>
                                            <tbody>
                                                <?php foreach($data['aspects'] as $aspect): ?>
                                                    <tr>
                                                        <td><?php echo $aspect['planet_one']; ?></td>
                                                        <td><?php echo $aspect['aspect']; ?></td>
                                                        <td><?php echo $aspect['planet_two']; ?></td>
                                                        <td>--</td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="alert alert-info mt-4">
                                        Western astrology focuses on psychological profiles and internal motivations.
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger"><?php echo $result['message']; ?></div>
                        <?php endif; ?>
                        <div class="text-center mt-5"><a href="western-chart.php" class="btn btn-outline-secondary">Check Another Chart</a></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
