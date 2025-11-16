<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Book an appointment with Zara Therapy Clinic. Schedule your session with expert therapists online.">
    <meta name="keywords"
        content="book therapy session, schedule therapist, online therapy appointment, mental health booking">
    <?php
    require "assets/navlinks.php";
    ?>
    <link rel="stylesheet" href="Css/apoinment.css">
    <!----------------------Websites's Title------------------------>
    <title>TheraPix Clinic</title>

</head>

<body>

    <?php
    require "assets/navbar.php";


    ?>
    ?>
    <!----------------------Nav bar complete------------------------>

    <div class="appt-intro" data-aos="fade-up">
        <h2 class="heading">Schedule Your Therapy Session</h2>
        <p>Your mental well-being matters. Take the first step toward healing with our professional therapy services.
            Book an appointment today and experience a safe, supportive, and confidential space to grow and thrive.</p>
    </div>
    <section class="form" data-aos="fade-up">
        <div class="form-container">

            <!-- <form>
                Full name
                <br>
                <input type="text" placeholder="first name">
                <br>
                <input type="text" placeholder="last name">
                <br>
                Email Address
                <br>
                <input type="email" placeholder="@gmail.com">
                <br>
                Phone number
                <br>
                <input type="text" placeholder="0000-00000">
                <br>
                Appointment date
                <br>
                <input type="date">
                <br>
                Select a therapist
                <br>
                <select name="select a therapist" id="">
                    <option value="Dr.Ahmed Khan">Dr.Ahmed Khan</option>
                    <option value="Dr.Ayesha Butt">Dr.Ayesha Butt</option>
                    <option value="Dr.Umer Farooq">Dr.Umer Farooq</option>
                    <option value="Dr.Amina Tariq">Dr.Amina Tariq</option>
                    <option value="Dr.Sana Javed">Dr.Sana Javed</option>
                </select>
                <br>
                Types of session
                <br>
                <select name="types of session" id="">
                    <option value="Hypnotherapist">Hypnotherapist</option>
                    <option value="Couples and Marriage Therapy">Couples and Marriage Therapy </option>
                    <option value="CBT Therapy">CBT Therapy</option>
                    <option value="EMDR Therapy">EMDR Therapy</option>
                    <option value="Online Session">Online Session</option>
                </select>
                <br>
                <div class="form-submit">
                    <button type="submit" class="submit-button">Submit</button>
                </div>
                <br>

            </form> -->
<form action="assets/appointment_submit.php" method="POST">
    Full Name <br>
    <input type="text" name="first_name" placeholder="First name" required><br>
    <input type="text" name="last_name" placeholder="Last name" required><br>

    Email <br>
    <?php
    include './assets/config.php';
    // session_start();

    if (isset($_SESSION['user_email'])) {
        echo "<input type='email' name='email' value='" . htmlspecialchars($_SESSION['user_email']) . "' required readonly>";
    } else {
        echo "<input type='email' name='email' placeholder='Not logged in' required>";
    }
    ?>
    <br>

    Phone Number <br>
    <input type="text" name="phone" placeholder="0000-00000" required><br>

    Appointment Date <br>
    <input type="date" name="appointment_date" required><br>
    <!-- Profession Selector -->
<!-- <label for="profession">Select Profession</label><br>
<select id="profession" name="profession_id" required>
    <option value="" >-- Select Profession --</option>
    <?php
    // $professions = $conn->query("SELECT DISTINCT sub_expertise FROM doctors");
    // while ($p = $professions->fetch_assoc()) {
    //     echo "<option value='" . htmlspecialchars($p['sub_expertise']) . "'>" 
    //          . htmlspecialchars($p['sub_expertise']) . "</option>";
    // }
    ?>
</select> -->
<select id="profession" name="session_type" required>
    <option value="">-- Select Profession --</option>
    <?php
    $professions = $conn->query("SELECT DISTINCT sub_expertise FROM doctors");
    while ($p = $professions->fetch_assoc()) {
        echo "<option value='" . htmlspecialchars($p['sub_expertise']) . "'>" . htmlspecialchars($p['sub_expertise']) . "</option>";
    }
    ?>
