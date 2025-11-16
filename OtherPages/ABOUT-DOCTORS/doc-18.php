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
            <img src="../../Images/DOCTORS/Amina-Tariq.webp" alt="Dr. Amina Tariq">
            <div class="profile-text">
                <h1>About Dr. Amina Tariq (Hypnotherapist & Women’s Counsellor at TheraPix Clinic)</h1>
                <p>
                    Dr. Amina Tariq is a compassionate and skilled Hypnotherapist and Women’s Counsellor specializing in
                    emotional well-being, confidence-building, and stress management for adult women.
                    She utilizes hypnosis and guided therapy techniques to help women overcome trauma, self-doubt, and
                    anxiety.
                </p>
                <p>
                    With years of experience in empowering women, Dr. Amina combines mindfulness techniques and
                    therapeutic counseling to support personal growth, self-acceptance, and emotional healing.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Women’s Mental Health & Hypnotherapy</h2>
            <p>
                Dr. Amina specializes in supporting adult women through emotional distress, confidence
                issues, past trauma, and anxiety by using a holistic approach that blends
                hypnotherapy with solution-focused counseling.
            </p>

            <h2>Empowerment & Confidence Coaching</h2>
            <p>
                Through guided hypnotherapy and cognitive techniques, she helps women build self-esteem,
                release negative thought patterns, and develop a stronger, more positive mindset.
            </p>

            <h2>Certified & Accredited Therapist</h2>
            <p>
                Dr. Amina Tariq is certified by the International Association for Hypnotherapy and
                is a registered practitioner with the Women’s Mental Health Network.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Doctorate in Psychology & Hypnotherapy (2020)</li>
                <li>🌀 Certified Clinical Hypnotherapist</li>
                <li>💬 Cognitive & Emotional Therapy for Women</li>
                <li>🌸 Mindfulness & Stress Reduction Therapy</li>
                <li>🧘‍♀️ Trauma-Informed Hypnotherapy</li>
                <li>💡 Self-Empowerment & Confidence Coaching</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Amina Tariq (Hypnotherapist & Women’s Counsellor)</h2>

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