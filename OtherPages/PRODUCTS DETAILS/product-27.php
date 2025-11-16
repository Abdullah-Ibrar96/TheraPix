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
            <img src="../../Images/THERAPY-AIDS/ITEMS/soothing-kit.webp" alt="Self-Soothing Toolkit">
            <div class="info-text">
                <h1>Self-Soothing Toolkit</h1>
                <p>
                    The **Self-Soothing Toolkit** is designed to help you manage stress, anxiety, and emotional
                    overwhelm with ease. This thoughtfully curated kit includes various relaxation tools, guided
                    techniques, and comforting accessories that encourage mindfulness and inner peace.
                </p>
                <p>
                    Whether you're looking for instant calm during a stressful day or a long-term emotional regulation
                    solution, this toolkit provides everything you need to create a soothing, healing space for
                    yourself.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Comprehensive Toolkit:</strong> Includes aromatherapy oils, stress balls, affirmation cards,
                    guided breathing exercises, and more.</p>
                <p><strong>Designed by Experts:</strong> Created with input from therapists to support emotional
                    well-being and self-regulation techniques.</p>
                <p><strong>Instant Calm Anywhere:</strong> Portable and easy to use at home, work, or while traveling.
                </p>
                <p><strong>Ideal for Anxiety & Stress Relief:</strong> Helps reduce tension, enhance focus, and promote
                    relaxation through scientifically-backed methods.</p>
                <p><strong>Customizable Practices:</strong> Offers different self-care strategies, so you can choose
                    what works best for your unique needs.</p>
                <p><strong>Safe & Natural Materials:</strong> All included items are made with skin-friendly, non-toxic
                    materials for a safe and enjoyable experience.</p>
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
    <input type="hidden" name="product_id" value="37"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Trauma Healing Workbook">
    <input type="hidden" name="product_price" value="2200">
    <input type="hidden" name="product_image" value="../Images/THERAPY-AIDS/ITEMS/soothing-kit.webp">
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
                <p>"This toolkit has changed my self-care routine! The stress ball and breathing cards are my favorite."
                </p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hina Tariq</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I struggle with anxiety, and this kit has been a lifesaver. The guided relaxation exercises are
                    amazing!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Zafar</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"The scent of the essential oils is so calming, and I love the affirmations included. Definitely
                    worth it!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Saira Javed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"Perfect for stressful days! I keep it on my desk, and it helps me stay grounded during work."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hamza Nadeem</strong>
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
