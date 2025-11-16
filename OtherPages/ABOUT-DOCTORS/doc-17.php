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

    <!-- DOCTOR INFORMATION -->
    <div class="info-container">
        <div class="profile-container" data-aos="fade-up">
            <img src="../../Images/DOCTORS/Sana-Javed.webp" alt="Dr. Sana Javed">
            <div class="profile-text">
                <h1>About Dr. Sana Javed (Sleep Therapist / CBT-I Therapist at TheraPix Clinic)</h1>
                <p>
                    Dr. Sana Javed is an experienced Sleep Therapist specializing in **Cognitive Behavioral Therapy for
                    Insomnia (CBT-I)**.
                    She has helped countless adults struggling with sleep disorders, anxiety-related insomnia, and
                    disrupted sleep cycles.
                    Her evidence-based approach empowers individuals to regain restful sleep naturally.
                </p>
                <p>
                    With a deep understanding of sleep psychology, Dr. Javed integrates relaxation techniques,
                    behavioral interventions, and cognitive restructuring to ensure long-term sleep improvements.
                    Her patient-centered approach helps clients develop healthy sleep habits without reliance on
                    medication.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Sleep Disorder Specialist</h2>
            <p>
                Dr. Sana Javed specializes in treating **insomnia, sleep anxiety, and chronic sleep disorders**
                using Cognitive Behavioral Therapy for Insomnia (CBT-I). Her techniques focus on restoring
                natural sleep cycles through structured interventions.
            </p>

            <h2>Comprehensive Therapy Approach</h2>
            <p>
                With expertise in evidence-based sleep therapy, Dr. Javed tailors her sessions
                to meet each client's unique sleep challenges, ensuring **sustainable and lasting sleep improvements**.
            </p>

            <h2>Registered with Professional Bodies</h2>
            <p>
                Dr. Sana Javed is a registered member of the **Pakistan Psychological Association (PPA)**
                and follows internationally recognized ethical guidelines for sleep therapy.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Doctorate in Clinical Psychology (Sleep & Insomnia Specialization)</li>
                <li>🌙 Certified CBT-I Therapist (Cognitive Behavioral Therapy for Insomnia)</li>
                <li>💤 Sleep Hygiene & Behavioral Sleep Medicine Training</li>
                <li>🧘 Mindfulness-Based Stress Reduction (MBSR) for Sleep Disorders</li>
                <li>💡 Behavioral Activation Therapy for Insomnia</li>
                <li>🔬 Research & Training in Sleep Disorder Management</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Sana Javed (Sleep Therapist / CBT-I Therapist)</h2>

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