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
            <img src="../../Images/DOCTORS/Azaan-Sikander.webp" alt="Dr. Azaan Sikander">
            <div class="profile-text">
                <h1>About Dr. Azaan Sikander (Counsellor & Couples Counsellor at TheraPix Clinic)</h1>
                <p>
                    Dr. Azaan Sikander is a compassionate and experienced Counsellor specializing in adult mental health
                    and relationship therapy.
                    With a deep understanding of emotional well-being, he provides a safe and supportive space for
                    individuals and couples.
                </p>
                <p>
                    Dr. Sikander focuses on communication enhancement, conflict resolution, and emotional intelligence.
                    His approach integrates evidence-based therapies to help individuals navigate personal struggles and
                    improve relationship dynamics.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Expert in Individual & Couples Counseling</h2>
            <p>
                Dr. Azaan specializes in guiding adults through emotional difficulties, stress, and relationship
                challenges.
                He uses a tailored approach to help clients build resilience, strengthen relationships, and enhance
                overall well-being.
            </p>

            <h2>Skilled Therapy Approaches</h2>
            <p>
                Dr. Sikander utilizes Emotion-Focused Therapy (EFT), Cognitive Behavioral Therapy (CBT), and
                Relationship Coaching
                to foster meaningful and lasting change in individuals and couples.
            </p>

            <h2>Registered with Professional Bodies</h2>
            <p>
                Dr. Azaan Sikander is a registered member of the Pakistan Association for Couples Therapy (PACT),
                ensuring high ethical standards and professional excellence.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Doctorate in Counseling Psychology (2021)</li>
                <li>💑 Certified in Couples Therapy & Relationship Coaching</li>
                <li>🧠 Cognitive Behavioral Therapy (CBT) for Relationship Stress</li>
                <li>❤️ Emotion-Focused Therapy (EFT) for Couples</li>
                <li>📖 Mindfulness & Stress Reduction Techniques</li>
                <li>👨‍👩‍👧‍👦 Family Therapy & Conflict Mediation</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Azaan Sikander (Counsellor & Couples Counsellor)</h2>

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
    