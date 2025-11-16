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
            <img src="../../Images/DOCTORS/Fatima-Hassan.webp" alt="Dr. Fatima Hassan">
            <div class="profile-text">
                <h1>About Dr. Fatima Hassan (Counsellor & Couples Counsellor at TheraPix Clinic)</h1>
                <p>
                    Dr. Fatima Hassan is a compassionate and experienced Counsellor specializing in relationship and
                    emotional well-being. She provides support for individuals and couples facing relationship
                    difficulties, stress, and emotional struggles.
                </p>
                <p>
                    With a client-centered approach, Dr. Fatima helps couples and individuals navigate communication
                    barriers, trust issues, and emotional conflicts. She integrates various therapeutic techniques,
                    including Emotionally Focused Therapy (EFT) and Cognitive Behavioral Therapy (CBT), to foster
                    healthier relationships and personal growth.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Expert in Relationship & Couples Therapy</h2>
            <p>
                Dr. Fatima specializes in helping couples build strong and meaningful connections. Her sessions focus on
                improving communication, resolving conflicts, and strengthening emotional bonds.
            </p>

            <h2>Personalized Counselling for Emotional Well-being</h2>
            <p>
                She provides tailored counseling for individuals dealing with stress, self-esteem issues, and emotional
                distress. Her goal is to empower clients to lead a balanced and fulfilling life.
            </p>

            <h2>Registered with Professional Bodies</h2>
            <p>
                Dr. Fatima Hassan is a certified member of the Pakistan Association for Counselling & Psychotherapy
                (PACP), ensuring ethical and professional therapeutic care.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Master's in Counselling Psychology (2019)</li>
                <li>💑 Emotionally Focused Therapy (EFT) for Couples</li>
                <li>🧠 Cognitive Behavioral Therapy (CBT) for Anxiety & Stress</li>
                <li>💬 Solution-Focused Brief Therapy (SFBT)</li>
                <li>👨‍👩‍👧 Family & Relationship Dynamics Training</li>
                <li>🧘 Mindfulness-Based Stress Reduction (MBSR)</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Fatima Hassan (Counsellor & Couples Counsellor)</h2>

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