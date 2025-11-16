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
            <img src="../../Images/DOCTORS/Sadia-Malik.webp" alt="Dr. Sadia Malik">
            <div class="profile-text">
                <h1>About Dr. Sadia Malik (Senior Clinical Psychologist at TheraPix Clinic)</h1>
                <p>
                    Dr. Sadia Malik is a compassionate and highly experienced Clinical Psychologist with a passion for
                    mental health and emotional well-being. She specializes in Trauma Therapy, Dialectical Behavior
                    Therapy (DBT),
                    and Mindfulness-Based Interventions to help individuals navigate life’s challenges.
                </p>
                <p>
                    Dr. Malik has worked with diverse age groups, providing culturally sensitive therapy. She believes
                    in fostering self-awareness and emotional resilience through a holistic and client-centered
                    approach to mental health care.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Expert in Adult & Adolescent Mental Health</h2>
            <p>
                Dr. Sadia specializes in managing stress, anxiety, depression, and trauma using evidence-based
                therapeutic techniques. She helps clients develop self-confidence and emotional stability through
                personalized therapy sessions.
            </p>

            <h2>Personalized Therapy & Counseling</h2>
            <p>
                With a wealth of experience in Cognitive Behavioral Therapy (CBT) and Dialectical Behavior Therapy
                (DBT),
                Dr. Malik tailors her approach to fit each individual's unique psychological needs.
            </p>

            <h2>Accredited & Highly Experienced Professional</h2>
            <p>
                Dr. Sadia Malik is a certified Clinical Psychologist and a member of the Pakistan Psychological
                Association (PPA), ensuring ethical and professional mental health services.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Ph.D. in Clinical Psychology (2020)</li>
                <li>🧠 Certified in Dialectical Behavior Therapy (DBT)</li>
                <li>💙 Trauma-Informed Therapy Specialist</li>
                <li>🌿 Mindfulness-Based Cognitive Therapy (MBCT)</li>
                <li>👨‍👩‍👧‍👦 Specialist in Family & Relationship Counseling</li>
                <li>🔬 Expertise in Anxiety & Stress Management</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Sadia Malik (Clinical Psychologist)</h2>

           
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