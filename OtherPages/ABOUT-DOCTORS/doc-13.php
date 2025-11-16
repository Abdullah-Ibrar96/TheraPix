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
            <img src="../../Images/DOCTORS/Kamran-Zafar.webp" alt="Dr. Kamran Zafar">
            <div class="profile-text">
                <h1>About Dr. Kamran Zafar (CBT Therapist for Children & Adults)</h1>
                <p>
                    Dr. Kamran Zafar is an experienced CBT Therapist specializing in the treatment of anxiety,
                    depression,
                    and behavioral issues in both children and adults. His evidence-based approach helps clients develop
                    coping strategies and regain emotional balance.
                </p>
                <p>
                    With a strong background in Cognitive Behavioral Therapy (CBT), Dr. Zafar tailors therapy sessions
                    to individual needs, ensuring that each client receives the most effective treatment plan.
                    He is passionate about mental well-being and dedicated to providing a supportive environment
                    for all his clients.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Expert in Child & Adult Cognitive Therapy</h2>
            <p>
                Dr. Kamran Zafar specializes in addressing emotional and psychological challenges in children and
                adults,
                helping them overcome anxiety, stress, trauma, and behavioral difficulties through CBT techniques.
            </p>

            <h2>Personalized Therapy & Counseling</h2>
            <p>
                His treatment approach is tailored to the unique needs of each individual, ensuring
                effective therapy that fosters long-term mental health stability.
            </p>

            <h2>Professional Accreditation</h2>
            <p>
                Dr. Kamran Zafar is a certified CBT Therapist and registered with the Pakistan Association of Clinical
                Psychologists (PACP),
                adhering to the highest ethical and professional standards.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 MSc in Clinical Psychology</li>
                <li>🧠 Certified Cognitive Behavioral Therapist (CBT)</li>
                <li>💡 Training in Dialectical Behavior Therapy (DBT)</li>
                <li>🌱 Certified in Mindfulness-Based Cognitive Therapy (MBCT)</li>
                <li>👨‍👩‍👦 Specialist in Child & Adolescent Therapy</li>
                <li>📚 Advanced Behavioral Therapy Techniques</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Kamran Zafar (CBT Therapist)</h2>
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
            <p><i class="fas fa-map-marker-alt"></i> Available for consultations in Karachi, Lahore, and Online
                Sessions.</p>
            <p class="e-b01"><i class="fas fa-envelope"></i> <b>Email:</b> contact@MindBalanceClinic.com</p>
            <p><i class="fas fa-phone"></i> <b>Call us:</b> +92-987-6543210</p>
            <p>Mind Balance Therapy Clinic, Block 6, Gulshan-e-Iqbal, Karachi, Pakistan</p>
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