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
            <img src="../../Images/WELLNESS-PRODUCTS/ITEMS/stress-recovery-book.webp" alt="Stress Recovery Workbook">
            <div class="info-text">
                <h1>Stress Recovery Workbook</h1>
                <p>
                    Overcome stress and build resilience with the "Stress Recovery Workbook". This guided workbook is
                    designed to help you manage anxiety, develop coping strategies, and regain a sense of calm in your
                    daily life.
                </p>
                <p>
                    Featuring expert-backed exercises, mindfulness techniques, and self-reflection prompts, this
                    workbook
                    is a powerful tool for mental well-being and emotional balance.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Science-Based Techniques:</strong> Proven methods for managing stress and anxiety.</p>
                <p><strong>Guided Exercises:</strong> Step-by-step prompts for self-reflection and emotional regulation.
                </p>
                <p><strong>Mindfulness Practices:</strong> Includes meditation, breathing techniques, and journaling.
                </p>
                <p><strong>Durable & High-Quality:</strong> Premium paper and a sturdy binding for daily use.</p>
                <p><strong>Perfect for Everyone:</strong> Suitable for individuals, therapists, and wellness coaches.
                </p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2500<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Monday, April 15</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>
       <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="17"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Stress Recovery Workbook">
    <input type="hidden" name="product_price" value="2500">
    <input type="hidden" name="product_image" value="../Images/WELLNESS-PRODUCTS/ITEMS/stress-recovery-book.webp">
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
                <p>"This workbook has been life-changing! The guided exercises helped me manage my stress better."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ayesha Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"The mindfulness practices included in this book are truly effective and easy to follow."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Ahmed Raza</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"I highly recommend this workbook to anyone dealing with anxiety or stress. It’s a great tool!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Fatima Malik</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"Loved the practical exercises! They have helped me stay calm during tough situations."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Bilal Hussain</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"A great investment for mental well-being. The journaling prompts are incredibly useful."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Mariam Shaikh</strong>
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