<?php
require_once 'includes/header.php';

// Get cart items
$cart_items = get_cart_items();
$cart_total = get_cart_total();

// Process update cart form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        update_cart_quantity($product_id, $quantity);
    }
    
    // Refresh cart items and total
    $cart_items = get_cart_items();
    $cart_total = get_cart_total();
}
?>

<h2 class="mb-4">Shopping Cart</h2>

<?php if (empty($cart_items)): ?>
    <div class="alert alert-info">
        Your cart is empty.
    </div>
    <a href="products.php" class="btn btn-orangered">Continue Shopping</a>
<?php else: ?>
    <form action="cart.php" method="POST">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <table class="table cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_items as $item): ?>
                                    <tr id="cart-row-<?php echo $item['id']; ?>">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo !empty($item['image']) ? $item['image'] : 'https://via.placeholder.com/80x80?text=C.Tech'; ?>" alt="<?php echo $item['name']; ?>" class="product-img me-3">
                                                <div>
                                                    <h6 class="mb-0"><a href="product.php?id=<?php echo $item['id']; ?>" class="text-decoration-none"><?php echo $item['name']; ?></a></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>₦<?php echo number_format($item['price'], 2); ?></td>
                                        <td>
                                            <div class="input-group" style="width: 120px;">
                                                <button type="button" class="btn btn-outline-secondary btn-sm">-</button>
                                                <input type="number" name="quantity[<?php echo $item['id']; ?>]" class="form-control form-control-sm text-center quantity-input" value="<?php echo $item['quantity']; ?>" min="1" data-product-id="<?php echo $item['id']; ?>">
                                                <button type="button" class="btn btn-outline-secondary btn-sm">+</button>
                                            </div>
                                        </td>
                                        <td id="subtotal-<?php echo $item['id']; ?>">₦<?php echo number_format($item['subtotal'], 2); ?></td>
                                        <td>
                                            <a href="#" class="text-danger remove-from-cart" data-product-id="<?php echo $item['id']; ?>"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="products.php" class="btn btn-outline-darkblue"><i class="fas fa-arrow-left me-2"></i> Continue Shopping</a>
                        <button type="submit" name="update_cart" class="btn btn-green"><i class="fas fa-sync-alt me-2"></i> Update Cart</button>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card cart-summary">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Order Summary</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>₦<?php echo number_format($cart_total, 2); ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>Free</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total:</strong>
                            <strong id="cart-total">₦<?php echo number_format($cart_total, 2); ?></strong>
                        </div>
                        
                        <div class="mb-3">
                            <label for="coupon" class="form-label">Coupon Code</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="coupon" placeholder="Enter coupon code">
                                <button class="btn btn-outline-darkblue" type="button">Apply</button>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <a href="checkout.php" class="btn btn-orangered btn-lg">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>