<?php
// include './assets/config.php';

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $title = htmlspecialchars($_POST['captionGallery']);
//     $caption = htmlspecialchars($_POST['description']);

//     $image = $_FILES['image'];

//     $imgName = uniqid() . '-' . basename($image['name']);

//     //   echo $imgName;

//     $upload = "uploads/";
//     $target = $upload . $imgName;

//     $allowed = ['jpg', 'jpeg', 'png', 'gif'];
//     $ext = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

//     if (!in_array($ext, $allowed)) {
//         die("Invalid file type");
//     }

//     if (move_uploaded_file($image['tmp_name'], $target)) {
//         // print($image['tmp_name']);
//         $sql = "INSERT INTO our_gallery (image_path, caption, description) VALUES ('$target', '$caption' , '$title')";
//         mysqli_query($conn, $sql);
//     }

//     header("Location: index.php");
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="TheraPix Clinic - Best Mental Health & Wellness Services. Get professional counseling today.">
    <meta name="keywords" content="therapy, mental health, counseling, wellness, psychology">
    <?php
    require "assets/navlinks.php";
    ?>
    <!----------------------Websites's Title------------------------>
    <title>TheraPix Clinic</title>

</head>

<body>
    <?php
    require "assets/navbar.php";
    ?>
    <!----------------------Nav bar complete------------------------>
    <main>
        <!----------------------Hero section start------------------------>

        <section class="hero" data-aos="fade-up">
            <!-----------------------Caraousal-------------------->
            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
                        aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="img1"></div>
                        <div class="dark-shadow01 position-absolute bottom-0"></div>
                        <div class="carousel-caption d-none d-md-block mb-4">
                            <h1>"Your Health, Our Priority"</h1><!--About page-->
                            <p class="fs-5">"Discover a world of healing and wellness at TheraPix Clinic – where
                                your well-being comes first. Visit our homepage to explore our expert care and
                                personalized
                                treatments!"
                            </p>
                            <div class="visit-page">
                                <button type="button" class="c-btn "><a href="appoinment.php">Appoinment</a></button>
                                <button type="button" class="c-btn1"><a href="about.php">Visit
                                        &RightArrow;</a>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="img2"></div>
                        <div class="dark-shadow01 position-absolute bottom-0"></div>
                        <div class="carousel-caption d-none d-md-block mb-4">
                            <h1>"Your Journey to Wellness Begins Here"</h1><!--Service page-->
                            <p class="fs-5">"Explore our expert services designed to support your mental well-being.
                                Let’s start your healing journey today!""
                            </p>
                            <div class="visit-page">
                                <button type="button" class="c-btn"><a href="appoinment.php">Appoinment</a></button>
                                <button type="button" class="c-btn1"><a href="service.php">Visit
                                        &RightArrow;</a>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="img3"></div>
                        <div class="dark-shadow01 position-absolute bottom-0"></div>
                        <div class="carousel-caption d-none d-md-block mb-4">
                            <h1>"Wellness Products for a Healthier Mind"</h1><!--Product page-->
                            <p class="fs-5">"Discover our range of carefully selected products designed to enhance your
                                mental well-being and self-care routine."</p>
                            <div class="visit-page">
                                <button type="button" class="c-btn"><a href="appoinment.php">Appoinment</a></button>
                                <button type="button" class="c-btn1"><a href="products.php">Visit
                                        &RightArrow;</a>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </section>


        <!----------------------Hero section complete------------------------>

        <!----------------------Intro section Start------------------------>
        <section class="intro" data-aos="fade-up">
            <div class="clinic-intro container">
                <h1 class="heading">
                    Welcome to <strong>TheraPix Clinic.</strong>
                </h1>
                <p class="intro-detail text-center">
                    At TheraPix Clinic, <strong>we empower individuals, couples, and families</strong> on their
                    journey
                    to mental well-being. Our expert counsellors provide <strong>compassionate, evidence-based
                        therapy</strong>, including <strong>CBT, DBT, ACT, and EFT</strong>. Every session is
                    <strong>personalized in a safe, confidential space</strong>—helping you <strong>heal, grow, and
                        thrive</strong>. With <strong>in-office and online sessions</strong>, support is always within
                    reach. <strong>Take the first step towards a healthier, happier life today.</strong>
                </p>
            </div>

        </section>
        <!----------------------Intro section end------------------------>
        <!----------------------Gallery section start------------------------>
        <section class="gallery mt-5 " data-aos="fade-up">
            <div class="container">
                <div class="g-head">
                    <h1 class="heading text-center">Our Gallery</h1>
                    <?php
                    include './assets/config.php';
                    ?>
                    <p class="text-center mb-4">See how we've helped our clients overcome challenges and achieve their
                        goals.</p>
                </div>
                <div class="row g-4" data-aos="fade-up" data-aos-delay="100">

                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM our_gallery");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<div class='col-md-4'>
                            <div class='gallery-item'>
                                <img src='{$row['image_path']}' alt='{$row['description']}' class='img-fluid w-100' loading='lazy' style='height:250px; object-fit:cover; border-radius:8px;'>
                                <div class='gallery-overlay'>
                                    <p>'{$row['description']}'</p>
                                </div>
                            </div>
                            </div>";
                    }
                    ?>

                </div>
            </div>
        </section>
        <!----------------------Gallery section end------------------------>

        <!----------------------View section start------------------------>
        <section class="c-view mt-5" data-aos="fade-up">

            <section class="c-view mt-5" data-aos="fade-up">
                <div class="view-head">
                    <h1 class="heading">A Vision of Wellness.</h1>
                    <p class="text-center">
                        Explore TheraPix Clinic through real images showcasing our calming ambiance,
                        well-equipped therapy rooms, and welcoming environment, designed for your comfort and well-being.
                    </p>
                </div>

                <div class="container-xl mt-5">
                    <div class="owl-carousel clinic-carousel">
                        <?php
                        include './assets/config.php';
                        $result = mysqli_query($conn, "SELECT * FROM vision_of_wellness");
                        while ($row = mysqli_fetch_assoc($result)) {
                            $img = htmlspecialchars($row['image_path'], ENT_QUOTES);
                            $desc = htmlspecialchars($row['description'], ENT_QUOTES);
                            echo "
          <div class='item'>
            <img src='$img' alt='$desc'
                 class='img-fluid w-100'
                 style='height:300px; object-fit:cover; border-radius:8px;'>
            <p class='desc pt-2 text-center'>$desc</p>
          </div>
        ";
                        }
                        ?>
                    </div>
                </div>
            </section>

            <!----------------------View section end------------------------>

            <!----------------------Service section Start------------------------>
            <section class="key-services" data-aos="fade-up">
                <div class="container py-4 service-container mt-5">
                    <h2 class="heading">Our Key Services</h2>
                    <div class="row g-4 mb-5">
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="card service-card p-4 text-center shadow">
                                <i class="fas fa-user-friends service-icon"></i>
                                <h5 class="mt-3">Family Counseling Therapy</h5>
                                <p>Resolve conflicts, build trust, grow together..</p>
                                <button type="button" class="service-btn"><a href="service.php#family-counseling">Visit
                                        &RightArrow;</a></button>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                            <div class="card service-card p-4 text-center shadow">
                                <i class="fas fa-user-md service-icon"></i>
                                <h5 class="mt-3">Stress & Anxiety Counseling</h5>
                                <p>Manage anger, regain control, find peace.</p>
                                <button type="button" class="service-btn"><a href="service.php#stress-counseling">Visit
                                        &RightArrow;</a></button>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                            <div class="card service-card p-4 text-center shadow">
                                <i class="fas fa-users service-icon"></i>
                                <h5 class="mt-3"> Cognitive Behavioral Therapy</h5>
                                <p>Tailored therapy for mental wellness and balance.</p>
                                <button type="button" class="service-btn"><a href="service.php#cbt-counseling">Visit
                                        &RightArrow;</a></button>
                            </div>
                        </div>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                            <div class="card service-card p-4 text-center shadow">
                                <i class="fas fa-spa service-icon"></i>
                                <h5 class="mt-3">Teen & Youth Counseling</h5>
                                <p>Empowering youth & teenagers for a brighter future.</p>
                                <button type="button" class="service-btn"><a href="service.php#teen-counseling">Visit
                                        &RightArrow;</a></button>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                            <div class="card service-card p-4 text-center shadow">
                                <i class="fas fa-people-arrows service-icon"></i>
                                <h5 class="mt-3">Couple Counseling</h5>
                                <p>Strengthening relationships through expert guidance.</p>
                                <button type="button" class="service-btn"><a href="service.php#couple-counseling">Visit
                                        &RightArrow;</a></button>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                            <div class="card service-card p-4 text-center shadow">
                                <i class="fas fa-hand-holding-heart service-icon"></i>
                                <h5 class="mt-3">Mental Wellness</h5>
                                <p>Personalized mental health therapy for a balanced life.</p>
                                <button type="button" class="service-btn"><a href="service.php#mental-counseling">Visit
                                        &RightArrow;</a></button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!----------------------Service section end------------------------>
            <!----------------------Testimonial section start------------------------>

            <section class="testimonial" data-aos="fade-up">
                <div class="container mt-5 client py-4">
                    <h1 class="heading">Client Testimonials</h1>
                    <div class="row">
                        <div class="col-md-6 mb-2" data-aos="fade-up" data-aos-delay="100">
                            <div class="testimonial-card">
                                <p class="testimonial-text">"TheraPix Clinic has truly changed my life. The therapists
                                    are
                                    professional, kind, and incredibly supportive."</p>
                                <p class="testimonial-author">- Sarah </p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2" data-aos="fade-up" data-aos-delay="200">
                            <div class="testimonial-card">
                                <p class="testimonial-text">"I never felt judged, only supported. My therapy sessions have
                                    helped me become a better version of myself."</p>
                                <p class="testimonial-author">- Danish</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2" data-aos="fade-up" data-aos-delay="300">
                            <div class="testimonial-card">
                                <p class="testimonial-text">"The personalized approach made a huge difference. Highly
                                    recommend
                                    TheraPix Clinic!"</p>
                                <p class="testimonial-author">- Emaan</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2" data-aos="fade-up" data-aos-delay="400">
                            <div class="testimonial-card">
                                <p class="testimonial-text">"Their online therapy sessions are as effective as in-person
                                    ones.
                                    Great service and compassionate therapists!"</p>
                                <p class="testimonial-author">- Javaid</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2" data-aos="fade-up" data-aos-delay="500">
                            <div class="testimonial-card">
                                <p class="testimonial-text">"The support I received at TheraPix Clinic was
                                    life-changing. My
                                    therapist helped me find clarity in difficult times."</p>
                                <p class="testimonial-author">- Amairah</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2" data-aos="fade-up" data-aos-delay="600">
                            <div class="testimonial-card">
                                <p class="testimonial-text">"TheraPix Clinic helped our family reconnect. Their
                                    counseling
                                    sessions created a safe space for us to heal and grow together."</p>
                                <p class="testimonial-author">- Laiba & Moiz</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- CTA buttons -->
                <div class="mt-5 CTA" data-aos="fade-up" data-aos-delay="700">
                    <p class="cta-p">💙 Take the first step towards better health—book your appointment today!</p>
                    <button type="button"><a href="appoinment.php"><span class="b01">Book your </span> Appoinment</a></button>
                </div>
            </section>


            <!----------------------Testimonial section end------------------------>
            <!---------------------------- Contact Section  Start------------------------->
            <section class="container-lg mt-5 c-sec shadow p-4" data-aos="fade-up">
                <div class="row text-center">
                    <!-- Clinic Address & Google Maps -->
                    <div class="col-md-6 mb-4">
                        <h4 class="heading"><i class="fas fa-map-marker-alt text-info"></i> Our Location</h4>
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.8354345094745!2d144.95373631531685!3d-37.81627917975195!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0x5045675218cee40!2sMelbourne%2C%20Australia!5e0!3m2!1sen!2s!4v1647083832091!5m2!1sen!2s"
                            width="100%" height="250" style="border:0;" allowfullscreen=""></iframe>
                    </div>

                    <!-- Contact Details -->
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="heading"><i class="fas fa-phone-alt text-info fs-4"></i> Contact Us</h4>
                        <p><strong>Phone:</strong> +123 456 7890</p>
                        <p><strong>Email:</strong> info@clinic.com</p>

                        <!-- WhatsApp Chat Button -->
                        <a href="#" class="btn btn-success mb-3 text-decoration-none ">
                            <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                        </a>

                        <!-- Social Media Links -->
                        <div class="social-link">
                            <ul class="ps-0">
                                <li><a href="https://www.facebook.com/" target="_blank"><i
                                            class="fa-brands fa-facebook"></i></a>
                                </li>
                                <li><a href="https://www.instagram.com/" target="_blank"><i
                                            class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="https://telegram.me/yourusername" target="_blank"><i
                                            class="fa-brands fa-telegram"></i></a></li>
                                <li><a href="https://www.twitter.com/" target="_blank"><i
                                            class="fa-brands fa-twitter"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
            <!---------------------------- Contact Section Complete------------------------->
    </main>
    <!----------------------Footer start------------------------>
    <?php
    require "assets/footer.php";
    ?>
    <!----------------------Footer complete------------------------>


    <?php
    require "assets/footerlink.php";
    ?>
    <!-----------------------Internal JavaScript link-------------------->
    <script src="JS/Java.js"></script>
</body>

</html>