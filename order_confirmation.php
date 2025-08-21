<?php
require_once 'includes/header.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

// Check if order ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('account.php');
}

$order_id = (int) $_GET['id'];
$order = get_order_by_id($order_id);

// Check if order exists and belongs to the current user
if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    redirect('account.php');
}

// Get order items
$order_items = get_order_items_by_order_id($order_id);
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-check-circle text-success fa-5x"></i>
                </div>
                <h2 class="mb-3">Thank You for Your Order!</h2>
                <p class="lead mb-1">Your order has been placed successfully.</p>
                <p class="mb-4">Order ID: <strong><?php echo $order_id; ?></strong></p>
                <p>A confirmation email has been sent to <strong><?php echo $order['email']; ?></strong>.</p>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Order Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Order Information</h6>
                        <p class="mb-1"><strong>Order ID:</strong> <?php echo $order_id; ?></p>
                        <p class="mb-1"><strong>Date:</strong> <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                        <p class="mb-1"><strong>Status:</strong> 
                            <?php
                            switch ($order['status']) {
                                case 'pending':
                                    echo '<span class="badge bg-warning">Pending</span>';
                                    break;
                                case 'processing':
                                    echo '<span class="badge bg-info">Processing</span>';
                                    break;
                                case 'completed':
                                    echo '<span class="badge bg-success">Completed</span>';
                                    break;
                                case 'cancelled':
                                    echo '<span class="badge bg-danger">Cancelled</span>';
                                    break;
                                default:
                                    echo '<span class="badge bg-secondary">Unknown</span>';
                            }
                            ?>
                        </p>
                        <p class="mb-1"><strong>Payment Method:</strong> <?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Customer Information</h6>
                        <p class="mb-1"><strong>Name:</strong> <?php echo $order['first_name'] . ' ' . $order['last_name']; ?></p>
                        <p class="mb-1"><strong>Email:</strong> <?php echo $order['email']; ?></p>
                        <p class="mb-0"><strong>Shipping Address:</strong> <?php echo $order['shipping_address']; ?></p>
                    </div>
                </div>
                
                <h6>Order Items</h6>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo !empty($item['image']) ? $item['image'] : 'https://via.placeholder.com/50x50?text=C.Tech'; ?>" alt="<?php echo $item['name']; ?>" class="me-3" width="50" height="50">
                                            <div>
                                                <h6 class="mb-0"><?php echo $item['name']; ?></h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>₦<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td class="text-end">₦<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                <td class="text-end">₦<?php echo number_format($order['total_amount'], 2); ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Shipping:</strong></td>
                                <td class="text-end">Free</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td class="text-end"><strong>₦<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="text-center mb-4">
            <a href="index.php" class="btn btn-outline-darkblue me-2">Continue Shopping</a>
            <a href="account.php?tab=orders" class="btn btn-orangered">View All Orders</a>
        </div>
        
        <?php if ($order['payment_method'] === 'bank_transfer'): ?>
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Bank Transfer Details</h5>
                </div>
                <div class="card-body">
                    <p>Please transfer the total amount to the following bank account:</p>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Bank Name:</th>
                                    <td>First Bank of Nigeria</td>
                                </tr>
                                <tr>
                                    <th>Account Name:</th>
                                    <td>C.Tech Limited</td>
                                </tr>
                                <tr>
                                    <th>Account Number:</th>
                                    <td>1234567890</td>
                                </tr>
                                <tr>
                                    <th>Reference:</th>
                                    <td>Order #<?php echo $order_id; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="alert alert-info mt-3">
                        <i class="fas fa-info-circle me-2"></i> Your order will be processed once payment is confirmed.
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>