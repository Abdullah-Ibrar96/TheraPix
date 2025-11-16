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
            <img src="../../Images/DOCTORS/Farah-Anwar.webp" alt="Dr. Farah Anwar">
            <div class="profile-text">
                <h1>About Dr. Farah Anwar (EMDR Therapist for Adults)</h1>
                <p>
                    Dr. Farah Anwar is a highly skilled **EMDR Therapist** specializing in trauma recovery and emotional
                    well-being.
                    She has extensive experience in helping adults overcome PTSD, anxiety, and emotional distress
                    through
                    Eye Movement Desensitization and Reprocessing (EMDR) therapy.
                </p>
                <p>
                    With a deep understanding of trauma-related conditions, Dr. Farah applies evidence-based therapies
                    to support
                    clients in their journey toward healing and resilience. Her compassionate approach ensures that each
                    individual
                    receives personalized care tailored to their unique experiences.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Specialist in Trauma Therapy</h2>
            <p>
                Dr. Farah Anwar specializes in **EMDR Therapy** to assist individuals dealing with past traumatic
                experiences,
                anxiety, and stress disorders. Her goal is to help clients reprocess traumatic memories in a safe and
                structured manner.
            </p>

            <h2>Holistic Healing & Emotional Support</h2>
            <p>
                By integrating EMDR with mindfulness-based techniques, Dr. Farah provides **comprehensive emotional
                healing** that
                empowers individuals to regain confidence and mental well-being.
            </p>

            <h2>Certified & Accredited Professional</h2>
            <p>
                Dr. Farah is a **certified EMDR Therapist** and a member of the **Pakistan Psychological Association
                (PPA)**, ensuring
                the highest standards of professional care and ethical practice.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Doctorate in Clinical Psychology (2018)</li>
                <li>🧠 Certified EMDR Therapy Practitioner</li>
                <li>💙 Trauma-Focused Cognitive Behavioral Therapy (TF-CBT)</li>
                <li>🌿 Mindfulness-Based Stress Reduction (MBSR)</li>
                <li>👩‍⚕️ Advanced Training in PTSD & Anxiety Disorders</li>
                <li>🔬 Neurobiological Approaches to Trauma Healing</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Farah Anwar (EMDR Therapist for Adults)</h2>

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
            <p><i class="fas fa-map-marker-alt"></i> Available for sessions in **Lahore, Karachi, and Online.**</p>
            <p class="e-b01"><i class="fas fa-envelope"></i> <b>Email:</b> farahanwar@traumatherapy.co.pak</p>
            <p><i class="fas fa-phone"></i> <b>Call us:</b> +92-987-6543210</p>
            <p>Trauma Recovery Clinic, DHA Phase 6, Lahore, Pakistan</p>
        </div>
    </div>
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