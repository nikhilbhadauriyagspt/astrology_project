<?php
require_once 'config.php';
$page_title = "Acharya Rajeev Kaushik - Best Vedic Astrologer & Vastu Expert";
$current_page = "home";
$page_class = "";

use App\Services\AstrologyService;

$astroService = new AstrologyService();

// Sandbox Hack: If in sandbox mode, use Jan 1st
if (defined('PROKERALA_SANDBOX') && PROKERALA_SANDBOX) {
    $today = date('Y-01-01\T10:00:00+05:30');
} else {
    $today = date('Y-m-d\TH:i:sP');
}

$panchangData = $astroService->getDailyPanchang(28.6139, 77.2090, $today); // Default: New Delhi

include 'header.php';
?>
<style>
    .as_choose_ul {
        margin: 0;
        display: flex !important;
        justify-content: center;
        padding: 0;
        list-style: none;
    }

    .text-black {
        color: #000 !important;
    }
</style>

<section class="as_banner_wrapper">
    <div class="container-fluid">
        <div class="row as_verticle_center">
            <div class="col-md-1"></div>
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="as_banner_slider">
                    <div class="as_banner_detail">
                        <h5>Trust our 25+ years of experience</h5>
                        <h1>Expert Guidance for <br> Life's Challenges</h1>
                        <p>Acharya Rajeev Kaushik, a certified Jyotish Visharad, offers thoughtful astrological guidance with over two decades of practical experience.</p>
                        <a href="appointment.php" class="as_btn">Book Consultation</a>
                    </div>
                    <div class="as_banner_detail">
                        <h5>Specialized Services</h5>
                        <h2>Marriage & Relationship <br> Problem Solutions</h2>
                        <p>Get professional consultation for delays in marriage, marital conflicts, and harmony in your relationships.</p>
                        <a href="appointment.php" class="as_btn">Book Consultation</a>
                    </div>
                    <div class="as_banner_detail">
                        <h5>Plan Your Success</h5>
                        <h2>Career & Business <br> Astrology Guidance</h2>
                        <p>Gain clarity on job growth, promotion, and professional success through traditional astrological insights.</p>
                        <a href="appointment.php" class="as_btn">Book Consultation</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12">
                <div class="as_banner_img text-center">
                    <img src="assets/images/hand_bg.png" alt="" class="img-responsive as_hand_bg">
                    <img src="assets/images/hand.png" alt="" class="img-responsive as_hand">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Today's Panchang Section -->
<section class="as_panchang_wrapper as_padderTop20 as_padderBottom20" style="background: #ffffff; border-bottom: 1px solid #eee; border-top: 1px solid #eee;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-3 col-md-4 text-center text-md-start">
                <div class="as_panchang_title">
                    <h5 class="mb-0 text-primary"><i class="fas fa-calendar-day me-2"></i> Aaj Ka Panchang</h5>
                    <p class="mb-0 text-muted small"><?php echo date('d M, Y | l'); ?></p>
                </div>
            </div>
            <div class="col-lg-9 col-md-8">
                <div class="as_panchang_details d-flex justify-content-around align-items-center flex-wrap">
                    <?php
                    if ($panchangData['status'] === 'success'):
                        $resData = $panchangData['data']['data'] ?? [];
                        // Handle both direct data and nested 'panchang' key
                        $panchang = $resData['panchang'] ?? $resData;
                    ?>
                        <div class="text-center px-3 border-end">
                            <span class="text-muted d-block small">Tithi</span>
                            <strong class="small"><?php echo $panchang['tithi'][0]['name'] ?? '--'; ?></strong>
                        </div>
                        <div class="text-center px-3 border-end">
                            <span class="text-muted d-block small">Nakshatra</span>
                            <strong class="small"><?php echo $panchang['nakshatra'][0]['name'] ?? '--'; ?></strong>
                        </div>
                        <div class="text-center px-3 border-end">
                            <span class="text-muted d-block small">Yoga</span>
                            <strong class="small"><?php echo $panchang['yoga'][0]['name'] ?? '--'; ?></strong>
                        </div>
                        <div class="text-center px-3">
                            <span class="text-muted d-block small">Sun Rise / Set</span>
                            <strong class="small"><?php echo ($panchang['sunrise'] ?? '--') . ' / ' . ($panchang['sunset'] ?? '--'); ?></strong>
                        </div>
                    <?php else: ?>
                        <div class="text-muted small">Panchang data currently unavailable.
                            <?php if (isset($_GET['debug_p'])): ?>
                                <pre><?php print_r($panchangData); ?></pre>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Free Astrology Tools Section (Showcasing all API features) -->
