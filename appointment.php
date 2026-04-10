<?php 
require_once "config.php";
$page_title = "Book Appointment - Acharya Rajeev Kaushik";
$current_page = "appointments";
include 'header.php'; 
?>
       <section class="as_breadcrum_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h1>Appointments</h1> 
                        <ul class="breadcrumb"> 
                            <li><a href="index.php">Home</a></li>
                            <li>Appointments</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
       
       <section class="as_appointment_wrapper as_padderBottom40 as_padderTop50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h1 class="as_heading">Schedule Your Consultation</h1>
                        <p class="as_font14 as_padderBottom50 as_padderTop20">Get personalized guidance from Acharya Rajeev Kaushik. Fill the form below to book your slot.</p>
                        
                        <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                            <div class="alert alert-success">Your appointment request has been submitted successfully! We will contact you soon.</div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-10 offset-lg-1 col-md-10 offset-md-1 col-sm-12">
                        <form class="as_appointment_form" action="process-appointment.php" method="POST">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <input type="text" name="name" placeholder="Full Name" class="form-control" required>
                                        <span><img src="assets/images/svg/user1.svg" alt=""></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="date" name="date" class="form-control" required>
                                        <span><img src="assets/images/svg/calendar.svg" alt=""></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" name="phone" placeholder="Phone Number" class="form-control" required>
                                        <span><img src="assets/images/svg/phone1.svg" alt=""></span>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Email Address" class="form-control">
                                        <span><img src="assets/images/svg/mail1.svg" alt=""></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="time" name="time" class="form-control">
                                        <span><img src="assets/images/svg/clock.svg" alt=""></span>
                                    </div>
                                    <div class="form-group">
                                        <div class="as_select_box">
                                            <select name="service" class="form-control">
                                                <option value="">Select Service</option>
                                                <option value="Talk to Astrologer">Talk to Astrologer</option>
                                                <option value="Marriage Problem">Marriage Problem</option>
                                                <option value="Career Astrology">Career Astrology</option>
                                                <option value="Vastu Consultation">Vastu Consultation</option>
                                                <option value="Business Astrology">Business Astrology</option>
                                            </select>
                                        </div> 
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group as_padderBottom10">
                                        <textarea name="message" class="form-control" placeholder="Tell us about your problem..."></textarea>
                                    </div>
                                    <button type="submit" class="as_btn">Book Appointment</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
       </section> 
<?php include 'footer.php'; ?>
