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
       <!----------------------Nav bar complete------------------------>
    <div class="info-container" data-aos="fade-up">

        <!-- PRODUCT INTRO -->
        <div class="product-info">
            <img src="../../Images/THERAPY-AIDS/ITEMS/CBT-flashcards.webp" alt="CBT Therapy Flashcards">
            <div class="info-text">
                <h1>CBT Therapy Flashcards</h1>
                <p>
                    Transform your mental well-being with our **CBT Therapy Flashcards**. Designed by psychologists,
                    these
                    flashcards provide practical exercises, coping strategies, and thought-challenging techniques to
                    help
                    you manage anxiety, depression, and negative thinking patterns effectively.
                </p>
                <p>
                    Whether you're using them for self-help, therapy sessions, or daily affirmations, these flashcards
                    serve as a powerful tool for cognitive restructuring and emotional resilience.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Evidence-Based Techniques:</strong> Developed with proven CBT strategies to combat negative
                    thoughts and foster positive mental habits.</p>
                <p><strong>100+ Flashcards:</strong> A comprehensive set covering self-awareness, emotion regulation,
                    mindfulness, and behavioral activation.</p>
                <p><strong>Therapist-Approved:</strong> Designed by licensed professionals to be used in therapy or for
                    personal growth.</p>
                <p><strong>Portable & Easy to Use:</strong> Compact design allows you to carry them anywhere and
                    practice
                    on the go.</p>
                <p><strong>Daily Affirmations & Exercises:</strong> Includes uplifting affirmations and structured
                    activities
                    for gradual mental transformation.</p>
                <p><strong>Durable & High-Quality:</strong> Made with premium materials to ensure long-term use and
                    repeated
                    reference.</p>
                <p><strong>For All Ages:</strong> Suitable for adults, teens, and even children with guidance, helping
                    them
                    develop emotional intelligence.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2200<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Tuesday, April 16</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>

   <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="29"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="CBT Therapy Flashcards">
    <input type="hidden" name="product_price" value="2200">
    <input type="hidden" name="product_image" value="../Images/THERAPY-AIDS/ITEMS/CBT-flashcards.webp">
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
                <p>"These flashcards are a game-changer! They helped me break negative thought cycles."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ayesha Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I use them in my therapy sessions, and my clients love the structured approach."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Dr. Omar Riaz</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Very helpful for anxiety management. The affirmations are powerful!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Fatima Malik</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"The exercises really help me practice mindfulness and stay grounded."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Usman Ali</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"Great for teens as well! I use these with my students to improve emotional regulation."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Zara Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"Highly recommended for self-help! It feels like having a therapist in your pocket."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Saeed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="600">
                <p>"I’ve gifted these to friends, and they absolutely love them!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Mehwish Tariq</strong>
            </div>
        </div>
    </div>

    <!-- COMMENT SECTION -->
    <div class="review-heading" data-aos="fade-up">
        <h1>Leave a Comment</h1>
    </div>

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
</body>

</html>