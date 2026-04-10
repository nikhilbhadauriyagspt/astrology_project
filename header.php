<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $page_title ?? 'Acharya Rajeev Kaushik - Best Vedic Astrologer in India'; ?></title>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Core Scripts (Moved to Head for Stability) -->
    <script src="assets/js/jquery.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <!-- stylesheet -->
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link href="assets/css/font.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="assets/js/plugin/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="assets/js/plugin/select2/select2.min.css" />
    <link rel="stylesheet" type="text/css" href="assets/js/plugin/airdatepicker/datepicker.min.css" />
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <!-- SEO Meta Tags -->
    <meta name="description" content="Acharya Rajeev Kaushik is a renowned Vedic Astrologer with 25+ years of experience. Expert guidance on Kundli, Career, Marriage, and Vastu.">
    <meta name="keywords" content="Vedic Astrology, Horoscope, Kundli Matching, Acharya Rajeev Kaushik, Career Astrology">
    <link rel="canonical" href="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>" />

    <!-- favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
    <link rel="icon" href="assets/images/favicon.png" type="image/x-icon">
    
    <!-- Google Translate Script (Hidden UI) -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'en,hi,bn,ta,te,ml,kn,mr',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <style>
        /* Hide Google Translate Top Bar */
        .goog-te-banner-frame.skiptranslate, .goog-te-gadget-icon {
            display: none !important;
        }
        body {
            top: 0px !important;
        }
        .goog-tooltip {
            display: none !important;
        }
        .goog-tooltip:hover {
            display: none !important;
        }
        .goog-text-highlight {
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }
        #google_translate_element {
            display: none;
        }
        .skiptranslate iframe {
            display: none !important;
        }

        /* Fallback to hide loader if JS fails or page takes too long */
        @keyframes hideLoader {
            0% { opacity: 1; visibility: visible; }
            95% { opacity: 1; visibility: visible; }
            100% { opacity: 0; visibility: hidden; }
        }
        .as_loader {
            animation: hideLoader 6s forwards;
        }

        /* Language Modal Styles */
        .lang-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }

        .lang-modal-content {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            position: relative;
        }

        .lang-modal-content h2 {
            margin-bottom: 25px;
            color: #ff7010;
            font-size: 24px;
        }

        .lang-options {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }

        .lang-btn {
            padding: 12px 25px;
            border: 2px solid #eee;
            border-radius: 50px;
            background: #fff;
            color: #333;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .lang-btn:hover, .lang-btn.active {
            border-color: #ff7010;
            background: #ff7010;
            color: #fff;
        }

        .lang-modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 25px;
            cursor: pointer;
            color: #999;
        }
    </style>
</head>

