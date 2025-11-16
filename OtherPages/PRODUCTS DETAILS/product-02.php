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
            <img src="../../Images/WELLNESS-PRODUCTS/ITEMS/gratitude-journal.webp" alt="gratitude journal">
            <div class="info-text">
                <h1>5-Minute Gratitude Journal</h1>
                <p>
                    Transform your mindset with the **5-Minute Gratitude Journal**! This simple yet powerful tool helps
                    you cultivate positivity and mindfulness with daily reflection exercises. By dedicating just five
                    minutes a day, you can shift your focus towards gratitude, happiness, and personal growth.
                </p>
                <p>
                    Designed for busy individuals, this journal provides structured yet flexible prompts to help you
                    acknowledge the good in every day. Whether you're starting your gratitude journey or looking for
                    a new way to boost your emotional well-being, this journal is your perfect companion.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Daily Gratitude Prompts:</strong> Simple, thought-provoking prompts help you reflect on the
                    positive moments in your life.</p>
                <p><strong>Quick and Easy:</strong> Spend just 5 minutes a day to boost your mental wellness and
                    cultivate appreciation.</p>
                <p><strong>Reflection Pages:</strong> Weekly check-ins allow you to review your progress and celebrate
                    small victories.</p>
                <p><strong>Inspirational Quotes:</strong> Thoughtful quotes to keep you motivated on your gratitude
                    journey.</p>
                <p><strong>Eco-Friendly & High-Quality:</strong> Made from sustainable materials, ensuring durability
                    while being kind to the planet.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.3200<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Friday, April 5</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>
          <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="12"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="5-Minute Gratitude Journal">
    <input type="hidden" name="product_price" value="3200">
    <input type="hidden" name="product_image" value="../Images/WELLNESS-PRODUCTS/ITEMS/gratitude-journal.webp">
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
                <p>"This journal has completely changed my perspective on life. Spending just a few minutes a day
                    focusing on gratitude has made me more positive and mindful."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Amina Qureshi</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I love how simple yet effective this journal is. The prompts make it easy to build a habit of
                    gratitude without feeling overwhelmed."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Bilal Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"The quality of this journal is amazing, and I appreciate that it’s made from eco-friendly materials.
                    Highly recommended for anyone looking to improve their mental well-being!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Zara Javed</strong>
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