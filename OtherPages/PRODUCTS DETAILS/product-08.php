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
            <img src="../../Images/WELLNESS-PRODUCTS/ITEMS/habit-tracker.webp" alt="Happiness Habit Tracker">
            <div class="info-text">
                <h1>Happiness Habit Tracker</h1>
                <p>
                    Build a happier and healthier life with the "Happiness Habit Tracker." This thoughtfully designed
                    tracker helps you cultivate daily positive habits, stay motivated, and monitor your emotional
                    well-being over time.
                </p>
                <p>
                    With sections for gratitude, mood tracking, goal setting, and self-care, this tracker is the
                    perfect companion to keep you accountable on your happiness journey.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Daily Habit Tracking:</strong> Monitor your progress and build consistency.</p>
                <p><strong>Gratitude & Mood Logs:</strong> Reflect on daily moments of joy.</p>
                <p><strong>Goal Setting:</strong> Set and achieve wellness goals with ease.</p>
                <p><strong>Self-Care Reminders:</strong> Stay on top of your emotional and mental well-being.</p>
                <p><strong>Premium Quality:</strong> Durable, eco-friendly paper with a smooth writing surface.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2800<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Monday, April 15</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>
          <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="18"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Happiness Habit Tracker">
    <input type="hidden" name="product_price" value="2800">
    <input type="hidden" name="product_image" value="../Images/WELLNESS-PRODUCTS/ITEMS/habit-tracker.webp">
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
                <p>"This habit tracker has been a game-changer! I feel more in control of my happiness."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Aliya Saeed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"Simple yet effective. The gratitude section is my favorite part!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Umar Farooq</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Such a well-organized tracker. Helps me stay motivated every day."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Sara Javed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"I used to struggle with consistency, but this tracker makes it so easy!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Hassan Tariq</strong>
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