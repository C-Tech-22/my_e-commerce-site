<?php
require_once 'includes/config/database.php';
require_once 'includes/functions/functions.php';
start_session_if_not_started();

// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('products.php');
}

$product_id = (int) $_GET['id'];
$product = get_product_by_id($product_id);

// If product not found, redirect to products page
if (!$product) {
    redirect('products.php');
}

// Get quantity (default to 1 if not provided)
$quantity = isset($_GET['quantity']) ? (int) $_GET['quantity'] : 1;

// Validate quantity
if ($quantity < 1) {
    $quantity = 1;
}

// Add to cart
add_to_cart($product_id, $quantity);

// Redirect to cart page
redirect('cart.php');
?>