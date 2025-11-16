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
            <img src="../../Images/THERAPY-AIDS/ITEMS/therapy-cards.webp" alt="Conversation Starter Cards">
            <div class="info-text">
                <h1>Conversation Starter Cards</h1>
                <p>
                    Spark meaningful and engaging conversations with our **Conversation Starter Cards**. Whether you're
                    with friends, family, or colleagues, these cards are designed to break the ice and create deeper
                    connections.
                </p>
                <p>
                    With a variety of thought-provoking, fun, and insightful questions, these cards make social
                    gatherings
                    more interactive and enjoyable. Perfect for game nights, dinner parties, team bonding, or even
                    self-reflection!
                </p>
            </div>
        </div>
    </div>

    <div class="key-buy-container" data-aos="fade-up">

        <!-- FEATURES -->
        <div class="features">
            <div class="product-features">
                <h3>Key Features</h3>
                <p><strong>100+ Thought-Provoking Questions:</strong> A diverse collection of conversation starters to
                    encourage
                    deep discussions, laughter, and meaningful exchanges.</p>
                <p><strong>Perfect for Any Occasion:</strong> Whether it's a family gathering, a date night, a road
                    trip, or a
                    corporate event, these cards add value to every conversation.</p>
                <p><strong>Builds Connections:</strong> Helps strengthen relationships, improve communication skills,
                    and create
                    unforgettable moments with loved ones.</p>
                <p><strong>High-Quality Design:</strong> Made from premium, durable card stock with a smooth finish,
                    ensuring a
                    luxurious feel and long-lasting use.</p>
                <p><strong>Engaging & Fun:</strong> A mix of lighthearted and deep questions to keep conversations
                    balanced,
                    enjoyable, and full of insights.</p>
                <p><strong>Great for Teams & Icebreakers:</strong> An excellent tool for team-building exercises,
                    helping colleagues
                    bond and create a positive work environment.</p>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="product-card">
                <h2 class="price">Rs.2200<sup>99</sup></h2>
                <p class="delivery"><strong>Delivery <span class="date">Wednesday, April 17</span></strong></p>
                <p class="location">📍 <span class="deliver">Deliver to Pakistan</span></p>

                <p class="stock">In Stock</p>

   <form method="post" action="../../assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="32"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Conversation Starter Cards">
    <input type="hidden" name="product_price" value="2200">
    <input type="hidden" name="product_image" value="../Images/THERAPY-AIDS/ITEMS/therapy-cards.webp">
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
                <p>"These cards made our family game night so much fun! The questions are thought-provoking and
                    engaging."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Ayesha Khan</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="100">
                <p>"Perfect for road trips! My friends and I had the best discussions using these cards."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Bilal Ahmed</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="200">
                <p>"I used these at a corporate retreat, and they really helped break the ice among colleagues."</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Zainab Malik</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="300">
                <p>"High-quality cards with creative questions. A great gift idea!"</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Hassan Raza</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="400">
                <p>"My kids love using these cards at the dinner table. It helps us bond as a family!"</p>
                <span class="rating">⭐⭐⭐⭐</span>
                <strong>- Nadia Shah</strong>
            </div>
            <div class="review" data-aos="fade-up" data-aos-delay="500">
                <p>"A must-have for gatherings! We laughed, learned, and connected in ways we never expected."</p>
                <span class="rating">⭐⭐⭐⭐⭐</span>
                <strong>- Salman Javed</strong>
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