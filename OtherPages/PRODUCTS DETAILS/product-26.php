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
            <img src="../../Images/THERAPY-AIDS/ITEMS/healing-workbook.webp" alt="Trauma Healing Workbook">
            <div class="info-text">
                <h1>Trauma Healing Workbook</h1>
                <p>
                    Begin your journey to emotional well-being with our **Trauma Healing Workbook**. Designed by mental
                    health
                    professionals, this workbook provides guided exercises to help process past trauma, develop
                    resilience, and
                    build a positive mindset.
                </p>
                <p>
                    With therapeutic prompts, self-reflection activities, and mindfulness techniques, this workbook
                    empowers
                    you to heal at your own pace while gaining valuable coping strategies for a healthier and happier
                    life.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Step-by-Step Guidance:</strong> Structured exercises designed to help you process and
                    understand trauma in a safe and manageable way.</p>
                <p><strong>Mindfulness & Coping Techniques:</strong> Includes breathing exercises, grounding techniques,
                    and self-compassion practices to manage stress.</p>
                <p><strong>Cognitive Behavioral Therapy (CBT) Insights:</strong> Helps reframe negative thoughts and
                    build a healthier thought pattern.</p>
                <p><strong>Personalized Journaling Prompts:</strong> Encourages deep self-reflection to uncover emotions
                    and triggers for a clearer healing journey.</p>
                <p><strong>Expert-Approved:</strong> Created with input from licensed therapists to ensure the best
                    psychological healing practices.</p>
                <p><strong>Self-Paced Progress:</strong> Work through each section at your own comfort level, with no
                    pressure to rush the healing process.</p>
                <p><strong>Supportive & Encouraging:</strong> Provides reassurance and motivational affirmations to keep
                    you engaged and inspired.</p>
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
    <input type="hidden" name="product_id" value="36"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Trauma Healing Workbook">
    <input type="hidden" name="product_price" value="2500">
    <input type="hidden" name="product_image" value="../Images/THERAPY-AIDS/ITEMS/healing-workbook.webp">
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
                <p>"This workbook has been life-changing! The exercises helped me understand and process my trauma in a
                    way that felt safe and supportive."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Sara Javed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I love the structure and the guided prompts. It has really helped me gain clarity and work through
                    difficult emotions."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Asad Rafiq</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"A well-thought-out resource for anyone on a healing journey. Highly recommend for self-help and
                    therapy support!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Mahira Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"Simple yet incredibly effective. I felt seen and validated while working through each section. A
                    must-have for trauma recovery."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Usman Tariq</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"A great tool for reflection and emotional processing. I use it alongside therapy, and it has made a
                    huge difference."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Amina Haider</strong>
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