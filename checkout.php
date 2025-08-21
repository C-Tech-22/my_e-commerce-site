<?php
require_once 'includes/header.php';

// Check if user is logged in
if (!is_logged_in()) {
    // Store current URL in session to redirect back after login
    $_SESSION['redirect_after_login'] = 'checkout.php';
    
    // Redirect to login page
    redirect('login.php');
}

// Get cart items
$cart_items = get_cart_items();
$cart_total = get_cart_total();

// Check if cart is empty
if (empty($cart_items)) {
    redirect('cart.php');
}

// Get user data
$user = get_user_by_id($_SESSION['user_id']);

// Initialize variables
$errors = [];
$success = false;

// Process checkout form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $zip_code = sanitize($_POST['zip_code']);
    $payment_method = sanitize($_POST['payment_method']);
    
    // Validate form data
    if (empty($first_name)) {
        $errors[] = "First name is required";
    }
    
    if (empty($last_name)) {
        $errors[] = "Last name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }
    
    if (empty($address)) {
        $errors[] = "Address is required";
    }
    
    if (empty($city)) {
        $errors[] = "City is required";
    }
    
    if (empty($state)) {
        $errors[] = "State is required";
    }
    
    if (empty($payment_method)) {
        $errors[] = "Payment method is required";
    }
    
    // If no errors, process the order
    if (empty($errors)) {
        // Create shipping address
        $shipping_address = "$address, $city, $state" . ($zip_code ? ", $zip_code" : "");
        
        // Create order
        $order_id = create_order($_SESSION['user_id'], $cart_total, $payment_method, $shipping_address);
        
        if ($order_id) {
            // Add order items
            foreach ($cart_items as $item) {
                add_order_item($order_id, $item['id'], $item['quantity'], $item['price']);
            }
            
            // Clear cart
            clear_cart();
            
            // Set success flag
            $success = true;
            
            // Redirect to order confirmation page
            redirect('order_confirmation.php?id=' . $order_id);
        } else {
            $errors[] = "Failed to create order. Please try again.";
        }
    }
}
?>

<h2 class="mb-4">Checkout</h2>

<div class="checkout-steps mb-4">
    <div class="checkout-step">
        <span>1</span> Cart
    </div>
    <div class="checkout-step active">
        <span>2</span> Checkout
    </div>
    <div class="checkout-step">
        <span>3</span> Confirmation
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="checkout.php" method="POST" class="needs-validation" novalidate>
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Shipping Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo $user['first_name']; ?>" required>
                            <div class="invalid-feedback">
                                Please enter your first name.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo $user['last_name']; ?>" required>
                            <div class="invalid-feedback">
                                Please enter your last name.
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                            <div class="invalid-feedback">
                                Please enter a valid email address.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo $user['phone']; ?>" required>
                            <div class="invalid-feedback">
                                Please enter your phone number.
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="address" name="address" value="<?php echo $user['address']; ?>" required>
                        <div class="invalid-feedback">
                            Please enter your address.
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="city" name="city" value="<?php echo $user['city']; ?>" required>
                            <div class="invalid-feedback">
                                Please enter your city.
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="state" class="form-label">State <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="state" name="state" value="<?php echo $user['state']; ?>" required>
                            <div class="invalid-feedback">
                                Please enter your state.
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="zip_code" class="form-label">ZIP Code</label>
                            <input type="text" class="form-control" id="zip_code" name="zip_code" value="<?php echo $user['zip_code']; ?>">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Payment Method</h5>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="payment_bank_transfer" value="bank_transfer" checked>
                        <label class="form-check-label" for="payment_bank_transfer">
                            <strong>Bank Transfer</strong>
                            <p class="text-muted mb-0">Make your payment directly into our bank account. Please use your Order ID as the payment reference.</p>
                        </label>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="payment_paystack" value="paystack">
                        <label class="form-check-label" for="payment_paystack">
                            <strong>Paystack</strong>
                            <p class="text-muted mb-0">Pay securely using Paystack. You will be redirected to Paystack's secure payment page.</p>
                        </label>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="payment_flutterwave" value="flutterwave">
                        <label class="form-check-label" for="payment_flutterwave">
                            <strong>Flutterwave</strong>
                            <p class="text-muted mb-0">Pay securely using Flutterwave. You will be redirected to Flutterwave's secure payment page.</p>
                        </label>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="payment_cash" value="cash">
                        <label class="form-check-label" for="payment_cash">
                            <strong>Cash on Delivery</strong>
                            <p class="text-muted mb-0">Pay with cash upon delivery. (Only available for physical products)</p>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card cart-summary mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?php echo $item['name']; ?> x <?php echo $item['quantity']; ?></span>
                            <span>₦<?php echo number_format($item['subtotal'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                    
                    <hr>
                    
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
                        <strong>₦<?php echo number_format($cart_total, 2); ?></strong>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-orangered btn-lg">Place Order</button>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">Need Help?</h5>
                    <p><i class="fas fa-phone me-2 text-orangered"></i> Call us: +234 123 456 7890</p>
                    <p><i class="fas fa-envelope me-2 text-orangered"></i> Email: support@ctech.com</p>
                </div>
            </div>
        </div>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>