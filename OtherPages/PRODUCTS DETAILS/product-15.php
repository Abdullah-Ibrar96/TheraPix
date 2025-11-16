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
            <img src="../../Images/RELAXATION-PRODUCTS/ITEMS/oil-diffuser.webp" alt="Essential Oil Diffuser">
            <div class="info-text">
                <h1>Essential Oil Diffuser</h1>
                <p>
                    Transform your space into a calming sanctuary with our **Essential Oil Diffuser**. Designed to
                    disperse natural fragrances evenly, it enhances relaxation, improves air quality, and creates a
                    spa-like atmosphere in your home or office.
                </p>
                <p>
                    Whether you're unwinding after a long day, meditating, or simply refreshing your environment, this
                    diffuser provides **long-lasting mist, customizable LED lighting, and whisper-quiet operation** for
                    an enhanced aromatherapy experience.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Advanced Ultrasonic Technology:</strong> Delivers a fine, cool mist that distributes
                    essential oils effectively while maintaining air humidity.</p>
                <p><strong>Customizable LED Lighting:</strong> Features multiple color options, allowing you to create
                    the perfect ambiance for relaxation or focus.</p>
                <p><strong>Whisper-Quiet Operation:</strong> Designed for undisturbed sleep and work, ensuring no noise
                    interference.</p>
                <p><strong>Multiple Timer Settings:</strong> Choose from **1-hour, 3-hour, 6-hour**, or continuous mist
                    mode to suit your needs.</p>
                <p><strong>Large Water Capacity:</strong> With a **500ml tank**, enjoy long-lasting diffusion without
                    frequent refills.</p>
                <p><strong>Automatic Shut-Off:</strong> Built-in safety feature turns off the diffuser when water runs
                    out, preventing overheating.</p>
                <p><strong>Aesthetic & Compact Design:</strong> Stylish wood-grain finish blends seamlessly with any
                    décor, making it a beautiful addition to any space.</p>
                <p><strong>Health & Well-Being Benefits:</strong> Helps reduce stress, improve sleep, boost mood, and
                    promote a cleaner, fresher indoor environment.</p>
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
    <input type="hidden" name="product_id" value="25"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Essential Oil Diffuser">
    <input type="hidden" name="product_price" value="3500">
    <input type="hidden" name="product_image" value="../Images/RELAXATION-PRODUCTS/ITEMS/oil-diffuser.webp">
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
                <p>"This diffuser has transformed my bedroom into a peaceful retreat. Love the LED light options!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hina Arif</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"Perfect for my meditation sessions. The mist lasts for hours, and the scent lingers beautifully."
                </p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hassan Javed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Love the wood finish—it looks elegant in my living room. Works silently and effectively."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Rabia Siddiqui</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"I was skeptical at first, but this diffuser really helps me sleep better at night!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Ali Rehman</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"Bought this as a gift for my sister, and she absolutely loves it! Great product!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Sana Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"Great value for money! The timer settings are super useful, and the fragrance distribution is
                    amazing."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Ahmed</strong>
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