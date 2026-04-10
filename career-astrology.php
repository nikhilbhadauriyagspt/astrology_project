<?php 
require_once "config.php";
$page_title = "Career Astrology - Acharya Rajeev Kaushik";
$current_page = "services";
include 'header.php'; 
?>

<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Career Astrology</h1> 
                <ul class="breadcrumb"> 
                    <li><a href="index.php">Home</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li>Career Guidance</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Career Hero: Modern Professional Look -->
<section class="as_career_service as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-md-12">
                <div class="as_career_content">
                    <h2 class="as_heading">Unlock Your Professional Potential</h2>
                    <p class="as_font16 as_padderTop20">Are you facing stagnation in your current job? Or confused about which career path to choose? Acharya Rajeev Kaushik specializes in 10th House analysis and planetary transits that influence your professional success.</p>
                    
                    <div class="as_career_steps as_padderTop30">
                        <div class="as_step_item d-flex" style="display: flex; align-items: flex-start; margin-bottom: 30px;">
                            <div class="as_step_num" style="min-width: 50px; height: 50px; background: #f4a636; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: bold; margin-right: 20px;">1</div>
                            <div class="as_step_text">
                                <h4 class="as_subheading" style="font-size: 18px; margin-bottom: 5px;">Right Profession Selection</h4>
                                <p>Identify if you are built for a creative job, technical role, or public service based on your planetary strengths.</p>
                            </div>
                        </div>
                        <div class="as_step_item d-flex" style="display: flex; align-items: flex-start; margin-bottom: 30px;">
                            <div class="as_step_num" style="min-width: 50px; height: 50px; background: #f4a636; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: bold; margin-right: 20px;">2</div>
                            <div class="as_step_text">
                                <h4 class="as_subheading" style="font-size: 18px; margin-bottom: 5px;">Promotion & Growth Timing</h4>
                                <p>Find out the most auspicious periods (Dashas) for switching jobs or asking for that well-deserved promotion.</p>
                            </div>
                        </div>
                        <div class="as_step_item d-flex" style="display: flex; align-items: flex-start;">
                            <div class="as_step_num" style="min-width: 50px; height: 50px; background: #f4a636; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: bold; margin-right: 20px;">3</div>
                            <div class="as_step_text">
                                <h4 class="as_subheading" style="font-size: 18px; margin-bottom: 5px;">Overcoming Obstacles</h4>
                                <p>Vedic remedies to neutralize workplace politics, negative boss relations, or sudden job losses.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-12">
                <div class="as_career_img_box" style="position: relative; padding: 20px;">
                    <img src="assets/images/blog_single3.jpg" alt="Career Success" class="img-responsive" style="border-radius: 30px; position: relative; z-index: 1;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: #f4a636; border-radius: 30px; transform: rotate(5deg); z-index: 0; opacity: 0.1;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section: Success Focused -->
<section class="as_padderTop40 as_padderBottom80 text-center">
    <div class="container">
        <h2 class="as_heading">Ready for a Personalized Consultation?</h2>
        <p class="as_font16 as_padderBottom30">Connect with Acharya Rajeev Kaushik to get deep insights into your birth chart and find effective remedies.</p>
        <a href="appointment.php" class="as_btn">Book Your Consultation Now</a>
    </div>
</section>

<?php include 'footer.php'; ?>