<body>
    <?php if (!USER_LANG): ?>
    <!-- Auto-show Language Modal -->
    <div class="lang-modal-overlay" id="langModal">
        <div class="lang-modal-content">
            <h2>Select Your Language / अपनी भाषा चुनें</h2>
            <div class="lang-options">
                <a href="?set_lang=en" class="lang-btn">English</a>
                <a href="?set_lang=hi" class="lang-btn">Hindi (हिन्दी)</a>
                <a href="?set_lang=bn" class="lang-btn">Bengali (বাংলা)</a>
                <a href="?set_lang=ta" class="lang-btn">Tamil (தமிழ்)</a>
                <a href="?set_lang=te" class="lang-btn">Telugu (తెలుగు)</a>
                <a href="?set_lang=ml" class="lang-btn">Malayalam (മലയാളം)</a>
                <a href="?set_lang=kn" class="lang-btn">Kannada (ಕನ್ನಡ)</a>
                <a href="?set_lang=mr" class="lang-btn">Marathi (मराठी)</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Manual Language Modal (Hidden by default) -->
    <div class="lang-modal-overlay" id="manualLangModal" style="display: none;">
        <div class="lang-modal-content">
            <span class="lang-modal-close" onclick="closeLangModal()">&times;</span>
            <h2>Change Language</h2>
            <div class="lang-options">
                <a href="?set_lang=en" class="lang-btn <?php echo (USER_LANG == 'en') ? 'active' : ''; ?>">English</a>
                <a href="?set_lang=hi" class="lang-btn <?php echo (USER_LANG == 'hi') ? 'active' : ''; ?>">Hindi (हिन्दी)</a>
                <a href="?set_lang=bn" class="lang-btn <?php echo (USER_LANG == 'bn') ? 'active' : ''; ?>">Bengali (বাংলা)</a>
                <a href="?set_lang=ta" class="lang-btn <?php echo (USER_LANG == 'ta') ? 'active' : ''; ?>">Tamil (தமிழ்)</a>
                <a href="?set_lang=te" class="lang-btn <?php echo (USER_LANG == 'te') ? 'active' : ''; ?>">Telugu (తెలుగు)</a>
                <a href="?set_lang=ml" class="lang-btn <?php echo (USER_LANG == 'ml') ? 'active' : ''; ?>">Malayalam (മലയാളം)</a>
                <a href="?set_lang=kn" class="lang-btn <?php echo (USER_LANG == 'kn') ? 'active' : ''; ?>">Kannada (ಕನ್ನಡ)</a>
                <a href="?set_lang=mr" class="lang-btn <?php echo (USER_LANG == 'mr') ? 'active' : ''; ?>">Marathi (मराठी)</a>
            </div>
        </div>
    </div>

    <script>
        function openLangModal() {
            document.getElementById('manualLangModal').style.display = 'flex';
        }
        function closeLangModal() {
            document.getElementById('manualLangModal').style.display = 'none';
        }
    </script>

    <div class="as_loader">
        <img src="assets/images/loader.png" alt="" class="img-responsive">
    </div>
    <div class="as_main_wrapper <?php echo $page_class ?? ''; ?>">
        <?php 
        $current_page = $current_page ?? ''; 
        
        // Static Translations
        $lang_data = [
            'en' => [
                'home' => 'home',
                'about' => 'about Acharya Rajeev Kaushik',
                'free_services' => 'Free Services',
                'horoscope' => 'Daily Horoscope',
                'kundli' => 'Free Kundli Generator',
                'matching' => 'Kundli Matching',
                'numerology' => 'Numerology Calculator',
                'services' => 'services',
                'blog' => 'blog',
                'contact' => 'contact',
                'change_lang' => 'Language',
                'book_btn' => 'Book Consultation'
            ],
            'hi' => [
                'home' => 'होम',
                'about' => 'आचार्य राजीव कौशिक के बारे में',
                'free_services' => 'मुफ्त सेवाएं',
                'horoscope' => 'दैनिक राशिफल',
                'kundli' => 'फ्री कुंडली जनरेटर',
                'matching' => 'कुंडली मिलान',
                'numerology' => 'न्यूमरोलॉजी कैलकुलेटर',
                'services' => 'सेवाएं',
                'blog' => 'ब्लॉग',
                'contact' => 'संपर्क',
                'change_lang' => 'भाषा बदलें',
                'book_btn' => 'परामर्श बुक करें'
            ]
        ];

        $current_lang = USER_LANG ?? 'en';
        // Fallback to English if translation doesn't exist for a language
        $txt = $lang_data[$current_lang] ?? $lang_data['en'];
        ?>
        <section class="as_header_wrapper">
            <div class="as_info_detail">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-6">
                            <ul>
                                <li>
                                    <a href="javascript:;">
                                        <div class="as_infobox">
                                            <span class="as_infoicon">
                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="xMidYMid" width="17" height="17" viewBox="0 0 17 17">
                                                    <image xlink:href="data:img/png;base64,iVBORw0KGgoAAAANSUhEUgAAABEAAAARCAMAAAAMs7fIAAAABGdBTUEAALGPC/xhBQAAACBjSFJNAAB6JgAAgIQAAPoAAACA6AAAdTAAAOpgAAA6mAAAF3CculE8AAAAkFBMVEUAAAD///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////8AAACWvj/iAAAALnRSTlMAs+Z9A8OHq1DyTbvnW1I94To8yZWCSMyETosK4MVR8Y0V3IYNlLpJ0QVasu2nQJZtCAAAAAFiS0dEAIgFHUgAAAAJcEhZcwAALiMAAC4jAXilP3YAAACASURBVBjTXc7ZEoIwDAXQsKiIooiKG3VBwZX7/59HIFPael+SnpkkJSLPD8hOOAIwtmUC/BEkkZGpSGxk1r3niTW16GTpHEtZVo5kLGtHaMO07btc798x7bkegKPIqWBS5+jC5Sk0KzHkLvRQhvT6SkM9XHy+elBv6xefr/9riFp+ORMcFJRCjQAAAABJRU5ErkJggg==" width="17" height="17" />
                                                </svg>
                                            </span>
                                            +91-9837292206
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:;">
                                        <div class="as_infobox">
                                            <span class="as_infoicon">
                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="xMidYMid" width="18" height="13" viewBox="0 0 18 13">
                                                    <image xlink:href="data:img/png;base64,iVBORw0KGgoAAAANSUhEUgAAABIAAAANCAMAAACTkM4rAAAABGdBTUEAALGPC/xhBQAAACBjSFJNAAB6JgAAgIQAAPoAAACA6AAAdTAAAOpgAAA6mAAAF3CculE8AAAAllBMVEUAAAD///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////8AAADAm+O6AAAAMHRSTlMAnPKljr/GhqKttZn1jLe+g/bxiLvDfn07z9cuDFuRD7MXFoq9k66LrKSjlo+U852fXjOJAAAAAWJLR0QAiAUdSAAAAAlwSFlzAAAuIwAALiMBeKU/dgAAAIZJREFUCNdNj0kSgkAQBFMccUNFcFfABRX3+v/rHCB0qENFRx4qsqElrxG1wdBRIz5d1KPvyIChCDRi/CMTQk2JpJhZTeYspAjPnmG957O07VVIK9bShq3+yOwSTEqSxRWyWyl7pYfjSTlxuRXozMU5XBWggpvzKriLh7Mqk/OEl97NHz98AaD8G1UEOeAAAAAElFTkSuQmCC" width="18" height="13" />
                                                </svg>

                                            </span>
                                            consult@astrorajeevkaushik.com
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-6">
                            <div class="as_right_info text-right">
                                <a href="appointment.php" class="as_btn"><?php echo $txt['book_btn']; ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3 col-md-3 col-sm-4 col-xs-6">
                        <div class="as_logo">
                            <a href="index.php">
                                <img src="assets/images/logo.png" alt="">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-9 col-sm-8 col-xs-6">
                        <div class="as_right_info">
                            <div class="as_menu_wrapper">
                                <span class="as_toggle">
                                    <img src="assets/images/svg/menu.svg" alt="">
                                </span>
                                <div class="as_menu">
                                    <ul>
                                        <li><a href="index.php" <?php if ($current_page == 'home') echo 'class="active"'; ?>><?php echo $txt['home']; ?></a></li>
                                        <li><a href="about.php" <?php if ($current_page == 'about') echo 'class="active"'; ?>><?php echo $txt['about']; ?></a></li>
                                        <li><a href="javascript:;"><?php echo $txt['free_services']; ?></a>
                                            <ul class="as_submenu">
                                                <li><a href="horoscope-details.php"><?php echo $txt['horoscope']; ?></a></li>
                                                <li><a href="free-kundli.php"><?php echo $txt['kundli']; ?></a></li>
                                                <li><a href="match-making.php"><?php echo $txt['matching']; ?></a></li>
                                                <li><a href="numerology.php"><?php echo $txt['numerology']; ?></a></li>
                                            </ul>
                                        </li>
                                        <li><a href="javascript:;"><?php echo $txt['services']; ?></a>
                                            <ul class="as_submenu">
                                                <li><a href="talk-to-astrologer.php">Talk to Astrologer</a></li>
                                                <li><a href="marriage-problem.php">Marriage Problem Solution</a></li>
                                                <li><a href="kundli-matching.php">Kundli Matching</a></li>
                                                <li><a href="career-astrology.php">Career Astrology</a></li>
                                                <li><a href="business-astrology.php">Business Astrology</a></li>
                                                <li><a href="vastu-consultation.php">Vastu Consultation</a></li>
                                                <li><a href="gemstone-consultation.php">Gemstone Consultation</a></li>
                                                <li><a href="muhurat-consultation.php">Mahurat for Marriage / Business / Griha Pravesh</a></li>
                                                <li><a href="love-relationships.php">Love & Relationship Guidance</a></li>
                                                <li><a href="childbirth-family.php">Childbirth / Family Consultation</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="blog.php" <?php if ($current_page == 'blog') echo 'class="active"'; ?>><?php echo $txt['blog']; ?></a></li>
                                        <li><a href="contact.php" <?php if ($current_page == 'contact') echo 'class="active"'; ?>><?php echo $txt['contact']; ?></a></li>
                                        <li><a href="javascript:;" onclick="openLangModal()"><i class="fa fa-language"></i> <?php echo $txt['change_lang']; ?> (<?php echo strtoupper($current_lang); ?>)</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
