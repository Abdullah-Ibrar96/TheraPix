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
            <img src="../../Images/WELLNESS-PRODUCTS/ITEMS/motivational-cards.webp" alt="Motivational Quote Cards">
            <div class="info-text">
                <h1>Motivational Quote Cards</h1>
                <p>
                    Stay inspired every day with the **Motivational Quote Cards**! These beautifully crafted cards
                    feature powerful quotes to uplift your spirit, boost motivation, and encourage a growth mindset.
                </p>
                <p>
                    Whether you're looking for daily inspiration, a productivity boost, or a thoughtful gift,
                    these cards are perfect for enhancing positivity in your life.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Daily Motivation:</strong> 50 inspiring quotes from influential figures.</p>
                <p><strong>Elegant Design:</strong> Aesthetic typography and high-quality prints.</p>
                <p><strong>Portable & Versatile:</strong> Keep on your desk, carry in your wallet, or gift to loved
                    ones.</p>
                <p><strong>Mindset Booster:</strong> Encourages resilience, optimism, and productivity.</p>
                <p><strong>Premium Quality:</strong> Durable, eco-friendly material with a luxurious feel.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2200<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Monday, April 15</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>


                  <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="16"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Motivational Quote Cards">
    <input type="hidden" name="product_price" value="2200">
    <input type="hidden" name="product_image" value="../Images/WELLNESS-PRODUCTS/ITEMS/motivational-cards.webp">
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
                <p>"These quote cards keep me motivated every morning! They are a perfect addition to my workspace."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hamza Sheikh</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I love the quality and design. The quotes are inspiring and well-selected!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Areeba Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"A wonderful gift idea! I got these for my best friend, and she absolutely loves them!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"I carry one in my wallet every day for an extra dose of motivation. Highly recommend!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Mahira Saad</strong>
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