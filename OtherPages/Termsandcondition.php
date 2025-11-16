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

    <!----------------------Terms and condition section start------------------------>
    <section class="t-s">
        <div class="container terms-intro" data-aos="fade-up">
            <h1 class="heading">Terms & Condition</h1>
            <p>By accessing and using our website and services, you agree to comply with the following terms and
                conditions. These terms outline the rights and responsibilities of both users and TheraPix Clinic
                regarding the use of our counseling services, website content, privacy policies, and limitations of
                liability:</p>
            </div>
            
            <div class="accordion container mt-5" id="termsAccordion" data-aos="fade-up" data-aos-delay="100">
                <div class="accordion-item ">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#t1">
                            1. Use of Services
                        </button>
                    </h2>
                    <div id="t1" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                    <div class="accordion-body">
                        Our therapy services are for informational and support purposes only and do not replace
                        professional medical advice.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#t2">
                        2. Privacy and Confidentiality
                    </button>
                </h2>
                <div id="t2" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                    <div class="accordion-body">
                        We ensure confidentiality of your data, but online communications may carry security risks.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#t3">
                        3. Payment and Refund Policy
                    </button>
                </h2>
                <div id="t3" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                    <div class="accordion-body">
                        All payments are due at the time of service. Refunds are not available except in special
                        circumstances.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#t4">
                        4. Modification of Terms
                    </button>
                </h2>
                <div id="t4" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                    <div class="accordion-body">
                        We reserve the right to update these terms at any time. Continued use of our services indicates
                        acceptance of changes.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#t5">
                        5. Will therapy guarantee a specific result?
                    </button>
                </h2>
                <div id="t5" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                    <div class="accordion-body">
                        No. Every individual’s therapy experience is unique. While we strive to provide the best
                        possible support, therapy outcomes vary, and we do not guarantee specific results.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#t6">
                        6. Does TheraPix Clinic provide emergency care?
                    </button>
                </h2>
                <div id="t6" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                    <div class="accordion-body">
                        No. Our services are designed for mental well-being and therapy support, but they do not replace
                        medical or emergency care. If you need urgent help, please contact 911 or an emergency service
                        immediately.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#t7">
                        7. Can I copy or share content from the TheraPix Clinic website?
                    </button>
                </h2>
                <div id="t7" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                    <div class="accordion-body">
                        No. All content on our website is for informational purposes only, and copying or distributing
                        it without written permission is not allowed.
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!----------------------Terms and condition section end------------------------>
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