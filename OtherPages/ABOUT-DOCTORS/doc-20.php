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
            <img src="../../Images/DOCTORS/Hassan-Raza.webp" alt="Dr. Hassan Raza">
            <div class="profile-text">
                <h1>About Dr. Hassan Raza (Hypnotherapist / CBT-I Therapist for Adults)</h1>
                <p>
                    Dr. Hassan Raza is an experienced **Hypnotherapist** and **CBT-I Therapist** specializing in
                    adult mental health and sleep disorders. His expertise lies in treating insomnia, stress,
                    and anxiety through evidence-based techniques.
                </p>
                <p>
                    Dr. Raza combines **Cognitive Behavioral Therapy for Insomnia (CBT-I)** with **clinical hypnosis**
                    to help clients regain control over their sleep patterns and mental well-being. His approach is
                    client-centered, ensuring personalized therapy sessions tailored to each individual’s needs.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Expert in Hypnotherapy & CBT-I</h2>
            <p>
                Dr. Hassan specializes in treating **sleep disorders, anxiety, and stress** through a combination of
                **hypnotherapy** and **CBT-I (Cognitive Behavioral Therapy for Insomnia)**. His focus is on helping
                individuals achieve **better sleep quality and emotional balance**.
            </p>

            <h2>Personalized Therapy Sessions</h2>
            <p>
                With expertise in **hypnosis and behavioral therapy**, Dr. Raza tailors treatment plans for **chronic
                insomnia, phobias, and stress management**, ensuring effective and long-term results.
            </p>

            <h2>Registered with Professional Bodies</h2>
            <p>
                Dr. Hassan Raza is a **certified Hypnotherapist and CBT-I practitioner**, registered with the
                **International Society of Hypnosis (ISH)** and the **Pakistan Association of Cognitive Therapists
                (PACT)**.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Certified Hypnotherapist (2020)</li>
                <li>🧠 Cognitive Behavioral Therapy for Insomnia (CBT-I)</li>
                <li>💤 Advanced Sleep Therapy Training</li>
                <li>🌿 Mindfulness-Based Stress Reduction (MBSR)</li>
                <li>🌀 Clinical Hypnosis for Trauma & PTSD</li>
                <li>📖 Neuro-Linguistic Programming (NLP) Practitioner</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Hassan Raza (Hypnotherapist / CBT-I Therapist)</h2>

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
            <p><i class="fas fa-map-marker-alt"></i> Available for Online Consultations & In-Person Sessions in
                Karachi.</p>
            <p class="e-b01"><i class="fas fa-envelope"></i> <b>Email:</b> enquiries@MindBalanceClinic.co.pak</p>
            <p><i class="fas fa-phone"></i> <b>Call us:</b> +92-321-9876543</p>
            <p>Mind Balance Therapy Clinic, Block 7, Gulshan-e-Iqbal, Karachi, Pakistan</p>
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