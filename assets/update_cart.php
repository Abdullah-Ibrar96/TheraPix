<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $product_key = $_POST['product_key'];
    
    if ($action == 'update' && isset($_POST['quantity'])) {
        $quantity = intval($_POST['quantity']);
        if ($quantity > 0) {
            $_SESSION['cart'][$product_key]['quantity'] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_key]);
        }
    } elseif ($action == 'remove') {
        unset($_SESSION['cart'][$product_key]);
    }
    
    // Reindex array after removal
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

header('Location: cart.php');
exit();
?>