<section class="as_tools_wrapper as_padderTop80 as_padderBottom80 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="as_heading text-primary">Free Astrology Calculators & Tools</h2>
                <p class="as_font14 as_padderTop20">Explore our comprehensive suite of advanced astrological tools powered by precise planetary calculations.</p>
            </div>
        </div>
        <div class="row g-4">
            <!-- Tool 1: Kundli -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3"><i class="fas fa-dharmachakra fa-3x text-primary"></i></div>
                    <h4 class="mb-3">Free Kundli & Birth Chart</h4>
                    <p class="text-muted small mb-4">Get your detailed Lagna chart, planetary positions, Vimshottari Dasha, Yoga analysis, and complete Dosha report (Mangal, Kaalsarp, Sade Sati).</p>
                    <a href="free-kundli.php" class="btn btn-outline-primary mt-auto">Generate Kundli</a>
                </div>
            </div>
            <!-- Tool 2: Match Making -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3"><i class="fas fa-heart fa-3x text-danger"></i></div>
                    <h4 class="mb-3">Kundli Matching (Gun Milan)</h4>
                    <p class="text-muted small mb-4">Check marriage compatibility using the traditional 36 Guna (Ashta Koota) system. Evaluate Manglik match and overall relationship harmony.</p>
                    <a href="match-making.php" class="btn btn-outline-danger mt-auto">Check Compatibility</a>
                </div>
            </div>
            <!-- Tool 3: Horoscope -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3"><i class="fas fa-star fa-3x text-warning"></i></div>
                    <h4 class="mb-3">Advanced Daily Horoscope</h4>
                    <p class="text-muted small mb-4">Read your daily predictions across Love, Career, and Health. Understand today's celestial influences, planetary transits, and get daily advice.</p>
                    <a href="horoscope-details.php" class="btn btn-outline-warning mt-auto">Read Horoscope</a>
                </div>
            </div>
            <!-- Tool 4: Panchang -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3"><i class="fas fa-calendar-alt fa-3x text-success"></i></div>
                    <h4 class="mb-3">Advanced Daily Panchang</h4>
                    <p class="text-muted small mb-4">Find the most auspicious timings (Abhijit Muhurat, Amrit Kaal) and avoid inauspicious periods (Rahu Kaal, Yamaganda). Includes complete Choghadiya.</p>
                    <a href="panchang-details.php" class="btn btn-outline-success mt-auto">View Panchang</a>
                </div>
            </div>
            <!-- Tool 5: Numerology -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3"><i class="fas fa-sort-numeric-up fa-3x text-info"></i></div>
                    <h4 class="mb-3">Numerology Calculator</h4>
                    <p class="text-muted small mb-4">Discover your Life Path Number, Destiny Number, and Soul Urge Number based on your name and date of birth to unlock hidden personality traits.</p>
                    <a href="numerology.php" class="btn btn-outline-info mt-auto">Calculate Numbers</a>
                </div>
            </div>
            <!-- Tool 6: Consultation -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="background: linear-gradient(135deg, #f37335, #fdc830); color: white;">
                    <div class="mb-3"><i class="fas fa-user-tie fa-3x"></i></div>
                    <h4 class="mb-3 text-white">Expert Consultation</h4>
                    <p class="small mb-4 text-white">Need a deeper interpretation of your charts? Talk directly to Acharya Rajeev Kaushik for personalized remedies and guidance.</p>
                    <a href="appointment.php" class="btn btn-light text-black mt-auto fw-bold">Book Appointment</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="as_service_wrapper as_padderTop80 as_padderBottom80">
    <div class="as_service_img as_service_img2">
        <img src="assets/images/service_img2.png" alt="" class="as_service_circle img-responsive">
    </div>
    <div class="as_service_img as_service_img3">
        <img src="assets/images/service_img2.png" alt="" class="as_service_circle img-responsive">
    </div>
    <div class="container">
        <div class="row">

            <div class="col-lg-12 text-center">
                <h2 class="as_heading as_heading_center">our services</h2>
                <span>
                </span>
                <p class="as_font14 as_padderBottom50 as_padderTop20">Explore our wide range of professional astrological services tailored to bring clarity and success to your life.</p>
            </div>
        </div>

        <div class="row">

            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="row">
                    <!-- Service 1 -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="as_service_box text-center">
                            <span class="as_icon"><i class="fas fa-comments fa-3x"></i></span>
                            <h4 class="as_subheading">Talk to Astrologer</h4>
                            <p class="as_paddingBottom10">One-to-one astrology consultation for personal guidance and life-related concerns.</p>
                            <a href="talk-to-astrologer.php" class="as_link">read more</a>
                        </div>
                    </div>
                    <!-- Service 2 -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="as_service_box text-center">
                            <span class="as_icon"><i class="fas fa-heart fa-3x"></i></span>
                            <h4 class="as_subheading">Marriage Problem Solution</h4>
                            <p class="as_paddingBottom10">Consultation for delays in marriage, marital conflicts, and relationship harmony.</p>
                            <a href="marriage-problem.php" class="as_link">read more</a>
                        </div>
                    </div>
                    <!-- Service 3 -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="as_service_box text-center">
                            <span class="as_icon"><i class="fas fa-venus-mars fa-3x"></i></span>
                            <h4 class="as_subheading">Kundli Matching</h4>
                            <p class="as_paddingBottom10">Horoscope matching for marriage compatibility, Gun Milan, and Manglik analysis.</p>
                            <a href="kundli-matching.php" class="as_link">read more</a>
                        </div>
                    </div>
                    <!-- Service 4 -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="as_service_box text-center">
                            <span class="as_icon"><i class="fas fa-user-tie fa-3x"></i></span>
                            <h4 class="as_subheading">Career Astrology</h4>
                            <p class="as_paddingBottom10">Guidance for job, promotion, profession selection, and career growth.</p>
                            <a href="career-astrology.php" class="as_link">read more</a>
                        </div>
                    </div>
                    <!-- Service 5 -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="as_service_box text-center">
                            <span class="as_icon"><i class="fas fa-chart-line fa-3x"></i></span>
                            <h4 class="as_subheading">Business Astrology</h4>
                            <p class="as_paddingBottom10">Astrology consultation for business growth, partnerships, and success planning.</p>
                            <a href="business-astrology.php" class="as_link">read more</a>
                        </div>
                    </div>
                    <!-- Service 6 -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="as_service_box text-center">
                            <span class="as_icon"><i class="fas fa-home fa-3x"></i></span>
                            <h4 class="as_subheading">Vastu Consultation</h4>
                            <p class="as_paddingBottom10">Vastu guidance for home, office, and shop for balanced and positive energy.</p>
                            <a href="vastu-consultation.php" class="as_link">read more</a>
                        </div>
                    </div>
                    <!-- Service 7 -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="as_service_box text-center">
                            <span class="as_icon"><i class="fas fa-gem fa-3x"></i></span>
                            <h4 class="as_subheading">Gemstone Consultation</h4>
                            <p class="as_paddingBottom10">Personalized gemstone suggestions based on horoscope and planetary positions.</p>
                            <a href="gemstone-consultation.php" class="as_link">read more</a>
                        </div>
                    </div>
                    <!-- Service 8 -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="as_service_box text-center">
                            <span class="as_icon"><i class="fas fa-calendar-check fa-3x"></i></span>
                            <h4 class="as_subheading">Muhurat Consultation</h4>
                            <p class="as_paddingBottom10">Auspicious timing for marriage, business start, and important events.</p>
                            <a href="muhurat-consultation.php" class="as_link">read more</a>
                        </div>
                    </div>
                    <!-- Service 9 -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="as_service_box text-center">
                            <span class="as_icon"><i class="fas fa-users fa-3x"></i></span>
                            <h4 class="as_subheading">Love & Relationships</h4>
                            <p class="as_paddingBottom10">Consultation for love life, emotional compatibility, and relationship issues.</p>
                            <a href="love-relationships.php" class="as_link">read more</a>
                        </div>
                    </div>
                    <!-- Service 10 -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="as_service_box text-center">
                            <span class="as_icon"><i class="fas fa-baby fa-3x"></i></span>
                            <h4 class="as_subheading">Childbirth / Family</h4>
                            <p class="as_paddingBottom10">Guidance related to childbirth, family harmony, and domestic concerns.</p>
                            <a href="childbirth-family.php" class="as_link">read more</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="as_about_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 text-center">
                <h2 class="as_heading">About Acharya Rajeev Kaushik</h2>

                <p class="as_font14 as_padderTop20 as_padderBottom10">Guiding lives with 25+ years of experience, wisdom, and spiritual insight.</p>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="as_aboutimg text-right">
                    <img src="assets/images/about.jpg" alt="" class="img-responsive">
                    <span class="as_play"><img src="assets/images/play.png" alt=""></span>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="as_about_detail">
                    <h1 class="as_heading">Who is Acharya Rajeev Kaushik?</h1>
                    <div class="as_paragraph_wrapper">
                        <p class="as_margin0 as_font14 as_padderBottom10">Acharya Rajeev Kaushik is a highly respected and experienced astrologer who has dedicated more than 25 years of his life to the study and practice of astrology. As a certified <strong>Jyotish Visharad</strong>, he has built a reputation for offering thoughtful guidance with honesty, patience, and responsibility.</p>

                        <p class="as_font14 as_padderBottom10">For him, astrology is a lifelong discipline and a sacred science. He believes it should be used to bring understanding and positivity, serving as a path to greater awareness rather than creating fear or confusion.</p>

                    </div>

                    <div class="as_contact_expert">
                        <span class="as_icon">
                            <img src="assets/images/svg/about.svg" alt="">
                        </span>
                        <span class="as_year_ex">
                            25
                        </span>
                        <div>
                            <h5>years of</h5>
                            <h1>Experience & Trust</h1>
                        </div>
                    </div>
                    <a href="about.php" class="as_btn">read more</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="as_horoscope_wrapper as_padderBottom80 as_padderTop80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 text-center">
                <h1 class="as_heading">Explore Zodiac Signs</h1>
                <span>
                </span>
                <p class="as_font14 as_padderTop20 as_padderBottom10">Understand the unique personality traits, strengths, and characteristics of each zodiac sign to gain deeper self-awareness.</p>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=aries">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h1.svg" alt="">
                        </span>
                        <div>
                            <h5>Aries</h5>
                            <p>Bold and energetic natural leaders who approach every life challenge with passion.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=taurus">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h2.svg" alt="">
                        </span>
                        <div>
                            <h5>Taurus</h5>
                            <p>Reliable and patient individuals who value stability, loyalty, and finer comforts.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=gemini">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h3.svg" alt="">
                        </span>
                        <div>
                            <h5>Gemini</h5>
                            <p>Expressive and curious souls with a versatile personality, eager to explore ideas.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=cancer">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h4.svg" alt="">
                        </span>
                        <div>
                            <h5>Cancer</h5>
                            <p>Deeply intuitive and sentimental, they prioritize emotional depth and protection.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=leo">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h5.svg" alt="">
                        </span>
                        <div>
                            <h5>Leo</h5>
                            <p>Creative and charismatic individuals who love to inspire others with their warmth.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=virgo">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h8.svg" alt="">
                        </span>
                        <div>
                            <h5>Virgo</h5>
                            <p>Loyal and analytical thinkers with a keen eye for detail, striving for perfection.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=libra">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h9.svg" alt="">
                        </span>
                        <div>
                            <h5>Libra</h5>
                            <p>Social and gracious peacemakers who constantly seek balance and harmony.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=scorpio">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h10.svg" alt="">
                        </span>
                        <div>
                            <h5>Scorpio</h5>
                            <p>Intense and brave personalities known for deep determination and focus.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=sagittarius">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h11.svg" alt="">
                        </span>
                        <div>
                            <h5>Sagittairus</h5>
                            <p>Generous and idealistic travelers with an unquenchable thirst for wisdom.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=capricorn">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h12.svg" alt="">
                        </span>
                        <div>
                            <h5>Capricorn</h5>
                            <p>Responsible and disciplined achievers who use practical wisdom to reach goals.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=aquarius">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h13.svg" alt="">
                        </span>
                        <div>
                            <h5>Aquarius</h5>
                            <p>Progressive and original independent thinkers dedicated to a better world.</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-sm-4 col-xs-6">
                <div class="as_sign_box text-center">
                    <a href="horoscope-details.php?sign=pisces">
                        <span class="as_sign">
                            <img src="assets/images/svg/horoscope/h14.svg" alt="">
                        </span>
                        <div>
                            <h5>Pisces</h5>
                            <p>Compassionate and artistic dreamers connected to their emotions and imagination.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>




