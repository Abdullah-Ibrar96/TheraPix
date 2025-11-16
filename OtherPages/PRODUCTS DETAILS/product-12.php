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
            <img src="../../Images/RELAXATION-PRODUCTS/ITEMS/stress-balls.webp" alt="Calming Stress Ball Set">
            <div class="info-text">
                <h1>Calming Stress Ball Set</h1>
                <p>
                    Experience instant relief from stress and anxiety with our <strong>Calming Stress Ball Set</strong>.
                    Designed for both adults and kids, these premium stress balls help relieve tension, improve focus,
                    and promote relaxation through gentle pressure therapy.
                </p>
                <p>
                    Perfect for work, school, or meditation sessions, these durable and soft stress balls enhance
                    mindfulness, aid in hand therapy, and provide a soothing tactile experience to keep you feeling
                    balanced and stress-free.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Instant Stress Relief:</strong> Designed to help reduce stress and anxiety through gentle
                    squeezing and tactile stimulation.</p>
                <p><strong>Improves Focus & Concentration:</strong> Helps enhance cognitive function, making it great
                    for office workers, students, and individuals with ADHD.</p>
                <p><strong>Hand Therapy & Strength Training:</strong> Beneficial for individuals recovering from hand
                    injuries or looking to strengthen their grip and fingers.</p>
                <p><strong>Soft Yet Durable Design:</strong> Made with high-quality, non-toxic materials that withstand
                    repeated use without losing shape.</p>
                <p><strong>Multi-Sensory Experience:</strong> Textured surface provides a soothing, therapeutic feel to
                    calm nerves and promote relaxation.</p>
                <p><strong>Portable & Travel-Friendly:</strong> Small and lightweight, making it easy to carry in your
                    bag, car, or office desk for quick stress relief anywhere.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.1500<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Monday, April 15</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>
                <p class="stock">In Stock</p>

               

   <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="22"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Calming Stress Ball Set">
    <input type="hidden" name="product_price" value="1500">
    <input type="hidden" name="product_image" value="../Images/RELAXATION-PRODUCTS/ITEMS/stress-balls.webp">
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
                <p>"Absolutely love these stress balls! They really help me relax after a long day at work."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ayesha Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"Very soft and comfortable to hold. Helps a lot with my anxiety during exams."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Omar Riaz</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Great quality, and I love the texture. My kids enjoy playing with them too!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Fatima Malik</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"I use these at my office, and they genuinely help with focus and stress relief."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Usman Ali</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"Perfect for my therapy sessions. Helps improve hand strength and relaxation."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Zara Ahmed</strong>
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