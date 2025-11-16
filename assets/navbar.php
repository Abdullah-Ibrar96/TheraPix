<?php
// session_start();
include './config.php';
?>
<?php
session_start();
// $queryString = $_SESSION['user_email'];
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
                <button class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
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
                <!-- <li><a href="assets/header.php">Register</a></li> -->
                <?php if (!isset($_SESSION['user_role'])): ?>
                    <li><a href="assets/header.php">Register</a></li>
                <?php endif; ?>

            </ul>

            <!-- Appointment button for User -->
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user'): ?>
                <div class="apt-btn">
                    <button><a href="./appoinment.php">Book Appointment</a></button>
                </div>
                <div class="apt-btn" >
                    <button style="width: 70px;" ><a href="./Panels/Patient_Profile_Management-1-2(Final)/Patient_Profile_Management.php?email=<?= $queryString ?>">Profile</a></button>
                </div>
                <div class="logout-button-01">
                    <button><a href="assets/logout.php">Log out</a></button>
                </div>
            <?php endif; ?>

            <!-- Doctor Panel button -->
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'doctor'): ?>
                <div class="apt-btn">
                    <button><a href="Panels/Doctor/doctor.php">Doctor Panel</a></button>
                </div>
                <div class="logout-button-01">
                    <button><a href="assets/logout.php">Log out</a></button>
                </div>
            <?php endif; ?>

            <!-- Admin Panel button -->
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <div class="apt-btn">
                    <button><a href="Panels/Admin/admin.php">Admin Panel</a></button>
                </div>
                <div class="logout-button-01">
                    <button><a href="assets/logout.php">Log out</a></button>
                </div>
            <?php endif; ?>
            
            <!-- Inactive Status -->
            <?php if (!empty($_SESSION['status']) && $_SESSION['status'] === 'Disabled'): ?>
                <div class="alert alert-danger mt-3">
                    Your account is inactive. Please contact admin.
                </div>
            <?php endif; ?>
        </div>
        <button class="menu-toggle"><i class="fa fa-bars"></i></button>
    </div>
</nav>