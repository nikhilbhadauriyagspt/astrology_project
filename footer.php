        <section class="as_footer_wrapper as_padderTop80">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="as_footer_logo text-center as_padderBottom50">
                            <a href="index.php"><img src="assets/images/logo.png" alt=""></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="as_footer_widget">
                            <h3 class="as_footer_title">About Acharya Rajeev Kaushik</h3>
                            <p>Acharya Rajeev Kaushik is a Jyotish Visharad with over 25 years of experience in guiding lives through traditional wisdom.</p>
                            <ul class="as_contact_list">
                                <!-- <li><img src="assets/images/svg/map.svg" alt=""><p>10th Floor, Magnus Tower, Plot No. 6, Sector 73, Noida, Basi Bahuddin Nagar, Uttar Pradesh 201316</p></li> -->
                                <li><img src="assets/images/svg/phone.svg" alt="">
                                    <p>+91-9837292206</p>
                                </li>
                                <li><img src="assets/images/svg/mail.svg" alt="">
                                    <p>consult@astrorajeevkaushik.com</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="as_footer_widget">
                            <h3 class="as_footer_title">Quick Links</h3>
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><a href="appointment.php">Book Consultation</a></li>
                                <li><a href="contact.php">Contact Us</a></li>
                                <li><a href="sitemap.php">Sitemap</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="as_footer_widget">
                            <h3 class="as_footer_title">Our Services</h3>
                            <ul>
                                <li><a href="talk-to-astrologer.php">Talk to Astrologer</a></li>
                                <li><a href="marriage-problem.php">Marriage Solution</a></li>
                                <li><a href="career-astrology.php">Career Astrology</a></li>
                                <li><a href="business-astrology.php">Business Astrology</a></li>
                                <li><a href="vastu-consultation.php">Vastu Consultation</a></li>
                                <li><a href="gemstone-consultation.php">Gemstone Consultation</a></li>
                                <li><a href="muhurat-consultation.php">Muhurat Consultation</a></li>
                                <li><a href="love-relationships.php">Love & Relationships</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="as_footer_widget">
                            <h3 class="as_footer_title">Newsletter</h3>
                            <p>Subscribe for latest insights directly in your inbox.</p>
                            <div class="as_newsletter_wrapper">
                                <div class="as_newsletter_box">
                                    <input type="email" id="newsletter_email" class="form-control" placeholder="Email...">
                                    <a href="javascript:;" id="subscribe_btn" class="as_btn"><img src="assets/images/svg/plane.svg" alt=""></a>
                                </div>
                                <div id="newsletter_msg" style="margin-top: 10px; font-size: 14px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="as_copyright_wrapper text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 text-left">
                            <p>Copyright &copy; 2026 Astro Rajeev Kaushik. All Rights Reserved.</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <ul class="as_footer_legal">
                                <li><a href="privacy-policy.php">Privacy Policy</a></li>
                                <li><a href="terms-conditions.php">Terms & Conditions</a></li>
                                <li><a href="disclaimer.php">Disclaimer</a></li>
                                <li><a href="cookies-policy.php">Cookies Policy</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        </div>

        <style>
        .as_footer_legal { list-style: none; padding: 0; margin: 0; display: flex; justify-content: flex-end; gap: 15px; }
        .as_footer_legal li a { color: #fff; font-size: 14px; opacity: 0.8; text-decoration: none; }
        .as_footer_legal li a:hover { opacity: 1; color: #ff7010; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        @media (max-width: 767px) {
            .text-left, .text-right { text-align: center; }
            .as_footer_legal { justify-content: center; margin-top: 10px; }
        }
        </style>

        <!-- bootstrap and other plugins (jQuery is already in head) -->
        <script src="assets/js/bootstrap.js"></script>
        <script src="assets/js/plugin/slick/slick.min.js"></script>
        <script src="assets/js/plugin/countto/jquery.countTo.js"></script>
        <script src="assets/js/plugin/select2/select2.min.js"></script>
        <script src="assets/js/plugin/airdatepicker/datepicker.min.js"></script>
        <script src="assets/js/plugin/airdatepicker/i18n/datepicker.en.js"></script>
        <script src="assets/js/custom.js"></script>

        <script>
        $(document).ready(function() {
            $('#subscribe_btn').on('click', function(e) {
                e.preventDefault();
                var email = $('#newsletter_email').val();
                var msgBox = $('#newsletter_msg');

                if (!email) {
                    msgBox.html('<span style="color:red;">Please enter email.</span>');
                    return;
                }

                $.ajax({
                    url: 'process-newsletter.php',
                    type: 'POST',
                    data: { email: email },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            msgBox.html('<span style="color:#ff7010;">' + response.message + '</span>');
                            $('#newsletter_email').val('');
                        } else if (response.status === 'info') {
                            msgBox.html('<span style="color:blue;">' + response.message + '</span>');
                        } else {
                            msgBox.html('<span style="color:red;">' + response.message + '</span>');
                        }
                    },
                    error: function() {
                        msgBox.html('<span style="color:red;">Error connecting to server.</span>');
                    }
                });
            });
        });
        </script>
        </body>

        </html>