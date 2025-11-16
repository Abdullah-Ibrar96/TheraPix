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
            <img src="../../Images/THERAPY-AIDS/ITEMS/progress-tracker.webp" alt="Progress Tracker">
            <div class="info-text">
                <h1>Progress Tracker</h1>
                <p>
                    Stay on top of your goals with our **Progress Tracker** – the ultimate tool to measure, manage, and
                    maintain your daily productivity. Designed for professionals, students, and wellness enthusiasts,
                    this tracker helps you stay focused, motivated, and organized.
                </p>
                <p>
                    Whether you're tracking habits, fitness progress, mental well-being, or work milestones, this
                    planner is built to help you stay accountable and celebrate small wins every day!
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">
        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Goal-Oriented Layout:</strong> A well-structured format that helps you define short-term and
                    long-term goals with actionable steps.</p>
                <p><strong>Daily, Weekly & Monthly Tracking:</strong> Organized sections to monitor daily habits,
                    productivity levels, fitness, and wellness progress over time.</p>
                <p><strong>Mindfulness & Reflection:</strong> Includes space for gratitude journaling, self-assessment,
                    and personal reflections to encourage a balanced mindset.</p>
                <p><strong>Data-Driven Insights:</strong> Allows you to visualize patterns and trends in your routine
                    with easy-to-use progress charts.</p>
                <p><strong>Customizable Sections:</strong> Personalize the planner according to your unique lifestyle,
                    whether for work, study, health, or self-improvement.</p>
                <p><strong>Premium Quality:</strong> Made with high-quality paper, durable binding, and a sleek
                    minimalist design for ease of use and aesthetics.</p>
                <p><strong>Portable & Lightweight:</strong> Easy to carry, making it the perfect companion for busy
                    professionals, students, and goal-setters.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2200<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Monday, April 22</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>

   <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="35"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Progress Tracker">
    <input type="hidden" name="product_price" value="2200">
    <input type="hidden" name="product_image" value="../Images/THERAPY-AIDS/ITEMS/progress-tracker.webp">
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
                <p>"This tracker has completely changed how I manage my time. I feel so much more productive!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ayesha Iqbal</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"Simple yet effective! I love how it keeps me accountable for my daily habits."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Bilal Chaudhry</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"I use this for tracking my fitness progress, and it's made a huge difference in my consistency!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Maria Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"Really well-structured and easy to use. The reflection section is my favorite part!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Zainab Ahmed</strong>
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