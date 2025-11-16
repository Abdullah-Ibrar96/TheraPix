<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Exclusive therapy offers & discounts at TheraPix Clinic. Avail special deals on mental health sessions today!">
    <meta name="keywords"
        content="therapy discounts, mental health offers, counseling deals, affordable therapy sessions, special wellness packages">

    <?php
   require "assets/navlinks.php";
   ?>
    <link rel="stylesheet" href="Css/discount.css">
    <title>TheraPix Clinic</title>
</head>

<body>
    <?php
   require "assets/navbar.php";
   ?>
    <!----------------------Nav bar complete------------------------>
    <div class="offer-banner" data-aos="fade-up">
        <h1>Heal & Save! Get Exclusive Discounts on Therapy Sessions</h1>
        <p>Book your appointment today and save big!</p>
        <p class="discount">Get <span class="d03">30%</span> Off on Your First Session</p>
        <div class="visit-page"><button type="button" class="c-btn"><a href="appoinment.php">Book Now</a></button></div>
    </div>
    <br>

    <div class="intro-box" data-aos="fade-up">
        <p> "Your mental health is important, and we’re here to make it more accessible! Explore our special offers on
            therapy sessions, wellness packages, and self-care products. Take advantage of these deals before they
            expire!"
        </p>
    </div>
    <div class="carousel-container container-xxl" data-aos="fade-up">
        <h1 class="heading">Our Therapy Products</h1>
        <div class="carousel">

            <div class="product" data-aos="fade-up" data-aos-delay="100">
                <img src="Images/istockphoto-698123398-612x612.jpg" alt="Product 1">
                <div class="discount-tag">30% OFF</div>
                <h3>Aromatherapy Oil</h3>
                <p>Relax and refresh with our essentials oils.</p>
                <p class="price">
                    <span class="real-price">₹2000</span>
                    <span class="discount-price">₹1600</span>
                </p>
                <form method="post" action="assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="1"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Aromatherapy Oil">
    <input type="hidden" name="product_price" value="1600">
    <input type="hidden" name="product_image" value="../Images/istockphoto-698123398-612x612.jpg">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>

            </div>

            <div class="product" data-aos="fade-up" data-aos-delay="200">
                <img src="Images/premium_photo-1701094772103-c60b22a69ccc.avif" alt="Product 2">
                <div class="discount-tag">30% OFF</div>
                <h3>Meditation Kit</h3>
                <p>Enhance your mindfulness practice.</p>
                <p class="price">
                    <span class="real-price">₹1500</span>
                    <span class="discount-price">₹1275</span>
                </p>
                <form method="post" action="assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="2"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Meditation Kit">
    <input type="hidden" name="product_price" value="1275">
    <input type="hidden" name="product_image" value="../Images/premium_photo-1701094772103-c60b22a69ccc.avif">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>

            </div>
            <div class="product" data-aos="fade-up" data-aos-delay="300">
                <img src="Images/istockphoto-1755917055-1024x1024.jpg" alt="Product 3">
                <div class="discount-tag">30% OFF</div>
                <h3>Self-care journal</h3>
                <p>Track your mental wellness journey.</p>
                <p class="price">
                    <span class="real-price">₹3000</span>
                    <span class="discount-price">₹2100</span>
                </p>
               <form method="post" action="assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="3"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Self-care journal">
    <input type="hidden" name="product_price" value="2100">
    <input type="hidden" name="product_image" value="../Images/istockphoto-1755917055-1024x1024.jpg">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>
            </div>
            <div class="product" data-aos="fade-up" data-aos-delay="400">
                <img src="Images/istockphoto-1210120265-1024x1024.jpg" alt="Product 4">
                <div class="discount-tag">30% OFF</div>
                <h3>Yoga mat</h3>
                <p>Find your balance and comfort with our premium yoga mat.</p>
                <p class="price">
                    <span class="real-price">₹1800</span>
                    <span class="discount-price">₹1100</span>
                </p>
              <form method="post" action="assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="4"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Yoga mat">
    <input type="hidden" name="product_price" value="1100">
    <input type="hidden" name="product_image" value="../Images/istockphoto-1210120265-1024x1024.jpg">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>

            </div>

            <div class="product" data-aos="fade-up" data-aos-delay="500">
                <img src="Images/istockphoto-1210690986-1024x1024-(1).jpg" alt="Product 5">
                <div class="discount-tag">30% OFF</div>
                <h3>Heating pad</h3>
                <p>Relax and unwind with soothing heat</p>
                <p class="price">
                    <span class="real-price">₹1500</span>
                    <span class="discount-price">₹1200</span>
                </p>
              <form method="post" action="assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="5"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Heating pad">
    <input type="hidden" name="product_price" value="1200">
    <input type="hidden" name="product_image" value="../Images/istockphoto-1210690986-1024x1024-(1).jpg">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>
            </div>
        </div>
    </div>

    <div class="carousel-container2 container-xxl" data-aos="fade-up">
        <div class="carousel">

            <div class="product" data-aos="fade-up" data-aos-delay="100">
                <img src="Images/istockphoto-1249274428-1024x1024.jpg" alt="Product 6">
                <div class="discount-tag">30% OFF</div>
                <h3>Foam roller</h3>
                <p>Perfect for muscle recovery.</p>
                <p class="price">
                    <span class="real-price">₹2500</span>
                    <span class="discount-price">₹1900</span>
                </p>
        <form method="post" action="assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="6"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Foam roller">
    <input type="hidden" name="product_price" value="1900">
    <input type="hidden" name="product_image" value="../Images/istockphoto-1249274428-1024x1024.jpg">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>
            </div>


            <div class="product" data-aos="fade-up" data-aos-delay="200">
                <img src="Images/photo-1728551040634-db461e235b1f.avif" alt="Product 7">
                <div class="discount-tag">30% OFF</div>
                <h3>Aromatherapy Candle</h3>
                <p>Light up your soul with soothing scents and serene moments.</p>
                <p class="price">
                    <span class="real-price">₹2900</span>
                    <span class="discount-price">₹2500</span>
                </p>
            <form method="post" action="assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="7"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Aromatherapy Candle">
    <input type="hidden" name="product_price" value="2500">
    <input type="hidden" name="product_image" value="../Images/photo-1728551040634-db461e235b1f.avif">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>
            </div>

            <div class="product" data-aos="fade-up" data-aos-delay="300">
                <img src="Images/istockphoto-2150430113-1024x1024.jpg" alt="Product 8">
                <div class="discount-tag">30% OFF</div>
                <h3>Peppermint Oil</h3>
                <p>Refreshing,soothing,and invigorating peppermint oil for a burst of natral wellness!</p>
                <p class="price">
                    <span class="real-price">₹1200</span>
                    <span class="discount-price">₹900</span>
                </p>
           <form method="post" action="assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="8"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Peppermint Oil">
    <input type="hidden" name="product_price" value="900">
    <input type="hidden" name="product_image" value="../Images/istockphoto-2150430113-1024x1024.jpg">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>
            </div>


            <div class="product" data-aos="fade-up" data-aos-delay="400">
                <img src="Images/istockphoto-1369764075-1024x1024.jpg" alt="Product 9">
                <div class="discount-tag">30% OFF</div>
                <h3>Aromatherapy massage cream</h3>
                <p>Relaxation,stress relief and sleep aid.</p>
                <p class="price">
                    <span class="real-price">₹2400</span>
                    <span class="discount-price">₹1300</span>
                </p>
          <form method="post" action="assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="9"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Aromatherapy massage cream">
    <input type="hidden" name="product_price" value="1300">
    <input type="hidden" name="product_image" value="../Images/istockphoto-1369764075-1024x1024.jpg">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>
            </div>



            <div class="product" data-aos="fade-up" data-aos-delay="500">
                <img src="Images/istockphoto-1750637007-1024x1024.jpg" alt="Product 10">
                <div class="discount-tag">30% OFF</div>
                <h3>Massage Roller Kit</h3>
                <p>Massaging tool for a burst of relaxation!</p>
                <p class="price">
                    <span class="real-price">₹3000</span>
                    <span class="discount-price">₹2600</span>
                </p>
      <form method="post" action="assets/add_to_cart.php">
    <input type="hidden" name="product_id" value="10"> <!-- Unique ID for each product -->
    <input type="hidden" name="product_name" value="Massage Roller Kit">
    <input type="hidden" name="product_price" value="2600">
    <input type="hidden" name="product_image" value="../Images/istockphoto-1750637007-1024x1024.jpg">
    <button type="submit" class="buy-now">Add to Cart</button>
