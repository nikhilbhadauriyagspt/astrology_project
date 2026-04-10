<?php
require_once 'config.php';
$page_title = "Sitemap - Acharya Rajeev Kaushik";
include 'header.php';
?>

<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Sitemap</h1>
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li>Sitemap</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="as_sitemap_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="as_sitemap_box">
                    <h3 class="as_subheading">Main Pages</h3>
                    <ul>
                        <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="appointment.php"><i class="fas fa-chevron-right"></i> Book Appointment</a></li>
                        <li><a href="service.php"><i class="fas fa-chevron-right"></i> Our Services</a></li>
                        <li><a href="blog.php"><i class="fas fa-chevron-right"></i> Latest Blog</a></li>
                        <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
                        <li><a href="pricing.php"><i class="fas fa-chevron-right"></i> Consultation Pricing</a></li>
                        <li><a href="shop.php"><i class="fas fa-chevron-right"></i> Spiritual Shop</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="as_sitemap_box">
                    <h3 class="as_subheading">Special Services</h3>
                    <ul>
                        <li><a href="talk-to-astrologer.php"><i class="fas fa-chevron-right"></i> Talk to Astrologer</a></li>
                        <li><a href="marriage-problem.php"><i class="fas fa-chevron-right"></i> Marriage Problem</a></li>
                        <li><a href="career-astrology.php"><i class="fas fa-chevron-right"></i> Career Guidance</a></li>
                        <li><a href="business-astrology.php"><i class="fas fa-chevron-right"></i> Business Luck</a></li>
                        <li><a href="vastu-consultation.php"><i class="fas fa-chevron-right"></i> Vastu Shastra</a></li>
                        <li><a href="gemstone-consultation.php"><i class="fas fa-chevron-right"></i> Gemstone Advice</a></li>
                        <li><a href="muhurat-consultation.php"><i class="fas fa-chevron-right"></i> Auspicious Muhurat</a></li>
                        <li><a href="love-relationships.php"><i class="fas fa-chevron-right"></i> Love & Relationships</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="as_sitemap_box">
                    <h3 class="as_subheading">Free Tools</h3>
                    <ul>
                        <li><a href="horoscope-details.php"><i class="fas fa-chevron-right"></i> Daily Horoscope</a></li>
                        <li><a href="free-kundli.php"><i class="fas fa-chevron-right"></i> Free Janam Kundli</a></li>
                        <li><a href="match-making.php"><i class="fas fa-chevron-right"></i> Kundli Matching</a></li>
                        <li><a href="numerology.php"><i class="fas fa-chevron-right"></i> Numerology Report</a></li>
                        <li><a href="panchang-details.php"><i class="fas fa-chevron-right"></i> Daily Panchang</a></li>
                        <li><a href="western-chart.php"><i class="fas fa-chevron-right"></i> Western Astrology Chart</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.as_sitemap_box {
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    margin-bottom: 30px;
}
.as_sitemap_box h3 {
    color: #ff7010;
    margin-bottom: 20px;
    border-bottom: 2px solid #fdf7f0;
    padding-bottom: 10px;
}
.as_sitemap_box ul {
    list-style: none;
    padding: 0;
}
.as_sitemap_box ul li {
    margin-bottom: 12px;
}
.as_sitemap_box ul li a {
    color: #333;
    transition: all 0.3s;
    font-size: 16px;
}
.as_sitemap_box ul li a i {
    font-size: 12px;
    margin-right: 10px;
    color: #ff7010;
}
.as_sitemap_box ul li a:hover {
    color: #ff7010;
    padding-left: 5px;
}
</style>

<?php include 'footer.php'; ?>
