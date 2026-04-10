<?php 
require_once 'config.php';
$page_title = "Gemstone Consultation - Acharya Rajeev Kaushik";
$current_page = "services";
include 'header.php'; 
?>

<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Gemstone Consultation</h1> 
                <ul class="breadcrumb"> 
                    <li><a href="index.php">Home</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li>Gemstone Guidance</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Gemstone Content: Elegant & Pure Design -->
<section class="as_gemstone_details as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row as_verticle_center">
            <div class="col-lg-6 col-md-12">
                <div class="as_gemstone_img text-center">
                    <img src="assets/images/service_img1.jpg" alt="Gemstone Consultation" class="img-responsive" style="border-radius: 50%; border: 15px solid #fff; box-shadow: 0 0 40px rgba(0,0,0,0.1);">
                    <div style="position: absolute; top: 10%; right: 10%; background: #fff; padding: 15px; border-radius: 50%; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <i class="fas fa-gem" style="color: #f4a636; font-size: 30px;"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="as_gemstone_content" style="padding-left: 30px;">
                    <h2 class="as_heading">Harness the Power of Authentic Gemstones</h2>
                    <p class="as_font16 as_padderTop20">Wearing the wrong gemstone can be more harmful than wearing none. Acharya Rajeev Kaushik provides precise recommendations based on your unique birth chart (Lagna, Rashi, and Dasha) to ensure the stone enhances your luck, health, and prosperity.</p>
                    
                    <ul class="as_gem_list as_padderTop20" style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 12px; font-weight: 500;"><i class="fas fa-certificate" style="color:#f4a636; margin-right: 10px;"></i> Identification of your Life-changing Gemstone (Bhaagyaratna).</li>
                        <li style="margin-bottom: 12px; font-weight: 500;"><i class="fas fa-certificate" style="color:#f4a636; margin-right: 10px;"></i> Proper Weight (Ratti) & Purity Suggestion.</li>
                        <li style="margin-bottom: 12px; font-weight: 500;"><i class="fas fa-certificate" style="color:#f4a636; margin-right: 10px;"></i> Correct Ritual (Vidhi) for wearing the stone.</li>
                        <li style="margin-bottom: 12px; font-weight: 500;"><i class="fas fa-certificate" style="color:#f4a636; margin-right: 10px;"></i> Finger & Metal recommendation.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section: Simplified Cards -->
<section class="as_padderTop40 as_padderBottom80 text-center">
    <div class="container">
        <h2 class="as_heading">Ready for a Personalized Consultation?</h2>
        <p class="as_font16 as_padderBottom30">Connect with Acharya Rajeev Kaushik to get deep insights into your birth chart and find effective remedies.</p>
        <a href="appointment.php" class="as_btn">Book Your Consultation Now</a>
    </div>
</section>

<?php include 'footer.php'; ?>
