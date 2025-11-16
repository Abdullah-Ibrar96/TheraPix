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
  
<body>
   <?php
   require "../../assets/navbar2.php";
   ?>
    <!----------------------Nav bar complete------------------------>

    <!-- DOCTORS-INFORMATION -->
    <div class="info-container">
        <div class="profile-container" data-aos="fade-up">
            <img src="../../Images/DOCTORS/Umar-Farooq.webp" alt="Dr. Umar Farooq">
            <div class="profile-text">
                <h1>About Dr. Umar Farooq (Senior Clinical Psychologist at TheraPix Clinic)</h1>
                <p>
                    Dr. Umar Farooq is a highly experienced Clinical Psychologist with a strong background in mental
                    health care. He specializes in Cognitive Behavioral Therapy (CBT) and Dialectical Behavior Therapy
                    (DBT),
                    providing personalized therapy sessions for individuals dealing with stress, anxiety, and emotional
                    challenges.
                </p>
                <p>
                    With years of expertise in working with diverse populations, Dr. Farooq emphasizes evidence-based
                    techniques to promote emotional well-being, self-awareness, and resilience in his clients.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Child, Adolescent & Adult Psychologist</h2>
            <p>
                Dr. Umar specializes in helping individuals navigate mental health challenges through
                Cognitive Behavioral Therapy and Mindfulness-Based Therapy. His approach fosters emotional
                stability and long-term recovery.
            </p>

            <h2>Expert in Therapy & Counseling</h2>
            <p>
                With extensive training in psychotherapy and counseling techniques, Dr. Farooq customizes
                each session to best support the unique needs of his clients, ensuring effective and meaningful
                progress.
            </p>

            <h2>Certified & Registered Professional</h2>
            <p>
                Dr. Umar Farooq is a registered Clinical Psychologist with the Pakistan Psychological Association (PPA),
                adhering to the highest ethical and professional standards in psychological care.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Ph.D. in Clinical Psychology (2020)</li>
                <li>🧠 Cognitive Behavioral Therapy (CBT) Specialist</li>
                <li>💙 Dialectical Behavior Therapy (DBT)</li>
                <li>🌿 Mindfulness-Based Cognitive Therapy (MBCT)</li>
                <li>👨‍👩‍👧‍👦 Family & Couples Counseling</li>
                <li>🔬 Neuropsychological Assessments & Therapy</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Umar Farooq (Clinical Psychologist)</h2>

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
            <p><i class="fas fa-phone"></i> <b>Call us:</b> +92-321-9876543</p>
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
