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
            <img src="../../Images/DOCTORS/Saira-Iqbal.webp" alt="Dr. Saira Iqbal">
            <div class="profile-text">
                <h1>About Dr. Saira Iqbal (CBT Therapist for Adults at TheraPix Clinic)</h1>
                <p>
                    Dr. Saira Iqbal is a highly skilled CBT therapist specializing in adult mental health care.
                    She has extensive experience in treating anxiety, depression, and stress-related disorders
                    using evidence-based psychological interventions.
                </p>
                <p>
                    With a compassionate and client-centered approach, Dr. Iqbal tailors therapy plans to each
                    individual,
                    ensuring effective, long-term emotional well-being. She integrates cognitive-behavioral techniques
                    to
                    help clients manage negative thoughts and develop healthier coping mechanisms.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Expert in Adult Mental Health</h2>
            <p>
                Dr. Saira focuses on providing therapy for adults experiencing anxiety, depression, and work-related
                stress.
                She specializes in Cognitive Behavioral Therapy (CBT) to assist individuals in overcoming negative
                thinking
                patterns and emotional distress.
            </p>

            <h2>Holistic & Evidence-Based Approaches</h2>
            <p>
                With a deep understanding of psychological interventions, Dr. Iqbal offers structured therapy sessions
                designed
                to create positive behavioral changes and enhance emotional well-being.
            </p>

            <h2>Accredited & Recognized Professional</h2>
            <p>
                Dr. Saira Iqbal is a registered CBT therapist with the Pakistan Psychological Association (PPA),
                adhering to the highest ethical and professional standards.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Master's in Clinical Psychology (2018)</li>
                <li>🧠 Certified Cognitive Behavioral Therapist (CBT)</li>
                <li>💙 Training in Mindfulness-Based Cognitive Therapy (MBCT)</li>
                <li>🌱 Specialized in Stress Management & Anxiety Disorders</li>
                <li>🔍 Trauma-Focused CBT Certification</li>
                <li>📘 Psychotherapy for Mood Disorders</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Saira Iqbal (CBT Therapist for Adults)</h2>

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