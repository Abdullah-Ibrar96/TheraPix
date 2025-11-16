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
            <img src="../../Images/RELAXATION-PRODUCTS/ITEMS/bath-bomb.jpg" alt="Aromatherapy Bath Bomb Set">
            <div class="info-text">
                <h1>Aromatherapy Bath Bomb Set</h1>
                <p>
                    Transform your bath into a luxurious spa experience with our **Aromatherapy Bath Bomb Set**. Infused
                    with premium essential oils, these bath bombs provide deep relaxation, skin nourishment, and an
                    uplifting sensory escape.
                </p>
                <p>
                    Each bath bomb is crafted with natural ingredients, including **Epsom salt, coconut oil, and shea
                    butter**, designed to **moisturize, detoxify, and soothe sore muscles**. Perfect for unwinding after
                    a long day, improving sleep, and indulging in self-care.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Six Unique Scents:</strong> Each bath bomb features a different essential oil blend,
                    including **lavender, eucalyptus, rose, peppermint, chamomile, and citrus** for diverse relaxation
                    benefits.</p>
                <p><strong>Deep Relaxation:</strong> Infused with **pure essential oils**, these bath bombs help
                    relieve stress, reduce tension, and improve mood.</p>
                <p><strong>Skin Hydration & Nourishment:</strong> Enriched with **coconut oil and shea butter**,
                    leaving your skin **soft, hydrated, and glowing** after every bath.</p>
                <p><strong>100% Natural & Chemical-Free:</strong> Made with **organic ingredients, free from
                    parabens, sulfates, and artificial fragrances**—safe for sensitive skin.</p>
                <p><strong>Therapeutic Benefits:</strong> Contains **Epsom salt**, known for **soothing sore muscles,
                    improving circulation, and detoxifying the body**.</p>
                <p><strong>Perfect Gift Set:</strong> Beautifully packaged, making it an **ideal gift for birthdays,
                    anniversaries, or self-care treats**.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2500<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Tuesday, April 16</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>
   <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="27"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Heated Eye Mask">
    <input type="hidden" name="product_price" value="2500">
    <input type="hidden" name="product_image" value="../Images/RELAXATION-PRODUCTS/ITEMS/eye-mask.webp">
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
                <p>"These bath bombs are pure magic! My skin feels incredibly soft after every bath."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hina Javed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"The scents are so soothing, especially the lavender and chamomile. Helps me sleep better!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ali Nawaz</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Gifted this set to my mom, and she absolutely loves it! Great quality and packaging."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Sana Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"Very relaxing after a long day. The essential oils make such a difference!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Muhammad Raza</strong>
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