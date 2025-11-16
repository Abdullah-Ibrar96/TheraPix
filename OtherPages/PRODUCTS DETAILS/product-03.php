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
            <img src="../../Images/WELLNESS-PRODUCTS/ITEMS/CBT-workbook.webp" alt="CBT Workbook for Anxiety">
            <div class="info-text">
                <h1>CBT Workbook for Anxiety</h1>
                <p>
                    Take control of your thoughts and emotions with the **CBT Workbook for Anxiety**. This guided
                    workbook
                    uses Cognitive Behavioral Therapy techniques to help you recognize and reframe negative thinking
                    patterns,
                    reduce stress, and build emotional resilience.
                </p>
                <p>
                    Designed by mental health professionals, this workbook includes structured exercises to help you
                    challenge anxious thoughts, practice mindfulness, and develop healthier coping strategies.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Step-by-Step Exercises:</strong> CBT-based activities to help you identify and challenge
                    anxiety triggers.</p>
                <p><strong>Journaling & Reflection:</strong> Guided pages for self-reflection and mindfulness tracking.
                </p>
                <p><strong>Science-Backed Strategies:</strong> Evidence-based techniques proven to reduce anxiety
                    symptoms.</p>
                <p><strong>Progress Tracking:</strong> Worksheets to monitor your growth and track improvements over
                    time.</p>
                <p><strong>Easy-to-Follow Layout:</strong> A structured and simple approach for beginners and experts
                    alike.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2800<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Monday, April 8</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>

                
   <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="13"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="CBT Workbook for Anxiety">
    <input type="hidden" name="product_price" value="2800">
    <input type="hidden" name="product_image" value="../Images/WELLNESS-PRODUCTS/ITEMS/CBT-workbook.webp">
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
                <p>"This workbook has been a lifesaver. The exercises are practical and truly helped me manage my
                    anxiety."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Aliya Siddiqui</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I have tried many anxiety self-help books, but this one is structured in a way that actually works!"
                </p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Hamza Rauf</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"The journal prompts in this book helped me reframe my negative thoughts and find peace. Highly
                    recommend!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Sara Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"A great resource for anyone struggling with anxiety. The exercises feel like mini therapy sessions."
                </p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"The perfect mix of mindfulness and CBT techniques. It's made a huge difference in my daily routine."
                </p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Nida Farooq</strong>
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