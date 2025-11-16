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
            <img src="../../Images/RELAXATION-PRODUCTS/ITEMS/music-pack.webp" alt="Relaxation Music MP3 Pack">
            <div class="info-text">
                <h1>Relaxation Music MP3 Pack</h1>
                <p>
                    Immerse yourself in tranquility with our **Relaxation Music MP3 Pack**. This high-quality audio
                    collection is designed to help you **relieve stress, enhance focus, and improve sleep quality**.
                    Enjoy a selection of **soothing melodies, ambient nature sounds, and meditative rhythms** crafted by
                    sound therapy experts.
                </p>
                <p>
                    Perfect for **yoga, meditation, deep relaxation, or background ambiance**, this MP3 pack is a
                    must-have
                    for those seeking mental peace and emotional balance.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>High-Quality Audio:</strong> Professionally mastered MP3 tracks for a seamless experience.
                </p>
                <p><strong>Variety of Tracks:</strong> Includes deep relaxation, piano melodies, nature sounds, and
                    binaural beats.</p>
                <p><strong>Perfect for Sleep:</strong> Specially designed compositions to **improve sleep quality** and
                    reduce insomnia.</p>
                <p><strong>Meditation & Yoga:</strong> Enhance mindfulness, focus, and relaxation with calming tunes.
                </p>
                <p><strong>Portable & Digital:</strong> Downloadable format allows easy access on any device, anywhere.
                </p>
                <p><strong>Healing Frequencies:</strong> Incorporates **432Hz and 528Hz frequencies** known for deep
                    healing and emotional well-being.</p>
                <p><strong>Scientifically Proven Benefits:</strong> Supports stress relief, reduces anxiety, and
                    promotes overall mental health.</p>
                <p><strong>Instant Access:</strong> No waiting! Get instant digital delivery upon purchase.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2500<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Instant Digital Download</span></strong></p>
                <p class="location">📍 <span class="deliver">Available in Pakistan</span></p>

                <p class="stock">In Stock</p>

   <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="24"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Relaxation Music MP3 Pack">
    <input type="hidden" name="product_price" value="2500">
    <input type="hidden" name="product_image" value="../Images/RELAXATION-PRODUCTS/ITEMS/music-pack.webp">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>

                <div class="info">
                    <p><strong>Ships from:</strong>TheraPixClinic</p>
                    <p><strong>Sold by:</strong>TheraPixClinic</p>
                    <p><strong>Returns:</strong> Non-refundable digital product</p>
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
                <p>"Absolutely love this MP3 pack! The sounds are so calming and perfect for meditation."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ayesha Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"The best background music for yoga! It really helps me focus and relax."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Omar Riaz</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Very high-quality audio. The binaural beats have helped me with stress relief."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Fatima Malik</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"Great for sleep! The gentle rain and ocean waves make me fall asleep faster."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Usman Ali</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"I use this while studying, and it really helps me concentrate. Highly recommended!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Zara Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"I play this in my spa, and my clients love the ambiance it creates!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hira Yousaf</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="600">
                <p>"This is my go-to relaxation music. The piano melodies are so soothing."</p>
                <span class="rating">⭐⭐⭐⭐</span>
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