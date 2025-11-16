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
            <img src="../../Images/DOCTORS/Faisal-Khan.webp" alt="Dr. Faisal Khan">
            <div class="profile-text">
                <h1>About Dr. Faisal Khan (Sports Psychologist for Adults, Children & Sport Teams)</h1>
                <p>
                    Dr. Faisal Khan is a highly experienced Sports Psychologist specializing in mental performance
                    coaching for athletes, teams, and sports professionals. He helps individuals build resilience,
                    enhance focus, and overcome performance anxiety.
                </p>
                <p>
                    With a strong background in sports psychology, Dr. Faisal has worked with elite athletes,
                    sports academies, and professional teams to optimize mental strength and competitive performance.
                </p>
            </div>
        </div>

        <div class="specialization" data-aos="fade-up" data-aos-delay="100">
            <h2>Expert in Performance & Mental Resilience</h2>
            <p>
                Dr. Faisal provides specialized mental training for athletes to enhance confidence, manage stress,
                and improve game-day focus. His approach is tailored for both individual players and team dynamics.
            </p>

            <h2>Techniques for Athletes & Teams</h2>
            <p>
                Using a blend of Cognitive Behavioral Techniques and Mindfulness Training, Dr. Faisal ensures
                athletes develop mental toughness, maintain composure under pressure, and achieve peak performance.
            </p>

            <h2>Registered with Professional Bodies</h2>
            <p>
                Dr. Faisal Khan is an accredited member of the International Society of Sport Psychology (ISSP)
                and the Pakistan Psychological Association (PPA), ensuring ethical and evidence-based practices.
            </p>

            <h2>Qualifications & Training ⬇</h2>
            <ul class="qual-list">
                <li>🎓 Doctorate in Sports Psychology (2021)</li>
                <li>🏅 Certified Mental Skills Trainer for Athletes</li>
                <li>🧠 Cognitive Behavioral Techniques for Performance</li>
                <li>🧘‍♂️ Mindfulness & Visualization Training</li>
                <li>🏋️‍♂️ Sports Team Psychology & Coaching Strategies</li>
                <li>⚽ Specialist Training – Football & Cricket Psychology</li>
            </ul>
        </div>
    </div>

    <!-- CONTACT-FORM -->
    <div class="contact-container container-xxl" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-form">
            <h2>Contact Dr. Faisal Khan (Sports Psychologist)</h2>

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