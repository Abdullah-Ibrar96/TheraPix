<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about TheraPix Clinic's mission, values, and expert therapists.">
    <meta name="keywords" content="therapy clinic, mental health experts, about Zara Therapy">
    <?php
    require "assets/navlinks.php";
    ?>
    <link rel="stylesheet" href="Css/about.css">
    <title>TheraPix Clinic</title>
</head>

<body>
    <?php
    require "assets/navbar.php";
    ?>
    <!----------------------Nav bar complete------------------------>
    <!-- HEADLINE -->
    <div class="engaging-headline" data-aos="fade-up">
        <img src="Images/Therapy-Image-01.webp" alt="Therapist">
        <h1 class="headline">Healing Starts Here: <br>Compassionate Therapy for a Happier You.</h1>
    </div>

    <!-- DIRECTORS-STATEMENT -->
    <div class="director-statement" data-aos="fade-up">
        <div class="quote">
            "At TheraPix Clinic, our mission is to create a safe and nurturing space where individuals can heal,
            grow, and rediscover their strength. We understand that mental well-being is deeply personal, and we are
            committed to providing compassionate, culturally sensitive, and evidence-based care. No matter the
            challenges you face—whether anxiety, trauma, or personal struggles—our dedicated team is here to support you
            on your journey to a healthier, happier life."
        </div>
        <div class="author">
            Dr. Zara Rahman, Founder & Clinical Director of TheraPix Clinic
        </div>
    </div>

    <!-- MISSION -->
    <div class="mission-container" data-aos="fade-up">
        <img src="Images/DOCTORS/Doctor.webp" alt="Doctor" loading="lazy">
        <div class="mission-text">
            <h2>Our Mission</h2>
            <p>At TheraPix Clinic, our mission is to provide compassionate, evidence-based psychological care that
                empowers individuals, couples, and families to overcome challenges and improve their mental well-being.
                We are committed to offering a safe, supportive, and inclusive environment where clients can heal, grow,
                and achieve emotional resilience. Through a client-centered approach, we tailor our therapy sessions to
                address anxiety, depression, trauma, stress, and other mental health concerns, ensuring each person
                receives the care they deserve.</p>
        </div>
    </div>

    <!-- ABOUT US -->
    <div class="about-us" data-aos="fade-up">
        <h2>About TheraPix Clinic</h2>
        <p>TheraPix Clinic connects you with a team of highly trained psychologists, experienced therapists, and
            compassionate counselors. We provide comprehensive mental health services, including individual therapy,
            couples counseling, and specialized treatments for concerns such as anxiety, depression, trauma, stress, and
            self-esteem issues.</p>
        <p>Founded with the vision of offering high-quality and accessible mental health support, TheraPix Clinic is
            dedicated to creating a safe, confidential, and supportive space where individuals can heal and grow.</p>
        <p>Our team of expert therapists utilizes evidence-based approaches, including CBT, EMDR, and mindfulness-based
            therapy, to effectively address a wide range of emotional and psychological challenges. We cater to diverse
            individuals, including children, adolescents, adults, and couples, ensuring personalized care tailored to
            each client’s needs.</p>
        <p>We offer both in-person counseling and convenient online therapy via Zoom, Skype, FaceTime, and WhatsApp
            Video.</p>
    </div>

    <!-- OUR-STORY -->
    <div class="our-story" data-aos="fade-up">
        <div class="story-content">
            <h2>Our Story: <span>Why We Started</span></h2>
            <p>
                At <strong>TheraPix Clinic</strong>, we believe that <em>mental well-being is the foundation of a
                    fulfilling life</em>.
                Our journey began with a simple yet profound vision: to create a <strong>safe, compassionate, and
                    judgment-free space</strong>
                where individuals can find the support they need to heal and grow.
            </p>
            <p>
                Our founder, <strong>Dr. Zara Rahman</strong>, saw a gap in accessible, culturally sensitive, and
                evidence-based mental health care.
                Many individuals struggled in silence, unsure of where to turn for help. Whether facing <strong>anxiety,
                    depression, trauma, or stress</strong>,
                people needed more than just therapy—they needed <strong>understanding, guidance, and hope</strong>.
            </p>
            <p>
                From the very beginning, our goal has been to <strong>break the stigma around mental health</strong> and
                ensure that everyone feels seen, heard, and supported.
                Today, we continue this mission by offering both <strong>in-person and online therapy</strong>, making
                mental health care more <strong>accessible, inclusive, and effective</strong>.
            </p>
            <p class="cta-text">Healing is a journey, and you don’t have to walk it alone. <strong>Let’s take the first
                    step together. 💙</strong></p>
        </div>
        <div class="story-image">
            <img src="Images/Therapy-Image-02.webp" alt="Therapist talking to a patient" loading="lazy">
        </div>
    </div>

    <!-- TEAM-SECTION -->
    <div class="team">
        <!-- MEET-THE-TEAM -->
        <div class="meet-the-team" data-aos="fade-up">
            <h1>Meet Our Team</h1>
        </div>

        <!-- PSYCHOLOGISTS -->
        <div class="psychologists" data-aos="fade-up">
            <h2>Psychologists at TheraPix Clinic</h2>
            <div class="psychologists-container">
                <!-- Profile 1 -->

                <?php
                include './assets/config.php';
                $result = mysqli_query($conn, "SELECT u.id, u.name, u.email, d.expertise, d.joining_date, d.available_timings, d.image_path, d.sub_expertise FROM users u JOIN doctors d ON u.id = d.id WHERE u.role = 'doctor' AND d.expertise='Psychologists'");
                while ($row = mysqli_fetch_assoc($result)) {
                    // print_r($row);
                    echo "<div class='psychologist-card w-85' data-aos='fade-up'>
                        <img src='./Panels/Admin/{$row['image_path']}' alt='{$row['name']}' loading='lazy' class='img-fluid w-100'
                 style='height:250px; object-fit:cover; border-radius:8px;'>
                        <h3>{$row['name']}</h3>
                        <p>{$row['sub_expertise']}</p>
                        <button><a href='OtherPages/ABOUT-DOCTORS/doc-01.php'>Meet {$row['name']}</a></button>
                        </div>";
                }
                ?>




            </div>
        </div>

        <!-- COUNSELLORS -->
        <div class="counsellors" data-aos="fade-up">
            <h2>Counsellors at TheraPix Clinic</h2>
            <div class="counsellors-container">
                <!-- Profile 1 -->
                <?php
                include './assets/config.php';
                $result = mysqli_query($conn, "SELECT u.id, u.name, u.email, d.expertise, d.joining_date, d.available_timings, d.image_path, d.sub_expertise FROM users u JOIN doctors d ON u.id = d.id WHERE u.role = 'doctor' AND d.expertise='Counsellors'");
                while ($row = mysqli_fetch_assoc($result)) {
                    // print_r($row);
                    echo "<div class='counsellors-card w-85' data-aos='fade-up'>
                        <img src='./Panels/Admin/{$row['image_path']}' alt='{$row['name']}' loading='lazy' class='img-fluid w-100'
                 style='height:250px; object-fit:cover; border-radius:8px;'>
                        <h3>{$row['name']}</h3>
                        <p>{$row['sub_expertise']}</p>
                        <button><a href='OtherPages/ABOUT-DOCTORS/doc-01.php'>Meet {$row['name']}</a></button>
                        </div>";
                }
                ?>

            </div>
        </div>

        <!-- COUPLES COUNSELLORS -->
        <div class="couples-counsellors" data-aos="fade-up">
            <h2>Couples and Marriage Counsellors at TheraPix Clinic</h2>
            <div class="couples-counsellors-container">
                <!-- Profile 1 -->
                <?php
                include './assets/config.php';
                $result = mysqli_query($conn, "SELECT u.id, u.name, u.email, d.expertise, d.joining_date, d.available_timings, d.image_path, d.sub_expertise FROM users u JOIN doctors d ON u.id = d.id WHERE u.role = 'doctor' AND d.expertise='Couples and Marriage Counsellors'");
                while ($row = mysqli_fetch_assoc($result)) {
                    // print_r($row);
                    echo "<div class='counsellors-card w-85' data-aos='fade-up'>
                        <img src='./Panels/Admin/{$row['image_path']}' alt='{$row['name']}' loading='lazy' class='img-fluid w-100'
                 style='height:250px; object-fit:cover; border-radius:8px;'>
                        <h3>{$row['name']}</h3>
                        <p>{$row['sub_expertise']}</p>
                        <button><a href='OtherPages/ABOUT-DOCTORS/doc-01.php'>Meet {$row['name']}</a></button>
                        </div>";
                }
                ?>
            </div>
        </div>

        <!-- THERAPISTS -->
        <div class="therapists" data-aos="fade-up">
            <h2>CBT Therapists & EMDR Therapists at TheraPix Clinic</h2>
            <div class="therapists-container">
                <!-- Profile 1 -->
                <?php
                include './assets/config.php';
                $result = mysqli_query($conn, "SELECT u.id, u.name, u.email, d.expertise, d.joining_date, d.available_timings, d.image_path, d.sub_expertise FROM users u JOIN doctors d ON u.id = d.id WHERE u.role = 'doctor' AND d.expertise='CBT Therapists'");
                while ($row = mysqli_fetch_assoc($result)) {
                    // print_r($row);
                    echo "<div class='counsellors-card w-85' data-aos='fade-up'>
                        <img src='./Panels/Admin/{$row['image_path']}' alt='{$row['name']}' loading='lazy' class='img-fluid w-100'
                 style='height:250px; object-fit:cover; border-radius:8px;'>
                        <h3>{$row['name']}</h3>
                        <p>{$row['sub_expertise']}</p>
                        <button><a href='OtherPages/ABOUT-DOCTORS/doc-01.php'>Meet {$row['name']}</a></button>
                        </div>";
                }
                ?>
            </div>
        </div>

        <!-- SPECIALIST THERAPISTS -->
        <div class="s-therapists" data-aos="fade-up">
            <h2>Specialist Therapists at TheraPix Clinic</h2>
            <div class="s-therapists-container">
                <!-- Profile 1 -->
                <!-- Profile 1 -->
                <?php
                include './assets/config.php';
                $result = mysqli_query($conn, "SELECT u.id, u.name, u.email, d.expertise, d.joining_date, d.available_timings, d.image_path, d.sub_expertise FROM users u JOIN doctors d ON u.id = d.id WHERE u.role = 'doctor' AND d.expertise='Specialist Therapists'");
                while ($row = mysqli_fetch_assoc($result)) {
                    // print_r($row);
                    echo "<div class='counsellors-card w-85' data-aos='fade-up'>
                        <img src='./Panels/Admin/{$row['image_path']}' alt='{$row['name']}' loading='lazy' class='img-fluid w-100'
                 style='height:250px; object-fit:cover; border-radius:8px;'>
                        <h3>{$row['name']}</h3>
                        <p>{$row['sub_expertise']}</p>
                        <button><a href='OtherPages/ABOUT-DOCTORS/doc-01.php'>Meet {$row['name']}</a></button>
                        </div>";
                }
                ?>
            </div>
        </div>
    </div>

    <!-- WHY-CHOOSE-US -->
    <div class="why-choose-us">
        <h2 class="section-title">Why Choose Us?</h2>
        <p class="section-subtitle">At <strong>TheraPix Clinic</strong>, we believe that healing begins with
            understanding, support, and personalized care.</p>

        <div class="features-container">

            <div class="feature-box" data-aos="fade-up">
                <h3>✅ Experienced & Compassionate Therapists</h3>
                <p>Our highly trained and licensed professionals have extensive experience in treating various mental
                    health conditions with care and empathy.</p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="100">
                <h3>✅ Personalized Treatment Plans</h3>
                <p>We customize therapy sessions to fit your unique needs, helping with anxiety, depression, trauma, and
                    relationship issues.</p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="200">
                <h3>✅ Culturally Sensitive & Inclusive Care</h3>
                <p>We respect diverse backgrounds and traditions, ensuring that every client feels comfortable and
                    understood.</p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="300">
                <h3>✅ Confidential & Safe Space</h3>
                <p>Your privacy and well-being are our top priorities. We provide a non-judgmental, confidential
                    environment.</p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="400">
                <h3>✅ Holistic & Evidence-Based Approach</h3>
                <p>We integrate techniques like CBT, EMDR, and Mindfulness Therapy to ensure effective healing and
                    growth.</p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="500">
                <h3>✅ Flexible Online & In-Person Sessions</h3>
                <p>Therapy is accessible via Zoom, Skype, WhatsApp, and FaceTime, as well as in-person at our clinic.
                </p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="600">
                <h3>✅ Affordable & Accessible Mental Health Care</h3>
                <p>We provide high-quality therapy at affordable rates without compromising on care and professionalism.
                </p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="700">
                <h3>✅ Support for All Age Groups</h3>
                <p>We provide therapy for children, teens, adults, and seniors, ensuring care at every stage of life.
                </p>
            </div>

            <div class="feature-box" data-aos="fade-up" data-aos-delay="800">
                <h3>✅ Crisis Support & Emergency Help</h3>
                <p>Immediate assistance available for those in urgent need of psychological care and crisis
                    intervention.</p>
            </div>

        </div>

        <div class="cta-section">
            <p>💙 Your mental well-being matters. Let’s take the first step toward healing together.</p>
            <a href="appoinment.php" class="cta-button">BOOK AN APPOINTMENT</a>
        </div>
    </div>

    <!----------------------Footer start------------------------>
    <?php
    require "assets/footer.php";
    ?>
    <!----------------------Footer complete------------------------>
    <?php
    require "assets/footerlink.php";
    ?>
    <script src="JS/About.js"></script>

</body>

</html>