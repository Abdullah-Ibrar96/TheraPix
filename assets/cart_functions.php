<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function initializeCart() {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

function addToCart($product_id, $product_name, $product_price, $product_image = '', $quantity = 1) {
    initializeCart();
    
    // Check if product already exists in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    
    // If not found, add new item
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => (float)$product_price,
            'image' => $product_image,
            'quantity' => $quantity,
            'added_at' => time()
        ];
    }
    
    return true;
}

function getCartCount() {
    if (!isset($_SESSION['cart'])) return 0;
    
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function removeFromCart($product_id) {
    if (!isset($_SESSION['cart'])) return false;
    
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            unset($_SESSION['cart'][$key]);
            return true;
        }
    }
    
    return false;
}
?>