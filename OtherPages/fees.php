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
    <!----------------------Fess section start------------------------>
    <section class="fees" data-aos="fade-up">
        <div class="container f-head">
            <h1 class="heading">Welcome to TheraPix Clinic</h1>
            <h2 class="heading">Fees & Services </h2>
        </div>

        <div class="container">
            <table class="table table-striped mt-4" data-aos="fade-up" data-aos-delay="100">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Duration</th>
                        <th>Fees (SGD)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Individual Counselling</td>
                        <td>50 mins</td>
                        <td>$120</td>
                    </tr>
                    <tr>
                        <td>Couples Therapy</td>
                        <td>60 mins</td>
                        <td>$150</td>
                    </tr>
                    <tr>
                        <td>Family Therapy</td>
                        <td>75 mins</td>
                        <td>$180</td>
                    </tr>
                    <tr>
                        <td>Teen Counselling</td>
                        <td>50 mins</td>
                        <td>$110</td>
                    </tr>
                    <tr>
                        <td>Online Therapy</td>
                        <td>50 mins</td>
                        <td>$100</td>
                    </tr>
                    <tr>
                        <td>First Consultation</td>
                        <td>30 mins</td>
                        <td><strong>FREE</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="accordion mt-5 container" id="faqAccordion" data-aos="fade-up" data-aos-delay="200">
            <h2 class="heading justify-content-center d-flex"> Frequently Asked Questions (FAQs)</h2>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">1.
                        How do I book an appointment?</button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">You can book an appointment through our website or call us at +123 456
                        7890.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">2.
                        Do you offer online therapy?</button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Yes! We provide secure online therapy sessions via Zoom or Skype.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">3.
                        What if I need to cancel my session?</button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">We have a 24-hour cancellation policy. A small fee may apply for
                        late
                        cancellations.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">4.
                        Do you offer emergency sessions?</button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Yes, emergency sessions are available upon request.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">5.
                        What payment methods do you accept?</button>
                </h2>
                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">We accept credit cards, bank transfers, and cash payments.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">6.
                        Can I choose my therapist?</button>
                </h2>
                <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Yes, you can request a specific therapist based on availability.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">7.
                        Is my information kept confidential?</button>
                </h2>
                <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Absolutely! We follow strict confidentiality guidelines.</div>
                </div>
            </div>
        </div>

    </section>


    <!----------------------Fess section end------------------------>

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