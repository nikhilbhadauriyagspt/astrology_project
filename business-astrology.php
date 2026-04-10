<?php 
require_once "config.php";
$page_title = "Business Astrology - Acharya Rajeev Kaushik";
$current_page = "services";
include 'header.php'; 
?>

<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Business Astrology</h1> 
                <ul class="breadcrumb"> 
                    <li><a href="index.php">Home</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li>Business Success</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Business Content: Corporate & Strategic Design -->
<section class="as_business_details as_padderTop80 as_padderBottom80" style="background: #17384e; color: #fff;">
    <div class="container">
        <div class="row as_verticle_center">
            <div class="col-lg-5 col-md-12">
                <div class="as_business_img">
                    <img src="assets/images/blog_single4.jpg" alt="Business Growth" class="img-responsive" style="border-radius: 20px; box-shadow: 0 0 50px rgba(244,166,54,0.3);">
                </div>
            </div>
            <div class="col-lg-7 col-md-12">
                <div class="as_business_content" style="padding-left: 40px;">
                    <h2 class="as_heading" style="color: #fff;">Strategize Your Business with Celestial Insights</h2>
                    <p class="as_font16 as_padderTop20" style="color: #ccc;">In the competitive world of business, timing and strategy are everything. Acharya Rajeev Kaushik provides corporate astrology consultations to help you choose the right niche, partners, and expansion periods.</p>
                    
                    <div class="row as_padderTop30">
                        <div class="col-sm-6">
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 15px;"><i class="fas fa-chart-line" style="color:#f4a636; margin-right: 10px;"></i> Profit Maximization</li>
                                <li style="margin-bottom: 15px;"><i class="fas fa-users" style="color:#f4a636; margin-right: 10px;"></i> Partner Compatibility</li>
                            </ul>
                        </div>
                        <div class="col-sm-6">
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 15px;"><i class="fas fa-signature" style="color:#f4a636; margin-right: 10px;"></i> Brand Name Alignment</li>
                                <li style="margin-bottom: 15px;"><i class="fas fa-calendar-alt" style="color:#f4a636; margin-right: 10px;"></i> Expansion Timing</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Business Pricing: Modern Vertical Layout -->
<section class="as_padderTop40 as_padderBottom80 text-center">
    <div class="container">
        <h2 class="as_heading">Ready for a Personalized Consultation?</h2>
        <p class="as_font16 as_padderBottom30">Connect with Acharya Rajeev Kaushik to get deep insights into your birth chart and find effective remedies.</p>
        <a href="appointment.php" class="as_btn">Book Your Consultation Now</a>
    </div>
</section>

<?php include 'footer.php'; ?>
