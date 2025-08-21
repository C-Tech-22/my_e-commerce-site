<?php
require_once 'includes/header.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

// Get user data
$user_id = $_SESSION['user_id'];
$user = get_user_by_id($user_id);

// Get active tab
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';

// Process profile update form
$profile_updated = false;
$profile_errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // Get form data
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $zip_code = sanitize($_POST['zip_code']);
    
    // Validate form data
    if (empty($first_name)) {
        $profile_errors[] = "First name is required";
    }
    
    if (empty($last_name)) {
        $profile_errors[] = "Last name is required";
    }
    
    if (empty($email)) {
        $profile_errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $profile_errors[] = "Invalid email format";
    } else {
        // Check if email already exists for another user
        $sql = "SELECT id FROM users WHERE email = '$email' AND id != $user_id";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            $profile_errors[] = "Email already exists";
        }
    }
    
    // If no errors, update profile
    if (empty($profile_errors)) {
        $sql = "UPDATE users SET 
                first_name = '$first_name', 
                last_name = '$last_name', 
                email = '$email', 
                phone = '$phone', 
                address = '$address', 
                city = '$city', 
                state = '$state', 
                zip_code = '$zip_code' 
                WHERE id = $user_id";
        
        if ($conn->query($sql)) {
            $profile_updated = true;
            
            // Update user data
            $user = get_user_by_id($user_id);
        } else {
            $profile_errors[] = "Error updating profile: " . $conn->error;
        }
    }
}

// Process password change form
$password_changed = false;
$password_errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    // Get form data
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate form data
    if (empty($current_password)) {
        $password_errors[] = "Current password is required";
    } else {
        // Verify current password
        if (!password_verify($current_password, $user['password'])) {
            $password_errors[] = "Current password is incorrect";
        }
    }
    
    if (empty($new_password)) {
        $password_errors[] = "New password is required";
    } elseif (strlen($new_password) < 6) {
        $password_errors[] = "New password must be at least 6 characters";
    }
    
    if ($new_password !== $confirm_password) {
        $password_errors[] = "Passwords do not match";
    }
    
    // If no errors, update password
    if (empty($password_errors)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $sql = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id";
        
        if ($conn->query($sql)) {
            $password_changed = true;
        } else {
            $password_errors[] = "Error changing password: " . $conn->error;
        }
    }
}

// Get user orders
$orders = get_orders_by_user($user_id);
?>

