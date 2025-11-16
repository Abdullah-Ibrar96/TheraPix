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
            <img src="../../Images/WELLNESS-PRODUCTS/ITEMS/mindfulness-journal.webp" alt="Mindfulness Reflection Journal">
            <div class="info-text">
                <h1>Mindfulness Reflection Journal</h1>
                <p>
                    Cultivate self-awareness and inner peace with the **Mindfulness Reflection Journal**. Designed for
                    daily reflection, this journal helps you track emotions, set intentions, and develop a gratitude
                    practice.
                </p>
                <p>
                    With guided prompts and space for free writing, this journal is your personal sanctuary for
                    self-discovery and mindfulness.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Daily Prompts:</strong> Thoughtful questions to encourage self-reflection and growth.</p>
                <p><strong>Gratitude Practice:</strong> Space to write down daily gratitudes for positivity.</p>
                <p><strong>Guided Sections:</strong> Structured pages for mindfulness, goals, and achievements.</p>
                <p><strong>Premium Quality:</strong> High-quality paper and elegant design for a smooth writing
                    experience.</p>
                <p><strong>Portable & Stylish:</strong> Fits easily in your bag for journaling anywhere.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2800<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Monday, April 22</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>

       <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="15"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Mindfulness Reflection Journal">
    <input type="hidden" name="product_price" value="2800">
    <input type="hidden" name="product_image" value="../Images/WELLNESS-PRODUCTS/ITEMS/mindfulness-journal.webp">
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
                <p>"This journal has been a game changer for my mental clarity. The prompts are thoughtful and
                    engaging."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Zoya Malik</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I love the design and quality of this journal. It's a perfect companion for my self-care routine."
                </p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Hasan Raza</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Writing in this journal every morning has improved my mood significantly!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Amina Yousaf</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"The gratitude section is my favorite part. Helps me start my day with positivity!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Faizan Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"I bought this as a gift for my best friend, and she absolutely loves it!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Mehwish Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"A well-structured journal with plenty of space to write my thoughts and feelings."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Hamza Sheikh</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="600">
                <p>"Amazing for reflection! I feel more connected to my emotions now."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Noor Fatima</strong>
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