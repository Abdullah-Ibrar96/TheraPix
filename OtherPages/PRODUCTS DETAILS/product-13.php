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
            <img src="../../Images/RELAXATION-PRODUCTS/ITEMS/fidget-cube.webp" alt="Fidget Cube for Anxiety Relief">
            <div class="info-text">
                <h1>Fidget Cube for Anxiety Relief</h1>
                <p>
                    Struggling with stress, anxiety, or trouble focusing? Our **Fidget Cube for Anxiety Relief** is
                    designed to help you stay calm, focused, and productive. With six different sides to engage with,
                    this cube is perfect for anyone looking to channel nervous energy into a positive outlet.
                </p>
                <p>
                    Whether you're at work, school, or simply need a moment of relaxation, this ergonomic and
                    pocket-sized
                    cube provides instant relief through satisfying clicks, rolls, and spins. Perfect for individuals
                    with
                    ADHD, autism, or high-stress lifestyles.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Six Engaging Sides:</strong> Includes buttons, a joystick, switches, spinners, and more to
                    keep your hands busy and reduce anxiety.</p>
                <p><strong>Stress & Anxiety Relief:</strong> Designed to provide an effective way to manage stress,
                    improve
                    focus, and ease fidgeting tendencies.</p>
                <p><strong>Portable & Lightweight:</strong> Compact size fits perfectly in your pocket or bag, making it
                    easy to take anywhere.</p>
                <p><strong>Durable & High-Quality:</strong> Made from premium materials, ensuring long-lasting use
                    without
                    wear and tear.</p>
                <p><strong>Silent & Clickable Options:</strong> Choose between silent sides for quiet environments or
                    clicky
                    sides for a satisfying tactile feel.</p>
                <p><strong>Great for All Ages:</strong> Ideal for students, office workers, and individuals with ADHD or
                    sensory needs.</p>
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
    <input type="hidden" name="product_id" value="23"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Fidget Cube for Anxiety Relief">
    <input type="hidden" name="product_price" value="1500">
    <input type="hidden" name="product_image" value="../Images/RELAXATION-PRODUCTS/ITEMS/fidget-cube.webp">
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
                <p>"This fidget cube has really helped me with my anxiety. I use it at work, and it keeps me focused."
                </p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hassan Mirza</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"The build quality is amazing, and I love the variety of tactile features. Highly recommended!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Sana Iqbal</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"Perfect for my ADHD. Keeps my hands busy without distracting others."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Ali Raza</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"I bought this for my son, and he absolutely loves it! The silent option is great for school."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hina Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"Nice and compact. I carry it everywhere, and it’s a lifesaver for stressful meetings."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Kamran Shah</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"Not just for kids! I use it daily, and it’s super effective in calming my nerves."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Areeba Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="600">
                <p>"Great for sensory needs. My daughter finds it very soothing."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Salman Tariq</strong>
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