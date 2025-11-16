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
            <img src="../../Images/DOCTORS/Nadia-Rehman.webp" alt="Dr. Nadia Rehman">
            <div class="profile-text">
                <h1>About Dr. Nadia Rehman (Counsellor at TheraPix Clinic)</h1>
                <p>
                    Dr. Nadia Rehman is a compassionate and experienced Counsellor, specializing in mental health and
                    emotional well-being.
                    She provides personalized support to individuals facing stress, relationship issues, anxiety, and
                    personal challenges.
                </p>
                <p>
                    With a client-centered approach, Dr. Rehman integrates various therapeutic techniques, empowering
                    clients to develop self-awareness,
                    resilience, and emotional strength. She believes in fostering a safe and supportive environment for
                    healing and growth.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Specialist in Emotional Well-Being & Relationship Counseling</h2>
            <p>
                Dr. Nadia focuses on guiding individuals through emotional distress, helping them gain clarity and
                confidence in handling life’s challenges.
                She works with clients struggling with relationship issues, self-esteem, and stress management.
            </p>

            <h2>Personalized Counselling Approaches</h2>
            <p>
                She tailors her sessions using evidence-based practices such as Cognitive Behavioral Therapy (CBT),
                Solution-Focused Therapy (SFT), and
                Mindfulness techniques, ensuring each client receives customized care.
            </p>

            <h2>Registered with Professional Bodies</h2>
            <p>
                Dr. Nadia Rehman is a certified professional registered with the Pakistan Association for Counselling
                and Psychotherapy (PACP), ensuring
                ethical and high-quality counseling services.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Master's Degree in Psychology & Counselling</li>
                <li>🧠 Cognitive Behavioral Therapy (CBT) Certification</li>
                <li>💡 Solution-Focused Brief Therapy (SFBT) Training</li>
                <li>🧘‍♀️ Mindfulness-Based Stress Reduction (MBSR)</li>
                <li>💬 Advanced Relationship & Couples Therapy</li>
                <li>🌍 Cross-Cultural Counseling & Emotional Resilience</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Nadia Rehman (Counsellor)</h2>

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
    