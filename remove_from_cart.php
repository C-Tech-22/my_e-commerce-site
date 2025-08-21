<?php
require_once 'includes/config/database.php';
require_once 'includes/functions/functions.php';
start_session_if_not_started();

// Set content type to JSON
header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Check if product ID is provided
if (!isset($_POST['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing product ID']);
    exit;
}

$product_id = (int) $_POST['product_id'];

// Remove from cart
remove_from_cart($product_id);

// Get updated cart data
$cart_items = get_cart_items();
$cart_total = get_cart_total();

// Prepare response
$response = [
    'success' => true,
    'message' => 'Item removed from cart',
    'count' => count($cart_items),
    'total' => '₦' . number_format($cart_total, 2)
];

echo json_encode($response);
?>