<?php
session_start();
include './assets/config.php';

// Check if logged in and role = user
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'user') {
    var_dump($_SESSION);
    echo "Unauthorized. Please log in as user.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = intval($_POST['item_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Fetch product from DB
    $stmt = $conn->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();

    if ($item) {
        // Initialize cart session if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // If item already in cart, update quantity
        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$item_id] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'discount' => $item['discount'],
                'final_price' => $item['price'] - $item['discount'],
                'quantity' => $quantity,
                'image' => $item['image']
            ];
        }

        // Redirect back to products page
        header("Location: products.php?added=1");
        exit;
    } else {
        echo "Item not found.";
    }
} else {
    echo "Invalid request.";
}
