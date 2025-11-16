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
            <img src="../../Images/THERAPY-AIDS/ITEMS/coloring-book.webp" alt="Mindfulness Coloring Book">
            <div class="info-text">
                <h1>Mindfulness Coloring Book</h1>
                <p>
                    Unwind and relax with the **Mindfulness Coloring Book**, designed to help you de-stress, enhance
                    creativity, and achieve mental clarity. Featuring beautifully intricate patterns, mandalas, and
                    nature-inspired illustrations, this book is perfect for all ages.
                </p>
                <p>
                    Engaging in coloring has been proven to reduce anxiety, improve focus, and promote mindfulness.
                    Whether you're a beginner or an experienced artist, this book will provide a peaceful escape from
                    daily stress.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Stress Relief & Relaxation:</strong> Coloring intricate patterns helps you focus, unwind, and
                    practice mindfulness, reducing anxiety and stress levels.</p>
                <p><strong>Beautiful Illustrations:</strong> Includes a variety of detailed mandalas, floral designs,
                    and abstract patterns that encourage creativity and artistic expression.</p>
                <p><strong>Thick, High-Quality Paper:</strong> Designed to prevent ink bleed-through, making it ideal
                    for
                    colored pencils, markers, or even watercolor paints.</p>
                <p><strong>Perfect for All Ages:</strong> Whether you're a beginner or an experienced artist, this
                    book provides a therapeutic and enjoyable coloring experience.</p>
                <p><strong>Portable & Convenient:</strong> Lightweight and easy to carry, allowing you to color
                    anywhere,
                    whether at home, on a trip, or during breaks.</p>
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
    <input type="hidden" name="product_id" value="33"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Mindfulness Coloring Book">
    <input type="hidden" name="product_price" value="2200">
    <input type="hidden" name="product_image" value="../Images/THERAPY-AIDS/ITEMS/coloring-book.webp">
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
                <p>"This coloring book is my go-to relaxation tool! The designs are so intricate and beautiful."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ayesha Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I love how therapeutic this is. The quality of the pages is excellent, and the patterns are
                    amazing."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Omar Riaz</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Perfect for anyone who loves art therapy. Helps me focus and relax after a long day."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Fatima Malik</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"I bought this for my daughter, and now we both use it together. A great bonding activity!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Usman Ali</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"I wish I had found this earlier! Helps me clear my mind and stay creative."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Zara Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"Great purchase! The pages are thick, so my markers don’t bleed through. Highly recommend."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Sana Farooq</strong>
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