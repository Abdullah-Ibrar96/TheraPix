<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Css/style.css">
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .cart-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        .cart-summary {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    
    <div class="cart-container">
        <h1>Your Shopping Cart</h1>
        
        <?php if (empty($_SESSION['cart'])): ?>
            <p>Your cart is empty.</p>
            <a href="../discountandoffers.php" class="btn btn-primary">Continue Shopping</a>
        <?php else: ?>
            <div class="row">
                <div class="col-md-8">
                    <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                        <div class="cart-item row">
                            <div class="col-md-2">
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="img-fluid">
                            </div>
                            <div class="col-md-6">
                                <h4><?php echo $item['name']; ?></h4>
                                <p>₹<?php echo number_format($item['price'], 2); ?></p>
                            </div>
                            <div class="col-md-4">
                                <form method="post" action="update_cart.php" class="d-inline">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="product_key" value="<?php echo $key; ?>">
                                    <div class="input-group mb-3">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="form-control">
                                        <button type="submit" class="btn btn-outline-secondary">Update</button>
                                    </div>
                                </form>
                                <form method="post" action="update_cart.php" class="d-inline">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_key" value="<?php echo $key; ?>">
                                    <button type="submit" class="btn btn-danger">Remove</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="col-md-4">
                    <div class="cart-summary">
                        <h3>Order Summary</h3>
                        <?php
                        $subtotal = 0;
                        foreach ($_SESSION['cart'] as $item) {
                            $subtotal += $item['price'] * $item['quantity'];
                        }
                        ?>
                        <p>Subtotal: ₹<?php echo number_format($subtotal, 2); ?></p>
                        <p>Shipping: Free</p>
                        <hr>
                        <h4>Total: ₹<?php echo number_format($subtotal, 2); ?></h4>
                        
                        <form method="post" action="generate_pdf.php">
                            <button type="submit" class="btn btn-primary w-100 mt-3">Download Invoice</button>
                        </form>
                        <a href="../discountandoffers.php" class="btn btn-outline-primary w-100 mt-2">Continue Shopping</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Include your footer here -->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>