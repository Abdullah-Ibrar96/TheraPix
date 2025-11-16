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
            <img src="../../Images/RELAXATION-PRODUCTS/ITEMS/eye-mask.webp" alt="Heated Eye Mask">
            <div class="info-text">
                <h1>Heated Eye Mask</h1>
                <p>
                    Experience the ultimate relaxation with our **Heated Eye Mask**, designed to relieve eye strain,
                    reduce puffiness, and promote restful sleep. This innovative mask provides soothing warmth,
                    perfect for those suffering from dry eyes, headaches, or insomnia.
                </p>
                <p>
                    Whether you’re winding down after a long day or preparing for a good night’s sleep,
                    this eye mask offers a spa-like experience, gently relaxing your eye muscles and improving
                    circulation.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Adjustable Heat Settings:</strong> Choose from multiple temperature levels to customize
                    the warmth according to your comfort and needs.</p>
                <p><strong>Soft & Breathable Fabric:</strong> Made with ultra-soft, skin-friendly material
                    that ensures maximum comfort while you sleep or relax.</p>
                <p><strong>USB Powered:</strong> Conveniently powered by USB, making it easy to use at home,
                    in the office, or while traveling.</p>
                <p><strong>Relieves Eye Fatigue:</strong> Helps reduce eye strain caused by screen exposure,
                    long working hours, or lack of sleep.</p>
                <p><strong>Aromatherapy Compatible:</strong> Infused with a light lavender scent for an extra calming
                    effect,
                    enhancing your relaxation experience.</p>
                <p><strong>Auto Shut-Off for Safety:</strong> Comes with an automatic timer to prevent overheating
                    and ensure safe usage while you sleep.</p>
                <p><strong>Great for Dry Eyes & Sinus Relief:</strong> Provides gentle warmth to soothe dry eyes,
                    sinus pressure, and headaches.</p>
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
    <input type="hidden" name="product_id" value="26"> <!-- Unique ID for each product -->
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
                <p>"This eye mask is a lifesaver! It helps me relax before bed, and my sleep has improved tremendously."
                </p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Sana Iqbal</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I use this after long hours on my laptop. My eyes feel so much better and less tired!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"The warmth is just perfect, and I love the auto shut-off feature. Highly recommend!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Rabia Hassan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"My headaches have reduced significantly since using this. It’s now part of my daily routine."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hassan Riaz</strong>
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