</form>
            </div>
        </div>


    </div>


    <div class="containered" data-aos="fade-up">
        <div class="o-head">
            <h2 class="heading">Current Offers & Discounts</h2>
        </div>
        <div class="offer" data-aos="fade-up" data-aos-delay="100">
            <div>
                <h3>First-time Client Discount</h3>
                <p>Get 15% off on your first counselling session. Book your first appointment today!</p>
            </div>
            <div>
                <p class="price">Save 15%</p>
                <button><a href="appoinment.php">Book Now</a></button>
            </div>
        </div>

        <div class="offer" data-aos="fade-up" data-aos-delay="200">
            <div>
                <h3>Referral Program</h3>
                <p>Refer a friend and both of you will get 10% off on your next session.</p>
            </div>
            <div>
                <p class="price">Save 10%</p>
                <button><a href="appoinment.php">Refer Now</a></button>
            </div>
        </div>

        <div class="offer" data-aos="fade-up" data-aos-delay="300">
            <div>
                <h3>5-Session Package Deal</h3>
                <p>Book 5 sessions and get the 5th session free!</p>
            </div>
            <div>
                <p class="price">Save on 5 sessions</p>
                <button><a href="appoinment.php">Book Package</a></button>
            </div>
        </div>
        <div class="offer" data-aos="fade-up" data-aos-delay="400">
            <div>
                <h3>Online Booking Discount</h3>
                <p>Get 10% off when you book your session online.</p>
            </div>
            <div>
                <p class="price">Save 10%</p>
                <button><a href="appoinment.php">Book online</a></button>
            </div>

        </div>

        <div class="offer" data-aos="fade-up" data-aos-delay="500">
            <div>
                <h3>Couples & Marriage Counselling Discount</h3>
                <p>Get 15% off when you book your session.</p>
            </div>
            <div>
                <p class="price">Save 15%</p>
                            <button><a href="appoinment.php">Book online</a></button>
            </div>
        </div>

    </div>
    <div class="container-xl my-5 faq-container " data-aos="fade-up">
        <div class="d-flex justify-content-center">
            <h2 class="heading faq-head">Frequently Asked Questions</h2>
        </div>
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq1">1. Do you offer first-time customer discounts?</button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Yes! First-time customers get a 15% discount on their first therapy
                        session.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq2">2. Are there any seasonal offers available?</button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Yes, we offer special discounts during holidays and festive seasons.
                        Keep an eye on our website for updates.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq3">3. Do you have any referral discounts?</button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Yes, refer a friend and both of you will receive a 10% discount on your
                        next visit.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq4">4. Can I use multiple discounts at the same time?</button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">No, only one discount offer can be applied per visit.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq5">5. How can I stay updated on new offers?</button>
                </h2>
                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">You can subscribe to our newsletter or follow us on social media for the
                        latest updates on discounts and promotions.</div>
                </div>
            </div>
        </div>
    </div>
    <!-- Call-to-Action Section -->
    <div class="cta-section" data-aos="fade-up">
        <h2 class="heading">Have Questions? Get in Touch!</h2>
        <p>We’re here to help 💙. Reach out to us for any queries regarding our policies.</p>
        <a href="contact.php" ><button>Contact Us</button></a>
        <a href="appoinment.php" ><button>Book An Appoinment</button></a>
    </div>
    <!----------------------Footer start------------------------>
   <?php
   require "assets/footer.php";
   ?>
    <!----------------------Footer complete------------------------>
 <?php
   require "assets/footerlink.php";
   ?>
    <script src="JS/discount.js"></script>
</body>

</html>