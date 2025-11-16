<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Get in touch with TheraPix Clinic. Find our contact details, address, and email for inquiries.">
    <meta name="keywords"
        content="therapy clinic contact, mental health support, Zara Therapy location, call therapist, email therapy clinic">
      <?php
   require "assets/navlinks.php";
   ?>
    <link rel="stylesheet" href="Css/contact.css">
    <!----------------------Websites's Title------------------------>
    <title>TheraPix Clinic</title>

</head>

<body>
     <?php
   require "assets/navbar.php";
   ?>
    <!----------------------Nav bar complete------------------------>


    <div class="container-fluid get-intro py-5" data-aos="fade-up">
        <div class="overlay">
            <h1 class="text-white text-center">Connect With Us – We're Here to Help!</h1>
            <p class="text-white text-center">Have questions or need guidance? We're here to listen and assist you.
                Reach out to book an appointment or get the support you need.</p>
            <a href="appoinment.php"  class="btn btn-success mt-3">Book an appointment</a>
        </div>
    </div>



    <div class="container py-5 text-center form-container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form method="POST" action="assets/contact_process.php">
    <div class="mb-3">
        <input type="text" name="name" class="form-control no-focus fs-5" placeholder="Full Name" required>
    </div>
    <div class="mb-3">
        <input type="email" name="email" class="form-control no-focus fs-5" placeholder="Email Address" required>
    </div>
    <div class="mb-3">
        <input type="tel" name="phone" class="form-control no-focus fs-5" placeholder="Phone Number" required>
    </div>
    <div class="mb-3 custom-select-wrapper">
        <select name="reason" class="form-control no-focus fs-5 text-secondary" required>
            <option selected disabled>Reason for Contact</option>
            <option>Appointment Request</option>
            <option>General Inquiry</option>
            <option>Billing Question</option>
            <option>Medical Concern</option>
            <option>Other</option>
        </select>
        <i class="fas fa-chevron-down"></i>
    </div>

    <div class="mb-3">
        <textarea name="message" class="form-control no-focus fs-5" rows="4" placeholder="Your Message" required></textarea>
    </div>
    <div class="form-check mb-3 text-start">
        <input class="form-check-input no-focus" type="checkbox" id="privacyPolicy" required>
        <label class="form-check-label" for="privacyPolicy">I've read and accept the privacy policy</label>
    </div>
    <button type="submit" class="btn btn-primary sbtn">Submit</button>
</form>

            </div>
        </div>

    </div>

    <!-- Google Map -->
     <section class="g-sec text-center">
    <div class="container google" data-aos="fade-up">
        <h2 class="heading">Find Us</h2>
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?..." width="100%" height="400" style="border:0;"
                allowfullscreen="" loading="lazy"></iframe>
            <div class="map-overlay">📍 Visit our clinic for personalized care</div>
        </div>
    </div>
</section>
    <!-- FAQ Section -->
     <section class="faq-sec">
    <div class="container my-5 " data-aos="fade-up">
        <div class="d-flex justify-content-center">
            <h2 class="heading faq-head">Frequently Asked Questions</h2>
        </div>
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq1">1. What are your clinic hours of operation?</button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Monday - Friday: 9:00 AM – 6:00 PM, Saturday: 10:00 AM – 4:00 PM,
                        Sunday: Closed</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq2">2. Where is the clinic located?</button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">TheraPix Clinic, XYZ Street, City, Country</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq3">3. Do I need an appointment before visiting?</button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Yes, appointments are recommended to ensure availability, but walk-ins
                        are also welcome.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq4">4. What types of therapy do you offer?</button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">We offer individual therapy, couples therapy, and group therapy
                        sessions.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq5">5. Do you accept insurance?</button>
                </h2>
                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Yes, we accept most major insurance plans. Please contact us for more
                        details.</div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- CTA Section -->
    <div class="container text-center my-5 cta-sec" data-aos="fade-up" data-aos-delay="100">
        <h2 class="heading">Ready to take the first step towards healing?</h2>
        <p>Call us, visit our clinic, or send us a message – we're here for you.💙</p>
        <div class="d-flex justify-content-center gap-3 mt-4">
            <button class="btn btn-primary custom-btn text-white">
                <i class="fas fa-phone-alt"></i> Call Now
            </button>
            <button class="btn btn-primary custom-btn text-white">
                <i class="fas fa-calendar-check"></i><a href="appoinment.php" >Book an Appointment</a>
            </button>
            <button class="btn btn-primary custom-btn text-white">
                <i class="fas fa-comment-dots"></i> Send a Message
            </button>
        </div>



    </div>
    <!----------------------Footer start------------------------>
     <?php
   require "assets/footer.php";
   ?>
    <!----------------------Footer complete------------------------>

    <!-----------------------External JavaScript link-------------------->
    <?php
   require "assets/footerlink.php";
   ?>

    <!-----------------------Internal JavaScript link-------------------->
    <script src="JS/About.js"></script>
</body>

</html>