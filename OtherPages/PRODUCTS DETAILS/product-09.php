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
            <img src="../../Images/WELLNESS-PRODUCTS/ITEMS/messages-in-a-bottle.webp"
                alt="Positive Messages in a Bottle">
            <div class="info-text">
                <h1>Positive Messages in a Bottle</h1>
                <p>
                    Unlock daily inspiration with the "Positive Messages in a Bottle". This unique product contains a
                    collection of uplifting messages, carefully crafted to bring joy, motivation, and encouragement.
                </p>
                <p>
                    Each bottle is filled with small notes carrying heartfelt affirmations and positive thoughts, making
                    it a perfect gift for yourself or a loved one who needs a daily boost of positivity.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Daily Inspiration:</strong> 50+ messages to lift your spirits and boost motivation.</p>
                <p><strong>Beautiful Packaging:</strong> Aesthetic glass bottle with hand-rolled notes.</p>
                <p><strong>Perfect Gift:</strong> A thoughtful present for friends, family, and loved ones.</p>
                <p><strong>Mindfulness & Positivity:</strong> Encourages self-care and emotional well-being.</p>
                <p><strong>Eco-Friendly:</strong> Sustainably sourced materials for a guilt-free experience.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.1800<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Wednesday, April 17</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>

            

               <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="19"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Positive Messages in a Bottle">
    <input type="hidden" name="product_price" value="1800">
    <input type="hidden" name="product_image" value="../Images/WELLNESS-PRODUCTS/ITEMS/messages-in-a-bottle.webp">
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
                <p>"Absolutely love these messages! Each day, I pull out a note, and it lifts my mood instantly!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Zara Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"Such a thoughtful and creative product! The messages are truly inspiring."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Bilal Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Bought this as a gift for my friend going through a tough time. She absolutely loved it!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Samina Javed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"A beautiful way to start the day with a positive mindset. Highly recommended!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Rameez Ali</strong>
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