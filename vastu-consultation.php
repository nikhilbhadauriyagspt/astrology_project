<?php 
require_once 'config.php';
$page_title = "Vastu Consultation - Acharya Rajeev Kaushik";
$current_page = "services";
include 'header.php'; 
?>

<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Vastu Consultation</h1> 
                <ul class="breadcrumb"> 
                    <li><a href="index.php">Home</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li>Vastu Guidance</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Vastu Section: Focus on Harmony & Energy -->
<section class="as_vastu_details as_padderTop80 as_padderBottom80" style="background: #fdfdfd;">
    <div class="container">
        <div class="row as_verticle_center">
            <div class="col-lg-6 col-md-12">
                <div class="as_vastu_img">
                    <img src="assets/images/about.jpg" alt="Vastu Consultation" class="img-responsive" style="border-radius: 50px 0 50px 0; border: 15px solid #fdf7f0;">
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="as_vastu_content" style="padding-left: 20px;">
                    <h2 class="as_heading">Astro-Vastu: Harmonize Your Space with Your Stars</h2>
                    <p class="as_font16 as_padderTop20">Every building has its own energy, but did you know that the same house can affect two different people differently? Acharya Rajeev Kaushik combines traditional Vastu Shastra with your Birth Chart to provide personalized <strong>Astro-Vastu</strong> solutions.</p>
                    
                    <div class="row as_padderTop30">
                        <div class="col-sm-6 mb-4">
                            <div style="background:#fff; padding:20px; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.05);">
                                <i class="fas fa-home" style="color:#f4a636; font-size:24px;"></i>
                                <h4 style="margin:10px 0;">Residential</h4>
                                <p class="small">Balanced energy for family peace and health.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-4">
                            <div style="background:#fff; padding:20px; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.05);">
                                <i class="fas fa-building" style="color:#f4a636; font-size:24px;"></i>
                                <h4 style="margin:10px 0;">Commercial</h4>
                                <p class="small">Maximize profits and employee productivity.</p>
                            </div>
                        </div>
                    </div>
                    
                    <p class="as_font16" style="border-left: 4px solid #f4a636; padding-left: 20px;">"We specialize in <strong>No-Demolition</strong> Vastu remedies, using colors, metals, and directional adjustments."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Beautiful Call to Action for Vastu -->
<section class="as_padderTop80 as_padderBottom80 text-center" style="background: #f4a636; color: #fff;">
    <div class="container">
        <h2 class="as_heading" style="color: #fff;">Ready to Harmonize Your Space?</h2>
        <p class="as_font16 as_padderBottom30" style="color: #fff; opacity: 0.9;">Connect with Acharya Rajeev Kaushik for a personalized Vastu consultation. Whether it's online or on-site, get effective no-demolition remedies.</p>
        <a href="appointment.php" class="as_btn" style="background: #fff; color: #f4a636;">Book Your Consultation Now</a>
    </div>
</section>

<?php include 'footer.php'; ?>