<section class="as_whychoose_wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 text-center">
                <h1 class="as_heading">Why Choose Us</h1>

                <p class=" as_font14 as_padderTop20 as_padderBottom10">Stay informed with the latest insights, astrological trends, and spiritual wisdom shared by Acharya Rajeev Kaushik.</p>
            </div>
            <div class="col-lg-12">
                <ul class="as_choose_ul">
                    <li>
                        <div class="as_whychoose_box text-center">
                            <span class="as_number"><span><span data-from="0" data-to="150000"
                                        data-speed="5000">over 150000</span>+</span><img src="assets/images/svg/choose.svg" alt=""></span>
                            <h4>Trusted by Clients</h4>
                        </div>
                    </li>
                    <li>
                        <div class="as_whychoose_box text-center">
                            <span class="as_number"><span><span data-from="0" data-to="25"
                                        data-speed="5000">25</span>+</span><img src="assets/images/svg/choose.svg" alt=""></span>
                            <h4>Years of Experience</h4>
                        </div>
                    </li>
                    <li>
                        <div class="as_whychoose_box text-center">
                            <span class="as_number"><span><span data-from="0" data-to="55"
                                        data-speed="5000">55</span>+</span><img src="assets/images/svg/choose.svg" alt=""></span>
                            <h4>Types of Horoscopes</h4>
                        </div>
                    </li>

                    <li>
                        <div class="as_whychoose_box text-center">
                            <span class="as_number"><span><span data-from="0" data-to="99"
                                        data-speed="5000">99</span>+</span><img src="assets/images/svg/choose.svg" alt=""></span>
                            <h4>Success Horoscope</h4>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="as_customer_wrapper as_padderBottom80 as_padderTop80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="as_heading as_heading_center">What My Client Say</h1>

                <p class=" as_font14 as_padderBottom50 as_padderTop20">Hear from our clients who have found clarity and success through Acharya Rajeev Kaushik's professional astrological guidance.</p>

                <div class="row as_customer_slider">
                    <div class="col-lg-5 col-md-5 as_customer_nav">
                        <div class="as_customer_img">
                            <img src="assets/images/c1.jpg" alt="" class="img-responsive">
                        </div>
                        <div class="as_customer_img">
                            <img src="assets/images/c2.jpg" alt="" class="img-responsive">
                        </div>
                        <div class="as_customer_img">
                            <img src="assets/images/c3.jpg" alt="" class="img-responsive">
                        </div>
                        <div class="as_customer_img">
                            <img src="assets/images/c4.jpg" alt="" class="img-responsive">
                        </div>
                        <div class="as_customer_img">
                            <img src="assets/images/c5.jpg" alt="" class="img-responsive">
                        </div>
                        <div class="as_customer_img">
                            <img src="assets/images/c6.jpg" alt="" class="img-responsive">
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-7 as_customer_for">
                        <div class="as_customer_box text-center">
                            <p class="as_margin0">"I was facing severe delays in my marriage and constant conflicts. Acharya Rajeev Kaushik's guidance was a blessing. His remedies worked wonders, and I am now happily married. Truly a life-changing experience."</p>
                            <h3>Sunita Sharma - <span>Homemaker</span></h3>
                        </div>
                        <div class="as_customer_box text-center">
                            <p class="as_margin0">"My business was going through a very rough patch. After a consultation with Rajeev Ji, I understood the planetary impacts. His suggestions for business timing and gemstone helped me regain stability and growth."</p>
                            <h3>Rajesh Verma - <span>Entrepreneur</span></h3>
                        </div>
                        <div class="as_customer_box text-center">
                            <p class="as_margin0">"I was very confused about my career path after graduation. The career astrology session provided me with extreme clarity. I followed his advice on professional selection and recently got my dream job."</p>
                            <h3>Anjali Gupta - <span>Software Engineer</span></h3>
                        </div>
                        <div class="as_customer_box text-center">
                            <p class="as_margin0">"We were feeling a lot of negativity in our new house. Rajeev Jiâ€™s Vastu consultation helped us balance the energy. The simple changes he suggested made our home feel much more peaceful and positive."</p>
                            <h3>Vikram Singh - <span>Business Owner</span></h3>
                        </div>
                        <div class="as_customer_box text-center">
                            <p class="as_margin0">"Talking to Rajeev Ji is like talking to a wise mentor. He listens with so much patience and honesty. His 25 years of experience reflect in the depth of his insights. Highly recommended for any life concerns."</p>
                            <h3>Karan Mehra - <span>Marketing Professional</span></h3>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- <section class="as_product_wrapper as_padderBottom80 as_padderTop80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 text-center">
                <h1 class="as_heading">Popular Products </h1>

                <p class=" as_font14 as_padderTop20 as_padderBottom10">Stay informed with the latest insights, astrological trends, and spiritual wisdom shared by Acharya Rajeev Kaushik.</p>

                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_product_box">
                            <div class="as_product_img">
                                <img src="assets/images/prod2.jpg" alt="" class="img-responsive">
                                <span class="as_new_tag">new</span>

                                <ul>
                                    <li><a href="#"><img src="assets/images/svg/cart.svg" alt=""><span>Add To Card</span></a></li>
                                    <li><a href="#"><img src="assets/images/svg/view.svg" alt=""></a></li>
                                    <li><a href="#"><img src="assets/images/svg/wishlist.svg" alt=""></a></li>
                                    <li><a href="#"><img src="assets/images/svg/compare.svg" alt=""></a></li>
                                </ul>
                            </div>
                            <div class="as_product_detail">
                                <span><img src="assets/images/rating.png" alt=""></span>
                                <h4 class="as_subheading">Gold Crown Treasure</h4>
                                <span class="as_price">$20.00 <del>$80.00</del> <span class="as_orange"></span></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_product_box">
                            <div class="as_product_img">
                                <img src="assets/images/prod3.jpg" alt="" class="img-responsive">

                                <ul>
                                    <li><a href="#"><img src="assets/images/svg/cart.svg" alt=""><span>Add To Card</span></a></li>
                                    <li><a href="#"><img src="assets/images/svg/view.svg" alt=""></a></li>
                                    <li><a href="#"><img src="assets/images/svg/wishlist.svg" alt=""></a></li>
                                    <li><a href="#"><img src="assets/images/svg/compare.svg" alt=""></a></li>
                                </ul>
                            </div>
                            <div class="as_product_detail">
                                <span><img src="assets/images/rating.png" alt=""></span>
                                <h4 class="as_subheading">Gold Crown Treasure</h4>
                                <span class="as_price">$20.00 <del>$80.00</del> <span class="as_orange"></span></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_product_box">
                            <div class="as_product_img">
                                <img src="assets/images/prod4.jpg" alt="" class="img-responsive">
                                <span class="as_new_tag">new</span>

                                <ul>
                                    <li><a href="#"><img src="assets/images/svg/cart.svg" alt=""><span>Add To Card</span></a></li>
                                    <li><a href="#"><img src="assets/images/svg/view.svg" alt=""></a></li>
                                    <li><a href="#"><img src="assets/images/svg/wishlist.svg" alt=""></a></li>
                                    <li><a href="#"><img src="assets/images/svg/compare.svg" alt=""></a></li>
                                </ul>
                            </div>
                            <div class="as_product_detail">
                                <span><img src="assets/images/rating.png" alt=""></span>
                                <h4 class="as_subheading">Gold Crown Treasure</h4>
                                <span class="as_price">$20.00 <del>$80.00</del> <span class="as_orange"></span></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="as_product_box">
                            <div class="as_product_img">
                                <img src="assets/images/prod1.jpg" alt="" class="img-responsive">

                                <ul>
                                    <li><a href="#"><img src="assets/images/svg/cart.svg" alt=""><span>Add To Card</span></a></li>
                                    <li><a href="#"><img src="assets/images/svg/view.svg" alt=""></a></li>
                                    <li><a href="#"><img src="assets/images/svg/wishlist.svg" alt=""></a></li>
                                    <li><a href="#"><img src="assets/images/svg/compare.svg" alt=""></a></li>
                                </ul>
                            </div>
                            <div class="as_product_detail">
                                <span><img src="assets/images/rating.png" alt=""></span>
                                <h4 class="as_subheading">Gold Crown Treasure</h4>
                                <span class="as_price">$20.00 <del>$80.00</del> <span class="as_orange"></span></span>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="text-center as_padderTop60">
                    <a href="javascript:;" class="as_btn">view more</a>
                </div>
            </div>
        </div>
    </div>