<div class="row">
    <div class="col-md-3">
        <div class="account-sidebar mb-4">
            <h4 class="mb-4">My Account</h4>
            <div class="nav flex-column">
                <a href="account.php?tab=dashboard" class="nav-link <?php echo $active_tab === 'dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a href="account.php?tab=orders" class="nav-link <?php echo $active_tab === 'orders' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-bag me-2"></i> Orders
                </a>
                <a href="account.php?tab=downloads" class="nav-link <?php echo $active_tab === 'downloads' ? 'active' : ''; ?>">
                    <i class="fas fa-download me-2"></i> Downloads
                </a>
                <a href="account.php?tab=profile" class="nav-link <?php echo $active_tab === 'profile' ? 'active' : ''; ?>">
                    <i class="fas fa-user me-2"></i> Profile
                </a>
                <a href="account.php?tab=change_password" class="nav-link <?php echo $active_tab === 'change_password' ? 'active' : ''; ?>">
                    <i class="fas fa-key me-2"></i> Change Password
                </a>
                <a href="logout.php" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <?php if ($active_tab === 'dashboard'): ?>
            <div class="card mb-4">
                <div class="card-header bg-darkblue text-white">
                    <h5 class="mb-0">Dashboard</h5>
                </div>
                <div class="card-body">
                    <h4>Welcome, <?php echo $user['first_name']; ?>!</h4>
                    <p>From your account dashboard, you can view your recent orders, manage your profile, and change your password.</p>
                    
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card text-center mb-3">
                                <div class="card-body">
                                    <i class="fas fa-shopping-bag fa-3x text-orangered mb-3"></i>
                                    <h5>Orders</h5>
                                    <p class="mb-0"><?php echo count($orders); ?> orders</p>
                                </div>
                                <div class="card-footer">
                                    <a href="account.php?tab=orders" class="btn btn-sm btn-outline-darkblue">View Orders</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center mb-3">
                                <div class="card-body">
                                    <i class="fas fa-download fa-3x text-green mb-3"></i>
                                    <h5>Downloads</h5>
                                    <p class="mb-0">Access your downloads</p>
                                </div>
                                <div class="card-footer">
                                    <a href="account.php?tab=downloads" class="btn btn-sm btn-outline-darkblue">View Downloads</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center mb-3">
                                <div class="card-body">
                                    <i class="fas fa-user fa-3x text-darkblue mb-3"></i>
                                    <h5>Profile</h5>
                                    <p class="mb-0">Update your information</p>
                                </div>
                                <div class="card-footer">
                                    <a href="account.php?tab=profile" class="btn btn-sm btn-outline-darkblue">Edit Profile</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!empty($orders)): ?>
                        <h5 class="mt-4 mb-3">Recent Orders</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($orders, 0, 5) as $order): ?>
                                        <tr>
                                            <td>#<?php echo $order['id']; ?></td>
                                            <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                            <td>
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
                                            </td>
                                            <td>₦<?php echo number_format($order['total_amount'], 2); ?></td>
                                            <td>
                                                <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-darkblue">View</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <?php if (count($orders) > 5): ?>
                            <div class="text-center mt-3">
                                <a href="account.php?tab=orders" class="btn btn-orangered">View All Orders</a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif ($active_tab === 'orders'): ?>
            <div class="card mb-4">
                <div class="card-header bg-darkblue text-white">
                    <h5 class="mb-0">My Orders</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($orders)): ?>
                        <div class="alert alert-info">
                            You have no orders yet.
                        </div>
                        <a href="products.php" class="btn btn-orangered">Start Shopping</a>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td>#<?php echo $order['id']; ?></td>
                                            <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                            <td>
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
                                            </td>
                                            <td>₦<?php echo number_format($order['total_amount'], 2); ?></td>
                                            <td>
                                                <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-darkblue">View</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif ($active_tab === 'downloads'): ?>
            <div class="card mb-4">
                <div class="card-header bg-darkblue text-white">
                    <h5 class="mb-0">My Downloads</h5>
                </div>
                <div class="card-body">
                    <?php
                    // Get user's completed orders
                    $completed_orders = [];
                    foreach ($orders as $order) {
                        if ($order['status'] === 'completed') {
                            $completed_orders[] = $order;
                        }
                    }
                    
                    if (empty($completed_orders)):
                    ?>
                        <div class="alert alert-info">
                            You have no downloads available yet.
                        </div>
                        <a href="products.php" class="btn btn-orangered">Start Shopping</a>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($completed_orders as $order) {
                                        $order_items = get_order_items_by_order_id($order['id']);
                                        
                                        foreach ($order_items as $item):
                                        ?>
                                            <tr>
                                                <td><?php echo $item['name']; ?></td>
                                                <td>#<?php echo $order['id']; ?></td>
                                                <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                                <td>
                                                    <a href="download.php?order_id=<?php echo $order['id']; ?>&product_id=<?php echo $item['product_id']; ?>" class="btn btn-sm btn-orangered">
                                                        <i class="fas fa-download me-1"></i> Download
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php
                                        endforeach;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif ($active_tab === 'profile'): ?>
            <div class="card mb-4">
                <div class="card-header bg-darkblue text-white">
                    <h5 class="mb-0">Edit Profile</h5>
                </div>
                <div class="card-body">
                    <?php if ($profile_updated): ?>
                        <div class="alert alert-success">
                            Your profile has been updated successfully.
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($profile_errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($profile_errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form action="account.php?tab=profile" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo $user['first_name']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo $user['last_name']; ?>" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo $user['phone']; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" value="<?php echo $user['address']; ?>">
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" name="city" value="<?php echo $user['city']; ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="state" class="form-label">State</label>
                                <input type="text" class="form-control" id="state" name="state" value="<?php echo $user['state']; ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="zip_code" class="form-label">ZIP Code</label>
                                <input type="text" class="form-control" id="zip_code" name="zip_code" value="<?php echo $user['zip_code']; ?>">
                            </div>
                        </div>
                        
                        <button type="submit" name="update_profile" class="btn btn-orangered">Update Profile</button>
                    </form>
                </div>
            </div>
        <?php elseif ($active_tab === 'change_password'): ?>
            <div class="card mb-4">
                <div class="card-header bg-darkblue text-white">
                    <h5 class="mb-0">Change Password</h5>
                </div>
                <div class="card-body">
                    <?php if ($password_changed): ?>
                        <div class="alert alert-success">
                            Your password has been changed successfully.
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($password_errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($password_errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form action="account.php?tab=change_password" method="POST">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                                <button class="btn btn-outline-secondary password-toggle" type="button" data-target="#current_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="new_password" name="new_password" minlength="6" required>
                                <button class="btn btn-outline-secondary password-toggle" type="button" data-target="#new_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Password must be at least 6 characters long.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <button class="btn btn-outline-secondary password-toggle" type="button" data-target="#confirm_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" name="change_password" class="btn btn-orangered">Change Password</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>