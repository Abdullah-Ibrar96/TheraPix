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
            <img src="../../Images/THERAPY-AIDS/ITEMS/fidget-kit.webp" alt="Tactile Fidget Kit for Anxiety">
            <div class="info-text">
                <h1>Tactile Fidget Kit for Anxiety</h1>
                <p>
                    The **Tactile Fidget Kit for Anxiety** is designed to help relieve stress, improve focus, and
                    provide a calming sensory experience. This set includes multiple fidget toys that are perfect for
                    both kids and adults dealing with anxiety, ADHD, or sensory processing issues.
                </p>
                <p>
                    Whether you're in school, at work, or just need a moment of relaxation, these fidget tools offer an
                    engaging way to stay centered and reduce nervous energy.
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>Comprehensive Sensory Experience:</strong> This kit includes a variety of tactile items, such
                    as squishy stress balls, pop-it fidgets, textured rollers, and stretchy strings to provide a full
                    range of calming sensory input.</p>
                <p><strong>Scientifically Designed for Anxiety Relief:</strong> The fidget tools in this kit help
                    reduce stress by engaging multiple senses, providing a self-regulating mechanism for individuals
                    dealing with high levels of anxiety, ADHD, and sensory sensitivity.</p>
                <p><strong>Durable & Safe Materials:</strong> Made from high-quality, non-toxic, and BPA-free materials,
                    ensuring a safe experience for both children and adults. The kit is designed for long-term use
                    without wear and tear.</p>
                <p><strong>Portable & Travel-Friendly:</strong> Each piece in the set is lightweight and compact,
                    allowing you to carry them anywhere—whether it’s school, office, or a long commute—to relieve stress
                    on the go.</p>
                <p><strong>Ideal for All Ages:</strong> Perfect for children, teens, and adults who need a tool to
                    maintain focus, calmness, and relaxation. Also widely used for individuals with autism and sensory
                    integration disorders.</p>
                <p><strong>Perfect Gift for Stress Relief:</strong> This fidget set makes an excellent gift for anyone
                    who experiences anxiety or enjoys fidgeting as a form of focus and relaxation.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2500<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Tuesday, April 16</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>
   <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="34"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Tactile Fidget Kit for Anxiety">
    <input type="hidden" name="product_price" value="2500">
    <input type="hidden" name="product_image" value="../Images/THERAPY-AIDS/ITEMS/fidget-kit.webp">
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
                <p>"This fidget kit has been a game changer for my son! He stays calm and focused while studying."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Amina Farooq</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"I use these at work to help with my anxiety. The stress balls and pop-its are my favorite."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Qureshi</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"The material quality is excellent, and the variety of textures is amazing. 10/10 recommended!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Sara Haider</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"Great product for kids with autism! It really helps with sensory needs and keeps them engaged."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Yasir Mehmood</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"Super effective for stress relief. I keep a few pieces in my bag for whenever I need to fidget."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Noor Asif</strong>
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