</section> -->

<section class="as_blog_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 text-center">
                <h1 class="as_heading">Latest Articles</h1>
                <p class="as_font14 as_padderTop20 as_padderBottom10">Stay informed with the latest insights, astrological trends, and spiritual wisdom shared by Acharya Rajeev Kaushik.</p>

                <div class="v3_blog_wrapper">
                    <div class="row text-left">
                        <?php
                        $db = \App\Database::getInstance();
                        $latestBlogs = $db->query("SELECT * FROM blogs WHERE status = 'published' ORDER BY created_at DESC LIMIT 3")->fetchAll();

                        if ($latestBlogs):
                            foreach ($latestBlogs as $blog):
                        ?>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                    <div class="as_blog_box">
                                        <div class="as_blog_img">
                                            <a href="blog_single.php?slug=<?php echo $blog['slug']; ?>">
                                                <img src="<?php echo $blog['image'] ?: 'assets/images/blog1.jpg'; ?>" alt="" class="img-responsive" style="height: 250px; width: 100%; object-fit: cover;">
                                            </a>
                                            <span class="as_btn"><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
                                        </div>
                                        <div class="as_blog_detail">
                                            <ul>
                                                <li><a href="javascript:;"><i class="fas fa-user"></i>By - <?php echo htmlspecialchars($blog['author']); ?></a></li>
                                                <li><a href="javascript:;"><i class="fas fa-comments"></i>0 comments</a></li>
                                            </ul>
                                            <h4 class="as_subheading"><a href="blog_single.php?slug=<?php echo $blog['slug']; ?>"><?php echo htmlspecialchars($blog['title']); ?></a></h4>
                                            <p class="as_font14 as_margin0"><?php echo substr(strip_tags($blog['content']), 0, 120); ?>...</p>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            endforeach;
                        else:
                            ?>
                            <div class="col-12 text-center text-muted">No blog posts found.</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="text-center as_padderTop60">
                    <a href="blog.php" class="as_btn">view more</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>