</select>
<br>
<!-- Doctor Selector (will be loaded dynamically) -->
<!-- <label for="doctor">Select Doctor</label><br>
<select id="doctor" name="therapist_id" required>
    <option value="" name="therapist_profession" >-- Select Profession First --</option>
</select> -->
 <br>
 <select id="doctor" name="therapist_name" required>
 <option value="">-- Select Profession First --</option>
</select>
<div class="form-submit">
        <button type="submit" class="submit-button">Submit</button>
    </div>

</form>
<!-- Profession First Code -->

    </section>

    <div class="contact-container" data-aos="fade-up">
        <div class="contact">
            <h3 class="heading">Contact Information For Assistance</h3>
            <p>Need help with booking? call us at [123-456-789] or email us at [appointments@zaratherapy.com]</p>
        </div>
    </div>
    <section class="faq-section" data-aos="fade-up">
        <div class="container my-5 text-center d-flex flex-column align-items-center">
            <h2 class="heading">Frequently Asked Questions</h2>

            <div class="accordion w-75" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq1">
                            1. How do I cancel or reschedule my appointment?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            You can reschedule or cancel your session by contacting us at least 24 hours before your
                            appointment.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq2">
                            2. Are the therapy sessions confidential?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, all sessions are strictly confidential and follow professional ethical guidelines.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq3">
                            3. Do you offer online therapy sessions?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, we offer virtual consultations. Select 'Online Therapy' while booking your appointment.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq4">
                            4. What should I bring to my first appointment?
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            For your initial session, bring any relevant documents such as previous therapy or medical
                            reports.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq5">
                            5. How long is each therapy session?
                        </button>
                    </h2>
                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Standard individual therapy sessions typically last 50 minutes to one hour. The duration may
                            vary depending on the type of therapy or treatment plan established.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="cta-section" data-aos="fade-up">
        <div class="container text-center">
            <h2 class="heading">Ready to Take the Next Step?</h2>
            <p class="cta-text">Schedule your appointment now and secure your spot with our expert therapists.</p>

            <div class="cta-buttons">
                <a href="#" class="cta-button"><i class="fas fa-calendar-check"></i> Book Your Appointment</a>
                <a href="contact.php" class="call-button">
                    <i class="fa-solid fa-phone"></i> Call Now
                </a>
            </div>
        </div>
    </section>

    <!----------------------Footer start------------------------>
    <?php
    require "assets/footer.php";
    ?>
    <!----------------------Footer complete------------------------>


    <!-----------------------External JavaScript link-------------------->
    <?php
    require "assets/footerlink.php";
    ?>

    <!-----------------------Internat JavaScript link-------------------->
    <script src="JS/About.js"></script>
<script>
document.getElementById('profession').addEventListener('change', async function() {
    let professionId = this.value;
    let doctorSelect = document.getElementById('doctor');

    doctorSelect.innerHTML = "<option>Loading...</option>";

    if (professionId) {
        try {
            let response = await fetch('get_doctors.php?profession_id=' + encodeURIComponent(professionId));
            let data = await response.json();

            doctorSelect.innerHTML = "<option value=''>-- Select Doctor --</option>";

            if (data.length > 0) {
                data.forEach(doc => {
                    // doctorSelect.innerHTML += `<option value="${doc.id}" name='therapistname'>Dr. ${doc.name}</option>`;
                    doctorSelect.innerHTML += `<option value="${doc.name}">Dr. ${doc.name}</option>`;

                });
            } else {
                doctorSelect.innerHTML = "<option value=''>No doctors available</option>";
            }
        } catch (error) {
            doctorSelect.innerHTML = "<option value=''>Error loading doctors</option>";
            console.error("Fetch error:", error);
        }
    } else {
        doctorSelect.innerHTML = "<option value='' name='therapist_profession'>-- Select Profession First --</option>";
    }
});
</script>


    


</body>

</html>