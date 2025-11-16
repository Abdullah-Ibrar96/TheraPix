<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <?php
   require "../assets/navlink1.php";
   ?>
    <!----------------------Websites's Title------------------------>
    <title>TheraPix Clinic</title>

</head>

<body>
  <?php
   require "../assets/navbar1.php";
   ?>
    <!----------------------Nav bar complete------------------------>

    <!----------------------Privacy section start------------------------>
    <section class="p-policy">
        <div class="policy-head" data-aos="fade-up">
            <h1 class="heading">Privacy Policy</h1>
            <p class="ms-0">"At TheraPix Clinic, your privacy is our priority. We are committed to safeguarding your personal
                information and ensuring confidentiality in all interactions. Below, we address common questions about
                how we collect, use, and protect your data to provide a secure and trusted experience."</p>
        </div>

        <div class="accordion container mt-5" id="privacyAccordion" data-aos="fade-up" data-aos-delay="100">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                        1. What information does TheraPix Clinic collect?
                    </button>
                </h2>
                <div id="q1" class="accordion-collapse collapse" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        We collect personal details such as name, contact information, and medical history when you
                        use our services.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                        2. How does TheraPix Clinic collect information?
                    </button>
                </h2>
                <div id="q2" class="accordion-collapse collapse" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        We collect information via appointment bookings, online forms, and direct communication with
                        clients.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q3">
                        3. Why and how does TheraPix Clinic use information?
                    </button>
                </h2>
                <div id="q3" class="accordion-collapse collapse" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        Your data is used for scheduling appointments, providing therapy services, and improving our
                        support systems.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q4">
                        4. How does TheraPix Clinic protect your information?
                    </button>
                </h2>
                <div id="q4" class="accordion-collapse collapse" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        We implement security measures such as encryption, secure databases, and restricted access
                        to protect your personal data.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q5">
                        5. How can you access or correct your information?
                    </button>
                </h2>
                <div id="q5" class="accordion-collapse collapse" data-bs-parent="#privacyAccordion">
                    <div class="accordion-body">
                        You may request to access or update your personal data by contacting us at
                        info@TheraPix.com.
                    </div>
                </div>
            </div>
        </div>
        <div class="security-head mt-5" data-aos="fade-up">
            <h1 class="heading">Security</h1>
            <p class="ms-0">"TheraPix Clinic prioritizes the security and confidentiality of your personal information. We implement high IT security standards to protect our website and services from potential security breaches. Our systems follow a strict Information Security Management System (ISMS) and undergo regular external audits to maintain data protection. However, like any online service, using our website comes with inherent security risks. While we take extensive measures to safeguard your data, no system is entirely immune to security threats. We encourage users to take proactive steps, such as using strong passwords and secure devices, to further protect their information. Your privacy remains our top priority, and we continuously strive to enhance our security measures."
            </p>
        </div>
        <div class="security-head mt-5" data-aos="fade-up">
            <h1 class="heading">Confidentiality</h1>
            <p class="ms-0">TheraPix Clinic therapists may document session transcripts or clinical notes as part of your file. These records are securely stored and managed in accordance with our Privacy Policy and adhere to the same strict confidentiality and record-keeping standards as traditional face-to-face healthcare services.
                <br>
                To learn more about how we handle and protect your personal information, please refer to our Privacy Policy above.
            </p>
        </div>
        
    </section>
    
    <!----------------------Privacy section end------------------------>
   

    <!----------------------Footer start------------------------>
 <?php
   require "../assets/footer1.php";
   ?>
    <!----------------------Footer complete------------------------>
    <!-----------------------External JavaScript link-------------------->
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     <!-- AOS LIBRARY JS -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <!-----------------------Internal JavaScript link-------------------->
    <script src="../JS/About.js"></script>
</body>

</html>