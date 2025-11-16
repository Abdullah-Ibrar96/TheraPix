<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <?php
   require "../../assets/navlink2.php";
   ?>
    <!----------------------Websites's Title------------------------>
    <title>TheraPix Clinic</title>

</head>

<body>
 <?php
   require "../../assets/navbar2.php";
   ?>
    <!----------------------Nav bar complete------------------------>

    <!-- DOCTOR'S INFORMATION -->
    <div class="info-container">
        <div class="profile-container" data-aos="fade-up">
            <img src="../../Images/DOCTORS/Bilal-Haider.webp" alt="Dr. Bilal Haider">
            <div class="profile-text">
                <h1>About Dr. Bilal Haider (Professional Counsellor at TheraPix Clinic)</h1>
                <p>
                    Dr. Bilal Haider is an experienced Counsellor specializing in mental well-being and emotional
                    support.
                    He provides compassionate guidance and evidence-based counseling to individuals struggling with
                    stress,
                    anxiety, depression, and life transitions.
                </p>
                <p>
                    With a client-centered approach, Dr. Haider helps individuals develop coping mechanisms,
                    improve self-awareness, and achieve personal growth. His sessions are tailored to the unique needs
                    of each client,
                    ensuring a supportive and effective therapeutic journey.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Expert in Mental Health & Emotional Well-being</h2>
            <p>
                Dr. Bilal specializes in stress management, self-confidence building, and relationship counseling.
                He empowers individuals to regain emotional stability and build resilience through effective counseling
                techniques.
            </p>

            <h2>Comprehensive Counseling Approaches</h2>
            <p>
                With expertise in various counseling strategies, Dr. Haider offers a safe space for individuals
                to explore their thoughts and emotions while developing healthier perspectives on life challenges.
            </p>

            <h2>Certified & Recognized Professional</h2>
            <p>
                Dr. Bilal Haider is a registered member of the Pakistan Psychological Association (PPA),
                ensuring adherence to ethical standards and high-quality mental health care.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Master's in Counseling Psychology (2020)</li>
                <li>🧠 Cognitive Behavioral Therapy (CBT) Certification</li>
                <li>💙 Mindfulness-Based Stress Reduction (MBSR)</li>
                <li>🌿 Emotional Intelligence & Resilience Training</li>
                <li>👨‍👩‍👧‍👦 Family & Relationship Counseling</li>
                <li>🔬 Trauma-Informed Counseling</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Bilal Haider (Professional Counsellor)</h2>

            <form method="POST" action="../../assets/appointment_process.php">
    <label>Your Full Name*</label>
    <input type="text" name="full_name" placeholder="Your Full Name" required>

    <label>Email*</label>
    <input type="email" name="email" placeholder="Email" required>

    <label>Phone</label>
    <input type="text" name="phone" placeholder="Phone">

    <label>Service Required *</label>
    <select name="service_required" required>
        <option value="" disabled selected>Please Select</option>
        <option>Therapy Session</option>
        <option>Consultation</option>
        <option>Other</option>
    </select>

    <label>Message*</label>
    <textarea name="message" placeholder="Write your message here..." required></textarea>

    <label>Type of Appointment</label>
    <select name="appointment_type" required>
        <option value="" disabled selected>Please Select</option>
        <option>Online</option>
        <option>Face to Face</option>
        <option>Either</option>
    </select>

    <label>How did you find out about us?</label>
    <textarea name="referral_source" placeholder="Type here..."></textarea>

    <button type="submit">CONTACT US NOW</button>
</form>
        </div>

        <div class="contact-info">
            <p><i class="fas fa-map-marker-alt"></i> Clinic locations throughout Karachi, Online & Surrounding
                areas.</p>
                <p class="e-b01"><i class="fas fa-envelope"></i> <b>Email:</b> enquiries@TheraPixClinic.co.pak</p>
            <p><i class="fas fa-phone"></i> <b>Call us:</b> +92-123-4567890</p>
            <p>TheraPix Clinic, Building No. 12, Block 5, Clifton, Karachi, Pakistan</p>
        </div>
    </div>
         <!----------------------Footer start------------------------>
        <?php
   require "../../assets/footer2.php";
   ?>
        <!----------------------Footer complete------------------------>
           <!-----------------------External JavaScript link-------------------->
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS animation JS-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <!-----------------------Internal JavaScript link-------------------->
    <script src="../..//JS/About.js"></script>
</body>

</html>
    