<?php
require_once 'config.php';
$page_title = "Talk to Astrologer - Acharya Rajeev Kaushik";
$current_page = "services";
include 'header.php';
?>

<!-- Breadcrumb Section -->
<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Talk to Astrologer</h1>
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li>Talk to Astrologer</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Service Hero Section -->
<section class="as_service_details as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="as_service_single_img">
                    <img src="assets/images/service_img1.jpg" alt="Talk to Astrologer" class="img-responsive" style="border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.1);">
                    <div class="as_experience_badge" style="position: absolute; bottom: -20px; right: 20px; background: #f4a636; color: #fff; padding: 20px; border-radius: 15px; text-align: center;">
                        <h2 style="margin:0; color:#fff;">25+</h2>
                        <p style="margin:0;">Years Experience</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="as_service_content_box" style="padding-left: 30px;">
                    <h2 class="as_heading">Personalized Guidance from Acharya Rajeev Kaushik</h2>
                    <p class="as_font16 as_padderTop20">Get direct access to one of India's most respected Vedic Astrologers. Acharya Rajeev Kaushik, a certified <strong>Jyotish Visharad</strong>, offers a compassionate and analytical approach to solving your life's most complex questions.</p>

                    <div class="as_highlight_box" style="background: #fdf7f0; border-left: 5px solid #f4a636; padding: 20px; margin: 30px 0;">
                        <h4 class="as_subheading" style="margin-bottom:10px;">Why talk to us?</h4>
                        <p class="as_margin0">We don't just predict the future; we provide a roadmap for a better life using traditional Vedic wisdom and practical remedies.</p>
                    </div>

                    <ul class="as_list_with_icons" style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 15px;"><i class="fas fa-check-circle" style="color: #f4a636; margin-right: 10px;"></i> 100% Privacy & Confidentiality Guaranteed.</li>
                        <li style="margin-bottom: 15px;"><i class="fas fa-check-circle" style="color: #f4a636; margin-right: 10px;"></i> Detailed Birth Chart (Lagna & D9) Analysis.</li>
                        <li style="margin-bottom: 15px;"><i class="fas fa-check-circle" style="color: #f4a636; margin-right: 10px;"></i> Simple, Non-Expensive & Effective Remedies.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section - Industry Level Cards -->
<section class="as_padderTop40 as_padderBottom80 text-center">
    <div class="container">
        <h2 class="as_heading">Ready for a Personalized Consultation?</h2>
        <p class="as_font16 as_padderBottom30">Connect with Acharya Rajeev Kaushik to get deep insights into your birth chart and find effective remedies.</p>
        <a href="appointment.php" class="as_btn">Book Your Consultation Now</a>
    </div>
</section>

<!-- FAQ Section -->
<section class="as_faq_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading">Frequently Asked Questions</h1>
            </div>
            <div class="col-lg-8 col-lg-offset-2">
                <div class="panel-group as_accordion" id="accordion">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse1" aria-expanded="true">What information do I need to provide?</a>
                            </h4>
                        </div>
                        <div id="collapse1" class="panel-collapse collapse in">
                            <div class="panel-body">
                                You need to provide your Date of Birth, Time of Birth, and Place of Birth. These details are essential for generating an accurate Vedic Horoscope (Kundli).
                            </div>
                        </div>
                    </div>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse2" class="collapsed">How will the consultation take place?</a>
                            </h4>
                        </div>
                        <div id="collapse2" class="panel-collapse collapse">
                            <div class="panel-body">
                                Once you book an appointment, you will receive a call from our team to schedule the time. The consultation is usually conducted over a Voice Call or Video Call (WhatsApp/Zoom) as per your preference.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
