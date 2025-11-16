      <?php
        include './config.php';
        session_start();
        $_SESSION['user_role'] = $row['role'];
        ?>
      <!-- back to top button -->
      <button id="back-to-top" title="Go to top">↑</button>
      <!----------------------Header start------------------------>
      <header>
          <div class="headers">
              <div class="head-logo">
                  <a href="index.php"><img src="Images/Zara-Logo1.png" alt="TheraPix-logo"></a>
                  <span id="brand_name"></span>
              </div>
              <div class="head-search">
                  <input class="inp-search" type="text" placeholder="Search">
                  <div class="s-icon">
                      <button class="search-btn"> <i class="fa-solid fa-magnifying-glass"></i></button>
                  </div>
              </div>
          </div>
      </header>
      <!----------------------Nav-bar start------------------------>
      <nav>
          <div class="nav-bar">
              <div class="navlink">
                  <ul class="nav-linkss ps-0 m-0">
                      <li><a class="hov active" href="index.php">Home</a></li>
                      <li><a class="hov" href="about.php">About</a></li>
                      <!---------Product dropdown-------->
                      <li class="dropdown1">
                          <a class="hov" href="products.php">Products</a>
                          <ul class="dropdown-menu1">
                              <li><a href="products.php#journals">Journals</a></li>
                              <li><a href="products.php#relaxation">Relaxation</a></li>
                              <li><a href="products.php#resources">Resources</a></li>
                          </ul>
                      </li>
                      <!---------Services dropdown-------->
                      <li class="dropdown1">
                          <a class="hov" href="service.php">Services</a>
                          <ul class="dropdown-menu1">
                              <li><a href="service.php#family-counseling">Family</a></li>
                              <li><a href="service.php#couple-counseling">Couple</a></li>
                              <li><a href="service.php#teen-counseling">Youth</a></li>
                          </ul>
                      </li>
                      <li class="hov-hide01"><a class="hov" href="discountandoffers.php">Offers and Discounts</a></li>
                      <li class="hov-hide01"><a class="hov" href="contact.php">Contact Us</a></li>
                      <li class="hov-hide02"><a href="discountandoffers.php">Best offer</a></li>
                      <li class="hov-hide02"><a href="contact.php">Reach Out</a></li>
                      <li><a href="assets/header.php">Register</a></li>

                      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'users'): ?>
                          <div class="apt-btn">
                              <button><a href="appointment.php">Book Appointment</a></button>
                          </div>
                      <?php endif; ?>

                      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'doctor'): ?>
                          <div class="apt-btn">
                              <button><a href="doctor-dashboard.php">Doctor Panel</a></button>
                          </div>
                      <?php endif; ?>

                      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                          <div class="apt-btn">
                              <button><a href="admin-dashboard.php">Admin Panel</a></button>
                          </div>
                          </li> <?php endif; ?>
              </div>
              <button class="menu-toggle"><i class="fa fa-bars"></i></button>
          </div>
      </nav>