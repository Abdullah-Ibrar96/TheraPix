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
            <img src="../../Images/DOCTORS/Hina-Javed.webp" alt="Dr. Hina Javed">
            <div class="profile-text">
                <h1>About Dr. Hina Javed (Counsellor & Couples Counsellor at TheraPix Clinic)</h1>
                <p>
                    Dr. Hina Javed is a compassionate and experienced counsellor specializing in relationship therapy
                    and emotional well-being. She helps individuals and couples navigate emotional challenges,
                    communication issues, and life transitions with tailored counseling strategies.
                </p>
                <p>
                    With years of experience, Dr. Hina provides a safe and supportive space where clients can explore
                    their thoughts and emotions. She integrates mindfulness techniques and evidence-based approaches
                    to promote personal growth and relationship healing.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Expert in Relationship & Emotional Counselling</h2>
            <p>
                Dr. Hina Javed specializes in helping adults manage emotional distress,
                relationship conflicts, and self-esteem issues. She provides personalized strategies
                to enhance communication and emotional resilience.
            </p>

            <h2>Experienced in Couples Therapy & Conflict Resolution</h2>
            <p>
                She offers structured therapy sessions for couples, helping them rebuild trust,
                improve communication, and develop healthy relationship dynamics.
            </p>

            <h2>Accredited & Professional</h2>
            <p>
                Dr. Hina Javed is a registered practitioner with the Pakistan Psychological Association (PPA),
                ensuring ethical and high-standard counseling services.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Master's Degree in Counselling Psychology</li>
                <li>💑 Certified Couples & Relationship Therapy</li>
                <li>🧠 Emotional Resilience & Stress Management Training</li>
                <li>🌿 Mindfulness-Based Cognitive Therapy (MBCT)</li>
                <li>📚 Advanced Communication & Conflict Resolution Skills</li>
                <li>🔬 Trauma-Informed Therapy</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Hina Javed (Counsellor & Couples Counsellor)</h2>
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
    <script src="../../JS/About.js"></script>
</body>

</html>