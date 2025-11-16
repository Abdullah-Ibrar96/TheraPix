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
            <img src="../../Images/THERAPY-AIDS/ITEMS/sensory-grounding-kit.webp" alt="Sensory Grounding Kit">
            <div class="info-text">
                <h1>Sensory Grounding Kit</h1>
                <p>
                    **Reconnect with the present moment** through our premium **Sensory Grounding Kit**. Designed to
                    soothe the mind and body, this kit includes carefully selected sensory tools to help manage anxiety,
                    promote relaxation, and enhance mindfulness.
                </p>
                <p>
                    Perfect for stress relief, meditation, or daily self-care, this grounding kit offers a holistic
                    approach to mental well-being by engaging all five senses in a calming and therapeutic way.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Touch-Based Tools:</strong> Includes a soft-textured stress ball and smooth grounding stones
                    to provide tactile comfort and relief during anxious moments.</p>
                <p><strong>Aromatherapy Elements:</strong> Features calming essential oils and scented beads infused
                    with lavender and chamomile to create a relaxing atmosphere.</p>
                <p><strong>Auditory Calm:</strong> Comes with a soothing chime and guided relaxation recordings to help
                    shift focus away from stress and into a peaceful state.</p>
                <p><strong>Visual Focus:</strong> Includes a calming visual aid like a slow-motion liquid timer to
                    encourage deep focus and mindfulness.</p>
                <p><strong>Taste & Texture:</strong> Comes with herbal calming teas and mint-infused candies to engage
                    the sense of taste for a grounding experience.</p>
                <p><strong>Portable & Convenient:</strong> A compact, easy-to-carry design that makes it perfect for use
                    at home, work, or on the go.</p>
                <p><strong>Scientifically Backed:</strong> Designed in collaboration with therapists to ensure the best
                    possible grounding experience for stress management and anxiety relief.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.3200<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Monday, April 15</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>

    <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="31"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Sensory Grounding Kit">
    <input type="hidden" name="product_price" value="3200">
    <input type="hidden" name="product_image" value="../Images/THERAPY-AIDS/ITEMS/sensory-grounding-kit.webp">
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
                <p>"This kit has truly helped me manage my anxiety in stressful moments. Love every item inside!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hira Qureshi</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"The combination of scents, textures, and sounds makes this kit incredibly effective for grounding
                    exercises!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Zafar</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"I use the stress ball and aromatherapy every night before bed. Helps me sleep so much better."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Sana Javed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"A well-thought-out kit for people dealing with anxiety. It's compact, easy to carry, and super
                    effective."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Imran Saleem</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"The tea, the chime, the grounding stones – everything about this kit is just perfect!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Mehwish Noor</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"It was a thoughtful gift from my friend, and I absolutely love it. Great quality and well packaged."
                </p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ali Raza</strong>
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