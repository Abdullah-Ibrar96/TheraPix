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
            <img src="../../Images/THERAPY-AIDS/ITEMS/DBT-workbook.webp" alt="DBT Skills Workbook">
            <div class="info-text">
                <h1>DBT Skills Workbook</h1>
                <p>
                    The **DBT Skills Workbook** is a comprehensive guide designed to help individuals build essential
                    skills for emotional regulation, distress tolerance, mindfulness, and interpersonal effectiveness.
                    Developed using Dialectical Behavior Therapy (DBT) principles, this workbook is ideal for
                    individuals struggling with anxiety, depression, stress, and overwhelming emotions.
                </p>
                <p>
                    Whether you're using it for self-improvement or alongside therapy, this workbook provides
                    structured exercises, practical tools, and real-life scenarios to help you develop healthier
                    coping mechanisms and improve overall mental well-being.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Comprehensive Skill Development:</strong> Covers all core DBT skills, including
                    mindfulness, distress tolerance, emotion regulation, and interpersonal effectiveness.</p>

                <p><strong>Step-by-Step Exercises:</strong> Includes guided activities, reflection prompts,
                    and real-life scenarios to help you apply DBT techniques in everyday life.</p>

                <p><strong>Therapist-Approved Techniques:</strong> Developed by mental health professionals,
                    ensuring evidence-based strategies for emotional balance and mental clarity.</p>

                <p><strong>Ideal for Self-Help or Therapy:</strong> Can be used independently or as a
                    companion to DBT therapy sessions.</p>

                <p><strong>Easy-to-Follow Layout:</strong> Organized into structured sections with clear
                    explanations, making it accessible for all readers, regardless of their experience with DBT.</p>

                <p><strong>Works for All Ages:</strong> Designed for teens, young adults, and adults seeking
                    to improve their mental resilience and coping skills.</p>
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
    <input type="hidden" name="product_id" value="30"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="DBT Skills Workbook">
    <input type="hidden" name="product_price" value="2500">
    <input type="hidden" name="product_image" value="../Images/THERAPY-AIDS/ITEMS/DBT-workbook.webp">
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
                <p>"This workbook has been life-changing for me. The exercises are easy to follow and effective!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Sara Bashir</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"Highly recommended! My therapist suggested this, and I’ve seen a huge improvement in managing
                    stress."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"A must-have for anyone struggling with anxiety. The coping strategies are practical and easy to
                    apply."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Farah Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"I love how interactive this book is! The step-by-step guidance makes it so much easier to use."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Kamran Hussain</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"Great quality and very well-written. Helped me understand and manage my emotions better."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Asma Rehman</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"It’s like having a personal therapist in book form. Definitely worth every penny!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hamza Tariq</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="600">
                <p>"Would recommend this to anyone who wants to improve their emotional well-being. Super helpful!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Rabia Iqbal</strong>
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