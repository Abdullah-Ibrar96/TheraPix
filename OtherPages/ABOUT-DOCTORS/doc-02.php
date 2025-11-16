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
            <img src="../../Images/DOCTORS/Ayesha-Butt.webp" alt="Dr. Ayesha Butt">
            <div class="profile-text">
                <h1>About Dr. Ayesha Butt (Senior Clinical Psychologist at TheraPix Clinic)</h1>
                <p>
                    Dr. Ayesha Butt is a dedicated Clinical Psychologist with over a decade of experience in mental
                    health counseling. She specializes in evidence-based therapies such as Cognitive Behavioral Therapy
                    (CBT)
                    and Dialectical Behavior Therapy (DBT) to help individuals overcome emotional and psychological
                    challenges.
                </p>
                <p>
                    Dr. Ayesha has worked with individuals of all ages, supporting their journey toward better mental
                    health. She believes in a client-centered approach, where therapy is tailored to each person’s
                    unique needs to foster resilience and emotional well-being.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Helping Individuals of All Ages Thrive</h2>
            <p>
                Dr. Ayesha is an expert in treating a wide range of mental health concerns, including stress,
                anxiety, depression, and trauma. Through a compassionate and holistic approach, she guides
                individuals toward a more fulfilling life.
            </p>

            <h2>Personalized Therapy for Meaningful Change</h2>
            <p>
                With years of experience in various therapeutic modalities, Dr. Ayesha customizes treatment
                plans to meet the unique needs of each client. Her goal is to empower individuals with the
                tools needed for long-term emotional wellness.
            </p>

            <h2>Accredited & Trusted Professional</h2>
            <p>
                Dr. Ayesha Butt is a registered Clinical Psychologist with the Pakistan Psychological Association (PPA),
                ensuring the highest level of professional and ethical practice in the field of mental health.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Ph.D. in Clinical Psychology (2021)</li>
                <li>🧠 Certified in Cognitive Behavioral Therapy (CBT)</li>
                <li>💙 Expert in Dialectical Behavior Therapy (DBT)</li>
                <li>🌿 Trained in Mindfulness-Based Cognitive Therapy (MBCT)</li>
                <li>👨‍👩‍👧‍👦 Specialized in Trauma & PTSD Therapy</li>
                <li>🔬 Experience in Neurodiverse & Autism Spectrum Therapy</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Ayesha Butt (Clinical Psychologist)</h2>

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
 
     <!-----------------------Internal Java Script link-------------------->
     <script src="../../JS/About.js"></script>
 </body>
 
 </html>
