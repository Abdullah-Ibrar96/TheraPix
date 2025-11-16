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
            <img src="../../Images/RELAXATION-PRODUCTS/ITEMS/weighted-blanket.webp" alt="Weighted Blanket (15 lbs)">
            <div class="info-text">
                <h1>Weighted Blanket (15 lbs)</h1>
                <p>
                    Wrap yourself in comfort with our **Weighted Blanket (15 lbs)**—designed to provide deep touch
                    pressure stimulation that helps reduce anxiety, improve sleep, and enhance relaxation.
                </p>
                <p>
                    Engineered with **premium breathable cotton** and evenly distributed glass beads, this weighted
                    blanket creates a soothing and calming effect, perfect for anyone dealing with stress, restlessness,
                    or sleep disorders. Whether you’re unwinding after a long day or looking for a more restful night,
                    this blanket will become your go-to companion for comfort.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Deep Pressure Therapy:</strong> Helps stimulate the feeling of security, reducing stress and
                    promoting relaxation for a more restful sleep.</p>
                <p><strong>High-Quality Fabric:</strong> Made with ultra-soft, breathable cotton for a cozy yet
                    comfortable feel that doesn’t trap heat.</p>
                <p><strong>Even Weight Distribution:</strong> Filled with **non-toxic glass beads** that are evenly
                    distributed to ensure consistent pressure across your body.</p>
                <p><strong>Ideal for Anxiety & Insomnia:</strong> Proven to help reduce anxiety, enhance mood, and
                    provide a sense of calm for those dealing with sleep disorders.</p>
                <p><strong>Perfect for All Seasons:</strong> The breathable material makes it great for year-round use,
                    keeping you warm in winter and cool in summer.</p>
                <p><strong>Machine Washable:</strong> Easy to clean with a **removable duvet cover**, ensuring hygiene
                    and longevity of the product.</p>
                <p><strong>Size & Weight:</strong> Designed for adults and teenagers, **15 lbs** weight provides
                    optimum pressure for relaxation.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs. 7500<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Monday, April 15</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>

   <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="21"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Weighted Blanket (15 lbs)">
    <input type="hidden" name="product_price" value="7500">
    <input type="hidden" name="product_image" value="../Images/RELAXATION-PRODUCTS/ITEMS/weighted-blanket.webp">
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
                <p>"This blanket has changed my sleep routine! I feel so calm and rested."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ayesha Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"Absolutely love how comfortable it is! Perfect for relaxing after a stressful day."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Omar Riaz</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"It took a few nights to adjust, but now I can’t sleep without it. Great for anxiety!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Fatima Malik</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"So soft and cozy! Helps me unwind after a long day at work."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Usman Ali</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"I bought this for my mother, and she loves it. Great for better sleep."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Zara Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"Very well-made and worth the price. Would definitely recommend!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Hassan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="600">
                <p>"The weight is perfect for me, and the material feels high quality!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Maryam Tariq</strong>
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