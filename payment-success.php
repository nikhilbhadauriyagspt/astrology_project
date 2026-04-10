<?php
require_once 'config.php';
use App\Database;

$order_id = $_GET['orderID'] ?? null;
$lead_id = $_GET['id'] ?? null;

if (!$lead_id) {
    die("Invalid request.");
}

$db = Database::getInstance();
// Update payment status as 'paid' and store PayPal order ID
$stmt = $db->prepare("UPDATE leads SET payment_status = 'paid', stripe_session_id = ? WHERE id = ?");
$stmt->execute([$order_id, $lead_id]);

// Fetch lead details
$stmt = $db->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$lead_id]);
$lead = $stmt->fetch();

include 'header.php';
?>

<section class="as_breadcrum_wrapper">
    <div class="container text-center">
        <h1 class="text-white">Payment Successful</h1>
    </div>
</section>

<section class="as_padderTop80 as_padderBottom80">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-5 shadow-lg border-0 rounded-4">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    <h2 class="mb-3">Thank You, <?php echo htmlspecialchars($lead['full_name']); ?>!</h2>
                    <p class="as_font16 mb-5">Your payment of <strong>INR 199.00</strong> was successful. Your Premium Kundli Report is now ready.</p>
                    
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="p-4 border rounded-4 bg-light">
                                <i class="fas fa-file-pdf fa-2x text-danger mb-2"></i>
                                <h5>Download PDF</h5>
                                <p class="small text-muted">A complete 40+ page detailed report.</p>
                                <a href="generate-pdf.php?id=<?php echo $lead_id; ?>" class="as_btn">Download Now</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 border rounded-4 bg-light">
                                <i class="fas fa-eye fa-2x text-primary mb-2"></i>
                                <h5>View Online</h5>
                                <p class="small text-muted">View your interactive report online.</p>
                                <a href="free-kundli.php?view_paid=<?php echo $lead_id; ?>" class="as_btn">View Report</a>
                            </div>
                        </div>
                    </div>
                    
                    <a href="index.php" class="text-muted">Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
