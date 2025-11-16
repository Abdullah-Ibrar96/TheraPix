<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="TheraPix Clinic offers counseling, psychotherapy, stress management, and wellness programs.">
    <meta name="keywords" content="counseling, psychotherapy, stress relief, therapy sessions, mental health services">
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

    <!------------------------Highlight of services ------------------------>
    <section class="service-highlight" data-aos="fade-up">
        <div class="overlay1">
            <h1>A Safe Space for Your Well-Being</h1>
            <div class="cta-buttons">
                <a href="appoinment.php" class="btn" >Book Appointment</a>
                <a href="contact.php" class="btn btn-alt" >Contact Us</a>
            </div>
        </div>
    </section>

    <!------------------------Short description of services ------------------------>
    <section class="services-section" data-aos="fade-up">
        <div class="services-container">
            <h2 class="heading">Our Key Services</h2>
            <div class="row1">
                <div class="ser01 service" data-aos="fade-up" data-aos-delay="100">
                    <div class="ser-description">
                        <h2>Family Counseling</h2>
                        <button type="button" class="ser-btn"><a href="#family-counseling">Learn More
                                &#8594;</a></button>
                    </div>
                </div>
                <div class="ser02 service" data-aos="fade-up" data-aos-delay="200">
                    <div class="ser-description">
                        <h2 class="text-center">Teen & Youth Counseling</h2>
                        <button type="button" class="ser-btn"><a href="#teen-counseling">Learn More &#8594;</a></button>
                    </div>
                </div>
                <div class="ser03 service" data-aos="fade-up" data-aos-delay="300">
                    <div class="ser-description">
                        <h2>Couple Counseling</h2>
                        <button type="button" class="ser-btn"><a href="#couple-counseling">Learn More
                                &#8594;</a></button>
                    </div>
                </div>
            </div>
            <div class="row1">
                <div class="ser04 service" data-aos="fade-up" data-aos-delay="400">
                    <div class="ser-description">
                        <h2 class="text-center">Stress Management counseling</h2>
                        <button type="button" class="ser-btn"><a href="#stress-counseling">Learn More
                                &#8594;</a></button>
                    </div>
                </div>
                <div class="ser05 service" data-aos="fade-up" data-aos-delay="500">
                    <div class="ser-description">
                        <h2 class="text-center">Cognitive Behavioral Therapy </h2>
                        <button type="button" class="ser-btn"><a href="#cbt-counseling">Learn More &#8594;</a></button>
                    </div>
                </div>
                <div class="ser06 service" data-aos="fade-up" data-aos-delay="600">
                    <div class="ser-description">
                        <h2 class="text-center">Mental-health Counseling</h2>
                        <button type="button" class="ser-btn"><a href="#mental-counseling">Learn More
                                &#8594;</a></button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------Family Counseling Section ------------------------>
    <div class="main-heading" data-aos="fade-up" id="family-counseling">
        <h1>"Family-Counseling"</h1>
    </div>
    <section class="family-counseling pb-5" data-aos="fade-up">
        <div class="container-xl">
            <div class="row gy-4">
                <div class="col-lg-6">
                    <h1 class="heading">Family-Counseling</h1>
                    <p class="fs-5">
                        Family counseling helps resolve conflicts, improve communication, and strengthen relationships.
                        Whether facing stress, parenting challenges, or emotional distress, our experts provide guidance
                        for a healthier family dynamic.
                    </p>
                    <ul>
                        <li><span><strong>Improved Communication –</strong> Helps family members express their thoughts
                                and feelings openly and effectively.</span></li>
                        <li><span><strong>Conflict Resolution –</strong> Provides strategies to resolve disagreements in
                                a healthy and constructive manner.</span></li>
                        <li><span><strong>Stronger Relationships –</strong> Encourages bonding and understanding between
                                family members.</span></li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <img src="Images/family-therapy1.webp" class="img-fluid rounded main-img"
                                alt="Family Therapy" loading="lazy">
                        </div>
                        <div class="col-lg-6 d-flex flex-column gap-3">
                            <img src="Images/family-therapy2.webp" class="img-fluid rounded small-img"
                                data-aos="fade-up" data-aos-delay="200" alt="Therapy Session" loading="lazy">
                            <img src="Images/family-therapy3.webp" class="img-fluid rounded small-img"
                                data-aos="fade-up" data-aos-delay="300" alt="Family Support" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------Doctors Suggestion Section ------------------------>
    <section class="doctors-suggestion" data-aos="fade-up">
        <div class="container-xl">
            <div class="d-head">
                <h2 class="heading">Our Expert Doctors for Family Counseling</h2>
                <p class="subheading">Meet our experienced doctors who specialize in family counseling and related
                    issues.</p>
            </div>
            <div class="doctors-list">
                <!-- Doctor 1 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Hina-Javed.webp" alt="Dr. Hina-Javed" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Hina-Javed</h3>
                        <p class="specialization">Family Counseling Specialist</p>
                        <p class="experience">10+ years of experience</p>
                        <p class="description">Dr. Hina specializes in resolving family conflicts and improving
                            communication.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-11.php"  class="contact-btn">Contact Dr.
                            Hina</a>
                    </div>
                </div>

                <!-- Doctor 2 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Hassan-Raza.webp" alt="Dr. Hassan-Raza" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Hassan-Raza</h3>
                        <p class="specialization">Child and Teen Counseling Expert</p>
                        <p class="experience">8+ years of experience</p>
                        <p class="description">Dr. Hassan focuses on helping teens and children with emotional and
                            behavioral issues.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-20.php"  class="contact-btn">Contact Dr.
                            Hassan</a>
                    </div>
                </div>

                <!-- Doctor 3 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Amina-Tariq.webp" alt="Dr. Amina-Tariq" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Amina-Tariq</h3>
                        <p class="specialization">Couples Therapy Specialist</p>
                        <p class="experience">12+ years of experience</p>
                        <p class="description">Dr. Amina helps couples build stronger and healthier relationships.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-18.php"  class="contact-btn">Contact Dr.
                            Amina</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------Teen Counseling Section ------------------------>
    <div class="main-heading" data-aos="fade-up" id="teen-counseling">
        <h1>"Teen-Counseling"</h1>
    </div>
    <section class="teen-counseling" data-aos="fade-up">
        <div class="teen-container container-xl">
            <div class="row gy-4">
                <!-- Left Side: Pictures -->
                <div class="col-lg-6">
                    <div class="row g-3">
                        <!-- First Row: 2 Pictures -->
                        <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <img src="Images/child-therapy1.webp" class="img-fluid rounded shadow-lg" alt="Teen Therapy"
                                loading="lazy">
                        </div>
                        <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <img src="Images/child-therapy2.webp" class="img-fluid rounded shadow-lg" alt="Teen Support"
                                loading="lazy">
                        </div>
                        <!-- Second Row: 2 Pictures -->
                        <div class="col-md-6" data-aos="fade-up" data-aos-delay="300" loading="lazy">
                            <img src="Images/child-therapy3.webp" class="img-fluid rounded shadow-lg"
                                alt="Youth Counseling">
                        </div>
                        <div class="col-md-6" data-aos="fade-up" data-aos-delay="400" loading="lazy">
                            <img src="Images/child-therapy4.webp" class="img-fluid rounded shadow-lg" alt="Teen Growth">
                        </div>
                    </div>
                </div>

                <!-- Right Side: Description -->
                <div class="col-lg-6">
                    <div class="Description001">
                        <h1 class="heading">Teen and Youth Counseling</h1>
                        <p class="fs-5">
                            Teen and youth counseling helps adolescents navigate the challenges of growing up, manage
                            stress, and build healthy relationships.
                            Our experienced counselors provide support for mental health, self-esteem, and personal
                            growth,
                            helping young people thrive in their journey to adulthood.
                        </p>
                        <ul>
                            <li><span><strong>Emotional Support –</strong> Helps teens manage emotions and cope with
                                    stress,
                                    anxiety, and depression.</span></li>
                            <li><span><strong>Building Self-Esteem –</strong> Encourages positive self-image and
                                    self-worth
                                    in young individuals.</span></li>
                            <li><span><strong>Improved Communication –</strong> Helps teens communicate openly with
                                    parents,
                                    peers, and mentors.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="doctors-suggestion1" data-aos="fade-up">
        <div class="container-xl">
            <div class="d-head">
                <h2 class="heading">Our expert Doctors for Teen & Youth Counselors</h2>
                <p class="subheading">Meet our specialized counselors dedicated to helping teens and young adults
                    overcome challenges.</p>
            </div>
            <div class="doctors-list">
                <!-- Counselor 1 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Faisal-Khan.webp" alt="Dr. Faisal-Khan" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Faisal-Khan</h3>
                        <p class="specialization">Teen Mental Health Specialist</p>
                        <p class="experience">10+ years of experience</p>
                        <p class="description">Dr. Faisal helps teens navigate anxiety, depression, and emotional
                            well-being.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-19.php"  class="contact-btn">Contact Dr.
                            Faisal-Khan</a>
                    </div>
                </div>

                <!-- Counselor 2 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Faisal-Raza.webp" alt="Dr. Faisal-Raza" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Faisal-Raza</h3>
                        <p class="specialization">Youth Behavioral Therapy Expert</p>
                        <p class="experience">8+ years of experience</p>
                        <p class="description">Dr. Faisal specializes in helping young individuals deal with stress,
                            peer
                            pressure, and identity issues.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-07.php"  class="contact-btn">Contact Dr.
                            Faisal</a>
                    </div>
                </div>

                <!-- Counselor 3 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Umar-Farooq.webp" alt="Dr. Umar-Farooq" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Umar-Farooq</h3>
                        <p class="specialization">Adolescent Growth & Wellness Specialist</p>
                        <p class="experience">12+ years of experience</p>
                        <p class="description">Dr. Umar guides teens and young adults in building confidence,
                            self-esteem, and coping skills.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-03.php"  class="contact-btn">Contact Dr.
                            Umar</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Couple counseling section -->
    <div class="main-heading" data-aos="fade-up" id="couple-counseling">
        <h1>"Couple-Counseling"</h1>
    </div>
    <section class="couple-counseling pb-5" data-aos="fade-up">
        <div class="container-xl">
            <div class="row gy-4">
                <!-- Left Side: Description -->
                <div class="col-lg-6">
                    <h1 class="heading">Couple-Counseling</h1>
                    <p class="fs-5">
                        Couples counseling helps partners strengthen their bond, improve communication, and navigate
                        relationship challenges.
                        Whether dealing with conflicts, trust issues, or emotional distance, our experts provide
                        guidance for a healthier and more fulfilling relationship.
                    </p>
                    <ul>
                        <li><span><strong>Enhanced Communication –</strong> Helps partners express their feelings and
                                needs openly and effectively.</span></li>
                        <li><span><strong>Conflict Resolution –</strong> Provides healthy strategies to manage
                                disagreements and rebuild trust.</span></li>
                        <li><span><strong>Deeper Connection –</strong> Encourages emotional intimacy, understanding, and
                                long-term relationship growth.</span></li>
                    </ul>

                </div>

                <!-- Right Side: 4 Pictures -->
                <div class="col-lg-6">
                    <div class="row g-3">
                        <!-- First Row: 2 Pictures -->
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <img src="Images/couple-therapy1.webp" class="img-fluid rounded" alt="Family Therapy"
                                loading="lazy">
                        </div>
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                            <img src="Images/coupletherapy4.webp" class="img-fluid rounded" alt="Therapy Session"
                                loading="lazy">
                        </div>
                        <!-- Second Row: 2 Pictures -->
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                            <img src="Images/couple-therapy2.webp" class="img-fluid rounded" alt="Family Support"
                                loading="lazy">
                        </div>
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                            <img src="Images/coupletherapy3.webp" class="img-fluid rounded" alt="Family Support"
                                loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="doctors-suggestion2" data-aos="fade-up">
        <div class="container-xl">
            <div class="d-head">
                <h2 class="heading">Our Expert Doctors for Couple Counseling</h2>
                <p class="subheading">Meet our experienced doctors who specialize in Couple counseling and related
                    issues.</p>
            </div>
            <div class="doctors-list">
                <!-- Doctor 1 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Amina-Siddiqui.webp" alt="Dr. Amina-Siddiqui" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Amina-Siddiqui</h3>
                        <p class="specialization">Family Counseling Specialist</p>
                        <p class="experience">10+ years of experience</p>
                        <p class="description">Dr. Amina specializes in resolving family conflicts and improving
                            communication.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-09.php"  class="contact-btn">Contact Dr.
                            Amina</a>
                    </div>
                </div>

                <!-- Doctor 2 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Fatima-Hassan.webp" alt="Dr. Fatima-Hassan" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Fatima-Hassan</h3>
                        <p class="specialization">Child and Teen Counseling Expert</p>
                        <p class="experience">8+ years of experience</p>
                        <p class="description">Dr. Fatima is a compassionate and experienced Counsellor specializing in
                            relationship and emotional well-being.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-10.php"  class="contact-btn">Contact Dr.
                            Fatima</a>
                    </div>
                </div>

                <!-- Doctor 3 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Azaan-Sikander.webp" alt="Dr. Azaan-Sikander" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Azaan-Sikander</h3>
                        <p class="specialization">Couples Therapy Specialist</p>
                        <p class="experience">12+ years of experience</p>
                        <p class="description">Dr. Azaan helps couples build stronger and healthier relationships.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-12.php"  class="contact-btn">Contact Dr.
                            Azaan</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------Stress  Counseling Section ------------------------>
    <div class="main-heading" data-aos="fade-up" id="stress-counseling">
        <h1>"Stress & Anxiety Counseling"</h1>
    </div>
    <section class="stress-counseling pb-5" data-aos="fade-up">
        <div class="container-xl">
            <div class="row gy-4">
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <img src="Images/blog-1.webp" class="img-fluid rounded main-img" alt="Family Therapy"
                                loading="lazy">
                        </div>
                        <div class="col-lg-6 d-flex flex-column gap-3">
                            <img src="Images/blog-3.webp" class="img-fluid rounded small-img" data-aos="fade-up"
                                data-aos-delay="200" alt="Therapy Session" loading="lazy">
                            <img src="Images/blog-4.webp" class="img-fluid rounded small-img" data-aos="fade-up"
                                data-aos-delay="300" alt="Family Support" loading="lazy">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h1 class="heading">Stress & Anxiety Counseling</h1>
                    <p class="fs-5">
                        Stress & Anxiety Counseling helps individuals manage overwhelming emotions, reduce stress
                        levels, and regain control over their mental well-being.
                        Whether facing work pressure, personal struggles, or anxiety disorders, our experts provide
                        effective coping strategies for a balanced and healthier life.
                    </p>
                    <ul>
                        <li><span><strong>Effective Stress Management –</strong> Learn techniques to reduce daily stress
                                and improve overall well-being.</span></li>
                        <li><span><strong>Anxiety Reduction –</strong> Develop coping mechanisms to handle anxiety in
                                personal and professional life.</span></li>
                        <li><span><strong>Emotional Resilience –</strong> Build mental strength to navigate challenges
                                with confidence and calmness.</span></li>
                    </ul>

                </div>

            </div>
        </div>
    </section>
    <section class="doctors-suggestion3" data-aos="fade-up">
        <div class="container-xl">
            <div class="d-head">
                <h2 class="heading">Our Expert Doctors for Stress & Anxiety Counseling</h2>
                <p class="subheading">Meet our experienced specialists who help individuals manage stress, overcome
                    anxiety, and achieve mental well-being.</p>
            </div>
            <div class="doctors-list">
                <!-- Doctor 1 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Ahmed-Khan.png" alt="Dr. Ahmed-Khan" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Ahmed-Khan</h3>
                        <p class="specialization">Stress Management Expert</p>
                        <p class="experience">15+ years of experience</p>
                        <p class="description">Dr. Ahmed specializes in helping individuals manage stress through
                            mindfulness, relaxation techniques, and cognitive strategies.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-01.php"  class="contact-btn">Contact Dr.
                            Ahmed</a>
                    </div>
                </div>

                <!-- Doctor 2 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Ayesha-Butt.webp" alt="Dr. Ayesha-Butt" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Ayesha-Butt</h3>
                        <p class="specialization">Anxiety Disorder Specialist</p>
                        <p class="experience">10+ years of experience</p>
                        <p class="description">Dr. Ayesha provides therapy and personalized treatment plans for
                            individuals struggling with anxiety and panic disorders.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-02.php"  class="contact-btn">Contact Dr.
                            Ayesha</a>
                    </div>
                </div>

                <!-- Doctor 3 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Sadia-Malik.webp" alt="Dr. Sadia-Malik" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Sadia-Malik</h3>
                        <p class="specialization">Cognitive Behavioral Therapist</p>
                        <p class="experience">12+ years of experience</p>
                        <p class="description">Dr. Sadia helps patients overcome anxiety using evidence-based CBT
                            techniques to change negative thought patterns.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-04.php"  class="contact-btn">Contact Dr.
                            Sadia</a>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!------------------------Cognitive Therapy Section ------------------------>
    <div class="main-heading" data-aos="fade-up" id="cbt-counseling">
        <h1>"Cognitive Behavioral Therapy"</h1>
    </div>
    <section class="CognitiveBehavioral-Therapy pb-5" data-aos="fade-up">
        <div class="container-xl">
            <div class="row gy-4">
                <div class="col-lg-6">
                    <h1 class="heading">Cognitive Behavioral Therapy</h1>
                    <p class="fs-5">
                        Cognitive Behavioral Therapy (CBT) helps individuals identify and change negative thought
                        patterns and behaviors.
                        Whether dealing with anxiety, depression, or stress, our experts provide practical tools to
                        improve mental well-being
                        and foster a positive mindset.
                    </p>
                    <ul>
                        <li>
                            <span>
                                <strong>Identify Negative Thoughts –</strong> Learn to recognize and challenge unhelpful
                                or distorted thinking patterns.
                            </span>
                        </li>
                        <li>
                            <span>
                                <strong>Behavioral Change –</strong> Develop strategies to replace negative behaviors
                                with positive, constructive actions.
                            </span>
                        </li>
                        <li>
                            <span>
                                <strong>Emotional Regulation –</strong> Gain skills to manage emotions effectively and
                                reduce stress or anxiety.
                            </span>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <img src="Images/blog-2.webp" class="img-fluid rounded main-img" alt="Family Therapy"
                                loading="lazy">
                        </div>
                        <div class="col-lg-6 d-flex flex-column gap-3">
                            <img src="Images/cbt1.webp" class="img-fluid rounded small-img" data-aos="fade-up"
                                data-aos-delay="200" alt="Therapy Session" loading="lazy">
                            <img src="Images/cbt2.webp" class="img-fluid rounded small-img" data-aos="fade-up"
                                data-aos-delay="300" alt="Family Support" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------Doctors Suggestion Section ------------------------>
    <section class="doctors-suggestion" data-aos="fade-up">
        <div class="container-xl">
            <div class="d-head">
                <h2 class="heading">Our Expert Doctors for Cognitive Behavioral Therapy</h2>
                <p class="subheading">Meet our experienced therapists who specialize in Cognitive Behavioral Therapy to
                    help individuals manage negative thought patterns and improve mental well-being.</p>
            </div>
            <div class="doctors-list">
                <!-- Doctor 1 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Kamran-Zafar.webp" alt="Dr.Kamran-Zafar" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Kamran-Zafar</h3>
                        <p class="specialization">CBT Specialist</p>
                        <p class="experience">15+ years of experience</p>
                        <p class="description">Dr. Kamran helps individuals reframe negative thoughts and develop
                            coping strategies for anxiety and depression.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-13.php"  class="contact-btn">Contact Dr.
                            Kamran</a>
                    </div>
                </div>

                <!-- Doctor 2 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Farah-Anwar.webp" alt="Dr. Farah-Anwar" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Farah-Anwar</h3>
                        <p class="specialization">Behavioral Therapy Expert</p>
                        <p class="experience">10+ years of experience</p>
                        <p class="description">Dr. Farah specializes in treating anxiety disorders, PTSD, and phobias
                            through evidence-based CBT techniques.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-14.php"  class="contact-btn">Contact Dr.
                            Farah</a>
                    </div>
                </div>

                <!-- Doctor 3 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Saira-Iqbal.webp" alt="Dr. Saira-Iqbal" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Saira-Iqbal</h3>
                        <p class="specialization">Cognitive Restructuring Specialist</p>
                        <p class="experience">12+ years of experience</p>
                        <p class="description">Dr. Saira helps patients overcome depression and stress by modifying
                            thought patterns and behaviors.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-15.php"  class="contact-btn">Contact Dr.
                            Saira</a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!------------------------Mental-Wellness Counseling Section ------------------------>
    <div class="main-heading" data-aos="fade-up" id="mental-counseling">
        <h1>"Mental-health Counseling"</h1>
    </div>
    <section class="stress-counseling pb-5" data-aos="fade-up">
        <div class="container-xl">
            <div class="row gy-4">
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <img src="Images/mental03.webp" class="img-fluid rounded main-img" alt="Family Therapy"
                                loading="lazy">
                        </div>
                        <div class="col-lg-6 d-flex flex-column gap-3">
                            <img src="Images/mental02.webp" class="img-fluid rounded small-img" data-aos="fade-up"
                                data-aos-delay="200" alt="Therapy Session" loading="lazy">
                            <img src="Images/mental01.webp" class="img-fluid rounded small-img" data-aos="fade-up"
                                data-aos-delay="300" alt="Family Support" loading="lazy">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h1 class="heading">Mental-health Counseling</h1>
                    <p class="fs-5">
                        Mental Health Counseling provides individuals with the support and tools needed to navigate
                        emotional challenges, enhance self-awareness, and improve overall psychological well-being.
                        Whether dealing with stress, trauma, or mental health conditions, our experts offer
                        compassionate guidance to foster resilience and emotional balance.
                    </p>
                    <ul>
                        <li><span><strong>Improved Emotional Well-being –</strong> Learn strategies to manage emotions
                                effectively and achieve a healthier state of mind.</span></li>
                        <li><span><strong>Coping with Mental Health Challenges –</strong> Develop techniques to address
                                anxiety, depression, and other psychological concerns.</span></li>
                        <li><span><strong>Resilience and Self-Growth –</strong> Build the mental strength needed to
                                overcome obstacles and lead a fulfilling life.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section class="doctors-suggestion3" data-aos="fade-up">
        <div class="container-xl">
            <div class="d-head">
                <h2 class="heading">Our Expert Doctors for Mental Wellness</h2>
                <p class="subheading">Meet our experienced specialists who promote emotional well-being, resilience, and
                    a balanced state of mind.</p>
            </div>
            <div class="doctors-list">
                <!-- Doctor 1 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Bilal-Haider.webp" alt="Dr. Bilal-Haider" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Bilal-Haider</h3>
                        <p class="specialization">Stress & Emotional Wellness Coach</p>
                        <p class="experience">15+ years of experience</p>
                        <p class="description">Dr. Bilal helps individuals enhance emotional resilience through
                            mindfulness, relaxation techniques, and lifestyle strategies.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-05.php"  class="contact-btn">Contact Dr.
                            Bilal</a>
                    </div>
                </div>

                <!-- Doctor 2 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Nadia-Rehman.webp" alt="Dr. Nadia-Rehman" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Nadia-Rehman</h3>
                        <p class="specialization">Mental Wellness Therapist</p>
                        <p class="experience">10+ years of experience</p>
                        <p class="description">Dr. Nadia provides therapy for individuals aiming to achieve emotional
                            balance, reduce anxiety, and improve daily well-being.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-08.php"  class="contact-btn">Contact Dr.
                            Nadia</a>
                    </div>
                </div>

                <!-- Doctor 3 -->
                <div class="doctor-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="doctor-image">
                        <img src="Images/DOCTORS/Hassan-Ali.webp" alt="Dr. Hassan-Ali" loading="lazy">
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Hassan-Ali</h3>
                        <p class="specialization">Holistic Mental Wellness Expert</p>
                        <p class="experience">12+ years of experience</p>
                        <p class="description">Dr. Hassan uses evidence-based techniques, including CBT and mindfulness,
                            to help individuals cultivate a healthier mental state.</p>
                        <a href="OtherPages/ABOUT-DOCTORS/doc-16.php"  class="contact-btn">Contact Dr.
                            Hassan</a>
                    </div>
                </div>
            </div>

        </div>
        <!-- CTA buttons -->
        <div class="mt-5 CTA" data-aos="fade-up" data-aos-delay="400">
            <p class="cta-p">Schedule your appointment today and start your journey to wellness! 💙</p>
            <button type="button"><a href="appoinment.php"><span class="b01">Book your </span> Appoinment</a></button>
        </div>
    </section>

    <!------------------------Footer Section ------------------------>
     <?php
   require "assets/footer.php";
   ?>

    <?php
   require "assets/footerlink.php";
   ?>
    <script src="JS/About.js"></script>
</body>

</html>