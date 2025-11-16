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
            <img src="../../Images/RELAXATION-PRODUCTS/ITEMS/mat-and-pillow.webp" alt="Acupressure Mat & Pillow Set">
            <div class="info-text">
                <h1>Acupressure Mat & Pillow Set</h1>
                <p>
                    Experience ultimate relaxation and pain relief with our **Acupressure Mat & Pillow Set**. This set
                    is designed to stimulate pressure points, relieve muscle tension, and promote overall well-being.
                </p>
                <p>
                    By applying gentle acupressure to your back, neck, and shoulders, this set helps to improve
                    circulation, reduce stress, and provide relief from chronic pain. Ideal for use at home, after
                    workouts, or for deep relaxation.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Full-Body Acupressure Therapy:</strong> Designed to target multiple pressure points,
                    providing relief to the back, neck, shoulders, and legs.</p>
                <p><strong>Reduces Stress & Anxiety:</strong> Helps release endorphins, promoting relaxation and
                    reducing stress levels naturally.</p>
                <p><strong>Enhances Circulation:</strong> The strategically placed acupressure spikes stimulate blood
                    flow, improving oxygen delivery to muscles.</p>
                <p><strong>Portable & Lightweight:</strong> Easy to carry for use at home, work, or even while
                    traveling.</p>
                <p><strong>Premium Eco-Friendly Material:</strong> Made with high-quality, non-toxic materials that are
                    safe for all skin types.</p>
                <p><strong>Muscle Recovery & Pain Relief:</strong> Aids in relieving muscle tension, headaches, and
                    chronic back pain without medication.</p>
                <p><strong>Supports Deep Relaxation:</strong> Laying on the mat for just 10–30 minutes a day can help
                    promote deeper relaxation and better sleep quality.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.3500<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Monday, April 15</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>
     <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="28"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Acupressure Mat & Pillow Set">
    <input type="hidden" name="product_price" value="3500">
    <input type="hidden" name="product_image" value="../Images/RELAXATION-PRODUCTS/ITEMS/mat-and-pillow.webp">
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
                <p>"This mat is a game-changer! Relieves my back pain instantly after a long day."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ali Hassan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"Was skeptical at first, but this works wonders! Feels like a professional massage."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Sana Javed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Perfect for muscle relaxation! Helps with my post-workout recovery."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Bilal Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"Great investment for anyone dealing with stress or chronic pain!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Maria Zubair</strong>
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