<?php
require_once 'config.php';

$lead_id = $_GET['id'] ?? null;
if (!$lead_id) {
    die("Invalid Request");
}

$db = \App\Database::getInstance();
$stmt = $db->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$lead_id]);
$lead = $stmt->fetch();

if (!$lead) {
    die("Lead not found");
}

$client_id = PAYPAL_CLIENT_ID;
$paypal_currency = PAYPAL_CURRENCY; // Will be USD
$display_currency = DISPLAY_CURRENCY; // Will be INR
$display_amount = 199.00; // The amount shown to user
$paypal_amount = 2.40; // Approx equivalent in USD (199 / 83)
?>

<?php include 'header.php'; ?>

<section class="as_breadcrum_wrapper">
    <div class="container text-center">
        <h1 class="text-white">Secure Payment</h1>
    </div>
</section>

<section class="as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card p-5 shadow-lg border-0 rounded-4">
                    <div class="mb-4">
                        <i class="fab fa-paypal fa-4x" style="color: #003087;"></i>
                    </div>
                    <h4>Premium Kundli Report</h4>
                    <p class="text-muted">For: <?php echo htmlspecialchars($lead['full_name']); ?></p>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span>Report Amount:</span>
                        <strong class="h4"><?php echo $display_currency; ?> <?php echo number_format($display_amount, 2); ?></strong>
                    </div>
                    
                    <!-- PayPal Button Container -->
                    <div id="paypal-button-container"></div>
                    
                    <p class="small text-muted mt-4">Safe and secure payment gateway powered by PayPal. (Equivalent USD amount will be charged: $<?php echo $paypal_amount; ?>)</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PayPal SDK using USD for technical transaction -->
<script src="https://www.paypal.com/sdk/js?client-id=<?php echo $client_id; ?>&currency=<?php echo $paypal_currency; ?>"></script>

<script>
    if (typeof paypal !== 'undefined') {
        paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '<?php echo $paypal_amount; ?>'
                        },
                        description: 'Premium Kundli Report for <?php echo addslashes($lead['full_name']); ?>'
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    // Redirect to success page
                    window.location.href = 'payment-success.php?id=<?php echo $lead_id; ?>&orderID=' + data.orderID;
                });
            },
            onError: function(err) {
                console.error('PayPal Error:', err);
                alert('Something went wrong with the payment. Please try again.');
            }
        }).render('#paypal-button-container');
    } else {
        document.getElementById('paypal-button-container').innerHTML = '<p class="text-danger">Failed to load PayPal SDK. Please check your internet connection or Client ID.</p>';
    }
</script>

<?php include 'footer.php'; ?>
