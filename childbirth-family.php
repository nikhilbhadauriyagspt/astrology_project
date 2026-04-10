<?php 
require_once "config.php";
$page_title = "Childbirth & Family Consultation - Acharya Rajeev Kaushik";
$current_page = "services";
include 'header.php'; 
?>

<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Childbirth & Family</h1> 
                <ul class="breadcrumb"> 
                    <li><a href="index.php">Home</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li>Family Guidance</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Family Content: Traditional & Trustworthy -->
<section class="as_family_service as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h2 class="as_heading">Ensure Peace and Prosperity for Your Legacy</h2>
                <p class="as_font16 as_padderTop20 as_padderBottom50">Family is the foundation of a happy life. Acharya Rajeev Kaushik offers spiritual and astrological guidance for childbirth delays, family disputes, and maintaining emotional bonds between generations.</p>
            </div>
            
            <div class="col-lg-6 col-md-6">
                <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px;">
                    <div style="display: flex; align-items: center; margin-bottom: 20px;">
                        <i class="fas fa-baby" style="color: #f4a636; font-size: 30px; margin-right: 20px;"></i>
                        <h3 class="as_subheading" style="margin: 0;">Childbirth Guidance</h3>
                    </div>
                    <p>Analysis of the 5th house (Santan Bhava) and Jupiter (Putrakaraka) to understand delays and suggest Vedic remedies for healthy progeny.</p>
                    <a href="appointment.php" class="as_btn as_padderTop10" style="margin-top: 20px;">Book Consultation</a>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px;">
                    <div style="display: flex; align-items: center; margin-bottom: 20px;">
                        <i class="fas fa-users-cog" style="color: #f4a636; font-size: 30px; margin-right: 20px;"></i>
                        <h3 class="as_subheading" style="margin: 0;">Family Harmony</h3>
                    </div>
                    <p>Resolving property disputes, parent-child conflicts, and ensuring a peaceful home environment through planetary alignment.</p>
                    <a href="appointment.php" class="as_btn as_padderTop10" style="margin-top: 20px;">Book Consultation</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing for Family -->
<section class="as_padderTop40 as_padderBottom80 text-center">
    <div class="container">
        <h2 class="as_heading">Ready for a Personalized Consultation?</h2>
        <p class="as_font16 as_padderBottom30">Connect with Acharya Rajeev Kaushik to get deep insights into your birth chart and find effective remedies.</p>
        <a href="appointment.php" class="as_btn">Book Your Consultation Now</a>
    </div>
</section>

<?php include 'footer.php'; ?>
