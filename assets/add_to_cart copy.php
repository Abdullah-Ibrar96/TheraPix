<?php
session_start();

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    exit('Invalid request method');
}

// Verify all required fields are present
$required_fields = ['product_id', 'product_name', 'product_price'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field])) {
        header('HTTP/1.1 400 Bad Request');
        exit("Missing required field: $field");
    }
}

// Sanitize and validate input data
$product_id = filter_var($_POST['product_id'], FILTER_SANITIZE_STRING);
$product_name = filter_var($_POST['product_name'], FILTER_SANITIZE_STRING);
$product_price = filter_var($_POST['product_price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
$product_image = isset($_POST['product_image']) ? filter_var($_POST['product_image'], FILTER_SANITIZE_URL) : '';

// Validate price is a positive number
if (!is_numeric($product_price) || $product_price <= 0) {
    header('HTTP/1.1 400 Bad Request');
    exit('Invalid product price');
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Check if product already exists in cart
$product_exists = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] === $product_id) {
        $item['quantity'] += 1;
        $product_exists = true;
        break;
    }
}

// If product doesn't exist, add it to cart
if (!$product_exists) {
    $_SESSION['cart'][] = [
        'id' => $product_id,
        'name' => $product_name,
        'price' => (float)$product_price,
        'quantity' => 1,
        'image' => $product_image,
        'added_at' => time() // Track when item was added
    ];
}

// For AJAX requests, return JSON response
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'cart_count' => count($_SESSION['cart']),
        'message' => 'Product added to cart'
    ]);
    exit();
}

// For normal form submissions, redirect to cart page
header('Location: cart.php');
exit();