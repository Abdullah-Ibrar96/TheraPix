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

    <!-- DOCTORS-INFORMATION -->
    <div class="info-container">
        <div class="profile-container" data-aos="fade-up">
            <img src="../../Images/DOCTORS/Faisal-Raza.webp" alt="Dr. Faisal Raza">
            <div class="profile-text">
                <h1>About Dr. Faisal Raza (Counsellor at TheraPix Clinic)</h1>
                <p>
                    Dr. Faisal Raza is an experienced Counsellor specializing in mental well-being, emotional support,
                    and personal development. He provides a safe space for individuals to explore their thoughts,
                    overcome challenges, and achieve mental clarity.
                </p>
                <p>
                    With years of experience in counseling, Dr. Faisal is skilled in guiding individuals through stress,
                    relationship issues, and self-esteem concerns. His approach integrates mindfulness and
                    solution-focused
                    techniques to support positive mental health.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Experienced Counsellor for Personal Growth</h2>
            <p>
                Dr. Faisal specializes in helping individuals navigate life challenges, manage emotions,
                and build resilience. His sessions are designed to provide practical tools for self-improvement.
            </p>

            <h2>Professional Guidance & Support</h2>
            <p>
                Using evidence-based counseling techniques, Dr. Faisal tailors his sessions to meet the unique
                needs of each individual, ensuring meaningful and lasting progress.
            </p>

            <h2>Registered with Professional Bodies</h2>
            <p>
                Dr. Faisal Raza is a certified Counsellor, recognized by the Pakistan Psychological Association (PPA),
                upholding the highest standards of ethical practice.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Master's in Counselling Psychology</li>
                <li>🧠 Cognitive Behavioral Therapy (CBT)</li>
                <li>💙 Mindfulness-Based Stress Reduction (MBSR)</li>
                <li>🌿 Positive Psychology & Well-being Coaching</li>
                <li>👨‍👩‍👧‍👦 Relationship & Family Counseling</li>
                <li>🔬 Emotional Intelligence & Personal Development</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Faisal Raza (Counsellor)</h2>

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
    <script src="../../JS/About.js"></script>
</body>

</html>