<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
   require "../../assets/navlink2.php";
   ?>
   <link rel="stylesheet" href="../../Css/info.css">
    <!----------------------Websites's Title------------------------>
    <title>TheraPix Clinic</title>

</head>

<body>
  <?php
   require "../../assets/navbar2.php";
   ?>
       <!----------------------Nav-bar start------------------------>
       <nav>
        <div class="nav-bar">
            <div class="navlink">
                <ul class="nav-linkss ps-0 m-0">
                    <li><a class="hov" href="../../index.php" >Home</a></li>
                    <li><a class="hov" href="../../about.php" >About</a></li>
                    <!---------Product dropdown-------->
                    <li class="dropdown1">
                        <a class="hov" href="../../products.php" >Products</a>
                        <ul class="dropdown-menu1">
                            <li><a href="../../products.php#journals" >Journals</a></li>
                            <li><a href="../../products.php#relaxation" >Relaxation</a></li>
                            <li><a href="../../products.php#resources" >Resources</a></li>
                        </ul>
                    </li>
                    <!---------Services dropdown-------->
                    <li class="dropdown1">
                        <a class="hov" href="../../service.php" >Services</a>
                        <ul class="dropdown-menu1">
                            <li><a href="../../service.php#family-counseling" >Family</a></li>
                            <li><a href="../../service.php#couple-counseling" >Couple</a></li>
                            <li><a href="../../service.php#teen-counseling" >Youth</a></li>
                        </ul>
                    </li>
                    <li class="hov-hide01"><a class="hov" href="../../discountandoffers.php" >Offers and
                            Discounts</a></li>
                    <li class="hov-hide01"><a class="hov" href="../../contact.php" >Contact Us</a></li>
                    <li class="hov-hide02"><a href="../../discountandoffers.php" >Best offer</a></li>
                    <li class="hov-hide02"><a href="../../contact.php" >Reach Out</a></li>
                </ul>
                <!---------Appoinment button-------->
                <div class="apt-btn">
                    <button><a href="../../appoinment.php" >Appoinment</a></button>
                </div>
            </div>
            <button class="menu-toggle"><i class="fa fa-bars"></i></button>
        </div>
    </nav>
       <!----------------------Nav bar complete------------------------>
    <div class="info-container" data-aos="fade-up">

        <!-- PRODUCT INTRO -->
        <div class="product-info">
            <img src="../../Images/WELLNESS-PRODUCTS/ITEMS/daily-mental-wellness-planner.avif" alt="planner">
            <div class="info-text">
                <h1>MENTAL WELLNESS PLANNER</h1>
                <p>
                    In today's fast-paced world, prioritizing mental health is more important than ever. The **Mental
                    Wellness Planner** is your dedicated companion on the journey to self-discovery, mindfulness, and
                    emotional well-being. Designed with care and intention, this planner offers a structured yet
                    flexible approach to help you cultivate a positive mindset and achieve your mental health goals.
                </p>
                <p>
                    The Mental Wellness Planner is more than just a planner; it's a holistic tool designed to support
                    your mental health journey. Whether you're a busy professional, a student, or anyone seeking to
                    enhance their mental well-being, this planner provides the structure and inspiration you need to
                    thrive.
                </p>
            </div>
        </div>
    </div>
    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Daily Mindfulness Exercises:</strong> Start each day with guided prompts that encourage
                    reflection and gratitude, helping you to center your thoughts and set a positive tone for the day
                    ahead.</p>
                <p><strong>Mood Tracking:</strong> Monitor your emotional patterns with easy-to-use mood tracking pages.
                    Gain insights into your feelings and identify triggers, empowering you to make informed decisions
                    about your mental health.</p>
                <p><strong>Goal-Setting Pages:</strong> Set achievable mental health goals and track your progress.
                    Whether it's practicing self-care, reducing stress, or improving your relationships, our planner
                    provides the framework to help you succeed.</p>
                <p><strong>Inspirational Quotes:</strong> Each section is adorned with motivational quotes to uplift
                    your spirit and inspire you to stay committed to your mental wellness journey.</p>
                <p><strong>Eco-Friendly Materials:</strong> Crafted with sustainability in mind, our planner is made
                    from high-quality, eco-friendly materials, ensuring that you can focus on your wellness without
                    compromising the planet.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.4200<sup>95</sup></h2>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>
               <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="11"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="MENTAL WELLNESS PLANNER">
    <input type="hidden" name="product_price" value="4200">
    <input type="hidden" name="product_image" value="../Images/WELLNESS-PRODUCTS/ITEMS/daily-mental-wellness-planner.avif">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>
                <div class="info">
                    <p><strong>Ships from:</strong>TheraPixClinic</p>
                    <p><strong>Sold by:</strong>TheraPixClinic</p>
                    <p><strong>Returns:</strong> 30-day refund/replacement</p>
                    <p><strong>Payment:</strong> Secure Transaction</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CLIENT REVIEWS -->
    <div class="review-heading" data-aos="fade-up">
        <h1>Client Reviews</h1>
    </div>

    <div class="reviews" data-aos="fade-up">
        <div class="reviews-section">
            <div class="review" data-aos="fade-up">
                <p>"This planner has truly transformed my daily routine! The mindfulness exercises help me start each
                    day with intention, and the mood tracking pages have given me valuable insights into my emotional
                    patterns. I can't recommend it enough!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ayesha Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I love the layout and design of the Mental Wellness Planner. The goal-setting pages are incredibly
                    helpful for keeping me focused on my mental health objectives. The only thing I wish for is a few
                    more inspirational quotes!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Hamza Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>As someone who struggles with anxiety, this planner has been a game-changer for me. The daily prompts
                    encourage me to reflect on my feelings, and I appreciate the eco-friendly materials. It feels good
                    to use a product that aligns with my values!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Fatima Sheikh</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"This planner is a great addition to my self-care routine. The daily exercises are simple yet
                    effective, and I love how it encourages me to take a moment for myself. I would love to see more
                    sections dedicated to self-care tips in future editions!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Ali Raza</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"I bought this planner a month ago, and I can already see a difference in my mindset. The mood
                    tracking has helped me identify triggers, and the goal-setting pages keep me accountable. It's a
                    beautiful product that I look forward to using every day!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Sana Malik</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"The Mental Wellness Planner is a fantastic tool for anyone looking to improve their mental health.
                    The features are well thought out, and I love the motivational quotes sprinkled throughout. My only
                    critique is that I wish it had more space for journaling."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hassan & Mariam</strong>
            </div>
        </div>
    </div>

    <!-- COMMENT SECTION -->
   
  <div class="comment-container" data-aos="fade-up">
        <form id="comment-form">
            <input type="text" id="name" placeholder="Your Name" required>
            <textarea id="comment" placeholder="Write your comment..." required></textarea>
            <label for="rating">
                <h3>Rate Our Product</h3>
            </label>
            <select id="rating" required>
                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>
            <button type="submit">Post Comment</button>
        </form>

        <h3>Customer Comments</h3>
        <div id="comment-section"></div>
    </div>
    

    <!-- Include jQuery (optional) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    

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
<script src="script.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>

</html>