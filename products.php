<?php
include './assets/config.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Explore high-quality mental health & wellness products at TheraPix Clinic. Find relaxation tools, therapy journals, and self-care essentials.">
    <meta name="keywords"
        content="therapy products, mental health tools, self-care items, relaxation accessories, wellness store">
    <?php
    require "assets/navlinks.php";
    ?>
    <link rel="stylesheet" href="Css/products.css">
    <title>TheraPix Clinic</title>
</head>

<body>
    <?php
    require "./assets/navbar.php";
    ?>
    <!----------------------Nav bar complete------------------------>
    <!-- HEADLINE -->
    <div class="engaging-headline" data-aos="fade-up">
        <img src="Images/PRODUCT/Products.jpg" alt="Product" loading="lazy">
        <h1 class="headline">Enhance Your Well-Being with Expert-Curated Therapy Products</h1>
    </div>


    <!-- PRODUCTS -->
    <!-- Self-Help & Wellness Products -->
    <div class="main-heading" data-aos="fade-up" id="journals">
        <h1>"Self-Help & Wellness Products"</h1>
    </div>

    <?php

    include './assets/config.php';


    // Fetch all active products
    $sql = "SELECT * FROM items ORDER BY id DESC";
    $result = $conn->query($sql);
    ?>

    <div class="products-grid">
        <?php while ($item = $result->fetch_assoc()): ?>
            <div class="product-card" data-aos="fade-up">

                <!-- Product Image -->
                <img src="./Panels/Admin/<?= htmlspecialchars($item['image']) ?>"
                    alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">

                <div class="product-title">
                    <p><?= htmlspecialchars($item['description']) ?></p>
                    <p><strong>Price:</strong> $<?= number_format($item['price'] - $item['discount'], 2) ?></p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($item['status']) ?></p>
                    <p><strong>Stock:</strong> <?= htmlspecialchars($item['stock']) ?> available</p>

                    <!-- Link to product details -->
                    <a href="OtherPages/PRODUCTS DETAILS/product-details.php?id=<?= $item['id'] ?>">
                        <?= htmlspecialchars($item['name']) ?>
                    </a>
                </div>

                <!-- Add to Cart Button (only for logged-in users with role=user) -->
                <div class="mt-3">
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user'): ?>
                        <form method="post" action="add_to_cart.php">
                            <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                            <input type="number" name="quantity" value="1" min="1"
                                class="w-16 border rounded px-2">
                            <button type="submit" class="btn btn-primary">
                                Add to Cart
                            </button>
                            <h1><?php $_SESSION['user_role'] ?></h1>
                        </form>
                    <?php else: ?>
                        <p class="text-red-500 text-sm">Login as user to add to cart</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    </div>



    <!----------------------Footer start------------------------>
    <?php
    require "assets/footer.php";
    ?>
    <!----------------------Footer complete------------------------>
    <?php
    require "assets/footerlink.php";
    ?>
    <script src="JS/About.js"></script>
</body>

</html>