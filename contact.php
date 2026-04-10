<?php
require_once "config.php";
$page_title = "Contact Us - Acharya Rajeev Kaushik";
$current_page = "contact";
$page_class = "as_contact_page";
include 'header.php';
?>
<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Contact Us</h1>
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="as_contact_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="as_contact_info as_padderBottom50">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="as_contact_box text-center">
                                <span class="as_infoicon"><img src="assets/images/svg/phone.svg" alt=""></span>
                                <h4>Call Us</h4>
                                <p>+91-9837292206</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="as_contact_box text-center">
                                <span class="as_infoicon"><img src="assets/images/svg/mail.svg" alt=""></span>
                                <h4>Email Us</h4>
                                <p><a href="mailto:consult@astrorajeevkaushik.com">consult@astrorajeevkaushik.com</a></p>
                                <p><a href="mailto:query@astrorajeevkaushik.com">query@astrorajeevkaushik.com</a></p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-12 col-md-12">
                <div class="as_contact_form">
                    <div class="as_padderBottom40 text-center">
                        <h1 class="as_heading">Get In Touch</h1>
                        <p>Fill out the form below, and we will get back to you for your astrological consultation.</p>
                    </div>
                    <form id="contactForm">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <input type="text" name="subject" class="form-control" placeholder="Subject">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group">
                                    <textarea name="message" class="form-control" placeholder="Your Message" required></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 text-center">
                                <button type="submit" class="as_btn" id="submitBtn">Send Message</button>
                                <div id="formResponse" class="mt-3"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Map (Optional Placeholder) -->
<!-- <section class="as_map_wrapper">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d224345.8392319277!2d77.06889754725782!3d28.527280300000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd5b347eb62d%3A0x37205b71ba41ad64!2sNew%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1642150000000!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</section> -->

<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('submitBtn');
        const responseDiv = document.getElementById('formResponse');
        const formData = new FormData(this);

        btn.disabled = true;
        btn.innerText = 'Sending...';
        responseDiv.innerHTML = '';

        fetch('process-contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    responseDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                    document.getElementById('contactForm').reset();
                } else {
                    responseDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            })
            .catch(error => {
                responseDiv.innerHTML = `<div class="alert alert-danger">Something went wrong. Please try again.</div>`;
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerText = 'Send Message';
            });
    });
</script>

<?php include 'footer.php'; ?>