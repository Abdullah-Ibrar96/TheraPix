<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
   require "../../assets/navlink2.php";
   ?>">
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
            <img src="../../Images/DOCTORS/Hassan-Ali.webp" alt="Dr. Hassan Ali">
            <div class="profile-text">
                <h1>About Dr. Hassan Ali (EMDR Therapist for Adults at TheraPix Clinic)</h1>
                <p>
                    Dr. Hassan Ali is a certified EMDR (Eye Movement Desensitization and Reprocessing) Therapist
                    specializing
                    in trauma-focused therapy for adults. He has extensive experience in helping individuals overcome
                    PTSD,
                    anxiety, and distressing memories through evidence-based EMDR techniques.
                </p>
                <p>
                    With a compassionate and client-centered approach, Dr. Ali integrates mindfulness, cognitive
                    processing,
                    and exposure-based techniques to support individuals in achieving long-term emotional well-being.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Expert in Trauma & PTSD Therapy</h2>
            <p>
                Dr. Hassan specializes in EMDR therapy for individuals dealing with post-traumatic stress,
                phobias, and emotional distress. His approach is focused on desensitization and cognitive restructuring
                to help clients process traumatic experiences effectively.
            </p>

            <h2>Evidence-Based Treatment Methods</h2>
            <p>
                Dr. Ali combines EMDR with Cognitive Behavioral Therapy (CBT) and Acceptance & Commitment Therapy (ACT)
                to ensure a well-rounded and effective recovery process for his clients.
            </p>

            <h2>Registered with Professional Bodies</h2>
            <p>
                Dr. Hassan Ali is an accredited EMDR Therapist and a registered member of the
                Pakistan Psychological Association (PPA), ensuring ethical and professional practice.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Doctorate in Clinical Psychology (2019)</li>
                <li>👁️ Certified EMDR Therapist</li>
                <li>🧠 Trauma-Informed Cognitive Behavioral Therapy (CBT-T)</li>
                <li>💙 Somatic Therapy for PTSD</li>
                <li>🔍 Advanced Training in Anxiety & Phobia Treatment</li>
                <li>🧘‍♂️ Mindfulness-Based Stress Reduction (MBSR)</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Hassan Ali (EMDR Therapist for Adults)</h2>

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