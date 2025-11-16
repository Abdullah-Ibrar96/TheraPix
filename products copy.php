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
    require "assets/navbar.php";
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
                <img src="./Panels/Admin/<?= htmlspecialchars($item['image']) ?>"
                    alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">
                <div class="product-title">
                    <!-- <h1><?= htmlspecialchars($item['name']) ?></h1> -->
                    <p><?= htmlspecialchars($item['description']) ?></p>
                    <p><strong>Price:</strong> $<?= number_format($item['price'] - $item['discount'], 2) ?></p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($item['status']) ?></p>
                    <p><strong>Stock:</strong> <?= htmlspecialchars($item['stock']) ?> available</p>
                    <a href="OtherPages/PRODUCTS DETAILS/product-details.php?id=<?= $item['id'] ?>">
                        <?= htmlspecialchars($item['name']) ?>
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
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