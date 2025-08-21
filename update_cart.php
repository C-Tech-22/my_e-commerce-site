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

// Check if product ID and quantity are provided
if (!isset($_POST['product_id']) || !isset($_POST['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

$product_id = (int) $_POST['product_id'];
$quantity = (int) $_POST['quantity'];

// Validate product ID
$product = get_product_by_id($product_id);
if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

// Validate quantity
if ($quantity < 1) {
    // Remove from cart if quantity is less than 1
    remove_from_cart($product_id);
} else {
    // Update cart quantity
    update_cart_quantity($product_id, $quantity);
}

// Get updated cart data
$cart_items = get_cart_items();
$cart_total = get_cart_total();

// Find the updated item
$updated_item = null;
foreach ($cart_items as $item) {
    if ($item['id'] == $product_id) {
        $updated_item = $item;
        break;
    }
}

// Prepare response
$response = [
    'success' => true,
    'message' => 'Cart updated successfully',
    'count' => count($cart_items),
    'total' => '₦' . number_format($cart_total, 2)
];

// Add subtotal if item still exists in cart
if ($updated_item) {
    $response['subtotal'] = '₦' . number_format($updated_item['subtotal'], 2);
}

echo json_encode($response);
?>