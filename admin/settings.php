<?php
// Include database and functions
require_once '../includes/config/database.php';
require_once '../includes/functions/functions.php';
start_session_if_not_started();

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    header("Location: ../login.php");
    exit;
}

// Initialize variables
$success = false;
$errors = [];
$settings_data = [
    'payment_method' => '',
    'shipping_option' => '',
];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $payment_method = sanitize($_POST['payment_method']);
    $shipping_option = sanitize($_POST['shipping_option']);
    
    // Validate form data
    if (empty($payment_method)) {
        $errors[] = "Payment method is required";
    }
    
    if (empty($shipping_option)) {
        $errors[] = "Shipping option is required";
    }
    
    // If no errors, save settings
    if (empty($errors)) {
        // Save settings to the database (this is a placeholder, implement actual saving logic)
        // $sql = "UPDATE settings SET payment_method='$payment_method', shipping_option='$shipping_option' WHERE id=1";
        // if ($conn->query($sql)) {
        //     $success = true;
        // } else {
        //     $errors[] = "Error saving settings: " . $conn->error;
        // }
        
        // For demonstration, we will just set success to true
        $success = true;
        
        // Reset form data
        $settings_data = [
            'payment_method' => '',
            'shipping_option' => '',
        ];
    }
}

// Fetch current settings from the database (this is a placeholder, implement actual fetching logic)
// $result = $conn->query("SELECT payment_method, shipping_option FROM settings WHERE id=1");
// if ($result) {
//     $settings_data = $result->fetch_assoc();
// }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - C.Tech Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 admin-sidebar p-0">
                <div class="d-flex flex-column flex-shrink-0 p-3 text-white" style="min-height: 100vh;">
                    <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                        <span class="fs-4">C.Tech Admin</span>
                    </a>
                    <hr>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="index.php" class="nav-link text-white">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="products.php" class="nav-link text-white">
                                <i class="fas fa-box me-2"></i> Products
                            </a>
                        </li>
                        <li>
                            <a href="categories.php" class="nav-link text-white">
                                <i class="fas fa-tags me-2"></i> Categories
                            </a>
                        </li>
                        <li>
                            <a href="orders.php" class="nav-link text-white">
                                <i class="fas fa-shopping-cart me-2"></i> Orders
                            </a>
                        </li>
                        <li>
                            <a href="users.php" class="nav-link text-white">
                                <i class="fas fa-users me-2"></i> Users
                            </a>
                        </li>
                        <li>
                            <a href="settings.php" class="nav-link active" aria-current="page">
                                <i class="fas fa-cog me-2"></i> Settings
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://github.com/mdo.png" alt="Admin" width="32" height="32" class="rounded-circle me-2">
                            <strong><?php echo $_SESSION['username']; ?></strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                            <li><a class="dropdown-item" href="../account.php">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">Sign out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Site Settings</h1>
                </div>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Settings saved successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <form action="settings.php" method="POST" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="payment_method" name="payment_method" value="<?php echo $settings_data['payment_method']; ?>" required>
                                <div class="invalid-feedback">
                                    Please enter a payment method.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="shipping_option" class="form-label">Shipping Option <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="shipping_option" name="shipping_option" value="<?php echo $settings_data['shipping_option']; ?>" required>
                                <div class="invalid-feedback">
                                    Please enter a shipping option.
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                <button type="submit" class="btn btn-orangered">Save Settings</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>