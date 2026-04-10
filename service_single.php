<?php 
require_once 'config.php';
$page_title = "Acharya Rajeev Kaushik - Professional Service";
$current_page = "service_single";
$page_class = "as_blogsingle_page";
include 'header.php'; 

// Example logic to handle dynamic title (can be enhanced later with a database)
$service_name = $_GET['s'] ?? 'Astrology Consultation';
?>
<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1><?php echo htmlspecialchars($service_name); ?></h1> 
                <ul class="breadcrumb"> 
                    <li><a href="index.php">Home</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li><?php echo htmlspecialchars($service_name); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="as_blog_wrapper as_padderBottom90 as_padderTop80">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
                <div class="as_shop_sidebar">
                    <div class="as_widget as_category_widget">
                        <h3 class="as_widget_title">Our Services</h3>
                        <ul>
                            <li><a href="service_single.php?s=Talk to Astrologer">Talk to Astrologer</a></li>
                            <li><a href="service_single.php?s=Marriage Problem Solution">Marriage Solution</a></li>
                            <li><a href="service_single.php?s=Kundli Matching">Kundli Matching</a></li>
                            <li><a href="service_single.php?s=Career Astrology">Career Astrology</a></li>
                            <li><a href="service_single.php?s=Business Astrology">Business Astrology</a></li>
                            <li><a href="service_single.php?s=Vastu Consultation">Vastu Consultation</a></li>
                            <li><a href="service_single.php?s=Gemstone Consultation">Gemstone Consultation</a></li>
                            <li><a href="service_single.php?s=Muhurat Consultation">Muhurat Consultation</a></li>
                            <li><a href="service_single.php?s=Love & Relationships">Relationships</a></li>
                            <li><a href="service_single.php?s=Family Consultation">Family Consultation</a></li>
                        </ul>
                    </div>
                    
                    <div class="as_widget as_workinghours_widget">
                        <h3 class="as_widget_title">Consultation Hours</h3>
                        <ul>
                            <li><a href="javascript:;"><span>Mon - Sat</span> <span>10:00 - 19:00</span></a></li>
                            <li><a href="javascript:;"><span>Sunday</span> <span>By Appointment</span></a></li>
                        </ul>
                    </div>

                    <div class="as_widget as_share_widget as_share_box text-center" style="background: #f4a636; border-radius: 10px; padding: 20px;">
                        <h3 class="as_widget_title" style="color:#fff;">Need Immediate Help?</h3>
                        <p style="color:#fff;">Call Acharya Rajeev Kaushik now for expert guidance.</p>
                        <a href="tel:+91XXXXXXXXXX" class="as_btn" style="background:#fff; color:#f4a636;">Call Now</a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-8 col-sm-12 col-xs-12">
                <div class="as_service_single">
                    <div class="as_service_img" style="margin-bottom: 30px;">
                        <img src="assets/images/blog_single1.jpg" alt="" class="img-responsive" style="border-radius: 20px; width: 100%;">
                    </div>
                    
                    <h2 class="as_heading"><?php echo htmlspecialchars($service_name); ?></h2>
                    <p class="as_font16 as_padderTop20">Astrology is a sacred science that helps us understand the cosmic influence on our lives. With over 25 years of experience as a certified <strong>Jyotish Visharad</strong>, Acharya Rajeev Kaushik provides deep insights into your birth chart to resolve life's most complex challenges.</p>
                    
                    <p class="as_font16">Whether you are facing uncertainty in your professional life, delays in personal milestones, or seeking harmony in your living space, our tailored astrological solutions are designed to provide clarity and practical remedies.</p>

                    <div class="row as_padderTop40 as_padderBottom40">
                        <div class="col-lg-6">
                            <h4 class="as_subheading">Why Choose This Service?</h4>
                            <ul class="as_service_ul">
                                <li>Deep analysis of planetary positions.</li>
                                <li>Traditional wisdom with modern context.</li>
                                <li>Simple and effective remedies.</li>
                                <li>100% Confidential and personalized.</li>
                            </ul>
                        </div>
                        <div class="col-lg-6">
                            <h4 class="as_subheading">What You Will Receive</h4>
                            <ul class="as_service_ul">
                                <li>Detailed consultation session.</li>
                                <li>Clear roadmap for the future.</li>
                                <li>Gemstone or Vastu suggestions (if applicable).</li>
                                <li>Peace of mind and spiritual clarity.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Premium Pricing Section -->
                    <div class="as_padderTop40">
                        <h2 class="as_heading text-center">Consultation Options</h2>
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="as_service_box text-center" style="border: 2px solid #f4a636;">
                                    <h4 class="as_subheading">Quick Consultation</h4>
                                    <p>Perfect for specific questions regarding immediate concerns.</p>
                                    <h2 style="color: #f4a636;">â‚¹ XXXX</h2>
                                    <ul style="list-style:none; padding: 20px 0;">
                                        <li>15-20 Min Voice Call</li>
                                        <li>Specific Question Answers</li>
                                        <li>Immediate Remedies</li>
                                    </ul>
                                    <a href="appointment.php" class="as_btn">Book Call</a>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="as_service_box text-center" style="background: #fdf7f0;">
                                    <h4 class="as_subheading">Detailed Report</h4>
                                    <p>A comprehensive analysis of your complete life cycle and planets.</p>
                                    <h2 style="color: #f4a636;">â‚¹ XXXX</h2>
                                    <ul style="list-style:none; padding: 20px 0;">
                                        <li>Full Kundli Chart Analysis</li>
                                        <li>45-60 Min Detailed Discussion</li>
                                        <li>Written Life Report</li>
                                    </ul>
                                    <a href="appointment.php" class="as_btn">Get Report</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Section -->
                    <div class="as_padderTop60">
                        <h3 class="as_heading">Frequently Asked Questions</h3>
                        <div class="accordion as_accordion" id="serviceFaq">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                        What information do I need to provide?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#serviceFaq">
                                    <div class="accordion-body">
                                        You need to provide your Date of Birth, Time of Birth, and Place of Birth for a detailed chart analysis.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                        Is my data confidential?
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#serviceFaq">
                                    <div class="accordion-body">
                                        Yes, 100%. We respect your privacy and never share your personal or birth details with anyone.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
        
<?php include 'footer.php'; ?>
