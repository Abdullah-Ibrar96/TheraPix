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
            <img src="../../Images/DOCTORS/Mariam-Javed.webp" alt="Dr. Mariam Javed">
            <div class="profile-text">
                <h1>About Dr. Mariam Javed (Counsellor at TheraPix Clinic)</h1>
                <p>
                    Dr. Mariam Javed is an experienced Counsellor specializing in emotional well-being, personal
                    development,
                    and mental health support. She provides guidance through various life challenges, helping clients
                    achieve
                    clarity, confidence, and emotional balance.
                </p>
                <p>
                    With a compassionate and client-centered approach, Dr. Mariam integrates Cognitive Behavioral
                    Therapy (CBT)
                    and Solution-Focused Therapy to support individuals facing stress, relationship issues, anxiety, and
                    self-esteem challenges.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Experienced in Individual & Family Counselling</h2>
            <p>
                Dr. Mariam specializes in supporting individuals and families through personal growth, conflict
                resolution,
                and emotional well-being. Her focus is on guiding clients toward positive changes in their personal and
                professional lives.
            </p>

            <h2>Tailored Therapy & Guidance</h2>
            <p>
                Dr. Mariam uses evidence-based therapeutic techniques, including Mindfulness and Cognitive Behavioral
                Therapy,
                ensuring each session is personalized to meet the client's unique needs.
            </p>

            <h2>Certified Professional</h2>
            <p>
                Dr. Mariam Javed is a certified member of the Pakistan Counselling & Psychological Association (PCPA),
                maintaining high ethical standards in practice.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Master's in Counselling Psychology</li>
                <li>🧠 Cognitive Behavioral Therapy (CBT) Certification</li>
                <li>💙 Solution-Focused Brief Therapy (SFBT) Training</li>
                <li>🌿 Mindfulness-Based Stress Reduction (MBSR)</li>
                <li>👨‍👩‍👧‍👦 Family & Relationship Counselling</li>
                <li>🔬 Emotional Resilience & Well-Being Coaching</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Mariam Javed (Counsellor)</h2>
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