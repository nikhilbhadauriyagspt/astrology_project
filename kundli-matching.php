<?php
require_once "config.php";
$page_title = "Kundli Matching - Acharya Rajeev Kaushik";
$current_page = "services";
include 'header.php';
?>

<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Kundli Matching</h1>
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li>Match Making</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="as_kundli_matching as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row as_verticle_center">
            <div class="col-lg-6">
                <div class="as_service_content">
                    <h2 class="as_heading">Ensure a Happy Married Life</h2>
                    <p class="as_font16 as_padderTop20">Horoscope matching is not just about the 36 Gunas. Acharya Rajeev Kaushik performs a deep analysis of <strong>Manglik Dosha, Nadi Dosha, and Bhakoot Dosha</strong> to ensure physical, mental, and financial compatibility between the couple.</p>

                    <div class="as_matching_features as_padderTop30">
                        <div style="margin-bottom: 20px; display: flex; align-items: center;">
                            <div style="background: #fdf7f0; color: #f4a636; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;"><i class="fas fa-check"></i></div>
                            <h4 style="margin: 0; font-size: 18px;">Detailed Guna Milan </h4>
                        </div>
                        <div style="margin-bottom: 20px; display: flex; align-items: center;">
                            <div style="background: #fdf7f0; color: #f4a636; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;"><i class="fas fa-check"></i></div>
                            <h4 style="margin: 0; font-size: 18px;">Manglik Dosh & Cancellation Check</h4>
                        </div>
                        <div style="margin-bottom: 20px; display: flex; align-items: center;">
                            <div style="background: #fdf7f0; color: #f4a636; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;"><i class="fas fa-check"></i></div>
                            <h4 style="margin: 0; font-size: 18px;">Progeny & Health Compatibility</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div style="position: relative; display: inline-block;">
                    <img src="assets/images/service_img1.jpg" alt="Kundli Matching" class="img-responsive" style="border-radius: 200px 200px 0 0; border: 5px solid #f4a636; padding: 10px;">
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
                        <i class="fas fa-heart" style="color: #f4a636; font-size: 40px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Cards for Matching -->
<section class="as_padderTop40 as_padderBottom80 text-center">
    <div class="container">
        <h2 class="as_heading">Ready for a Personalized Consultation?</h2>
        <p class="as_font16 as_padderBottom30">Connect with Acharya Rajeev Kaushik to get deep insights into your birth chart and find effective remedies.</p>
        <a href="appointment.php" class="as_btn">Book Your Consultation Now</a>
    </div>
</section>

<?php include 'footer.php'; ?>