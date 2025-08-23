<?php
require_once '../includes/config/database.php';
require_once '../includes/functions/functions.php';
start_session_if_not_started();

if (!is_logged_in() || !is_admin()) {
    header("Location: ../login.php");
    exit;
}

$success = false;
$errors = [];
$order = null;

if (isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM orders WHERE id = $order_id");
    if ($result && $result->num_rows > 0) {
        $order = $result->fetch_assoc();
    } else {
        $errors[] = "Order not found.";
    }
} else {
    $errors[] = "No order ID specified.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $order) {
    $status = sanitize($_POST['status']);
    $tracking_number = sanitize($_POST['tracking_number']);

    if (empty($status)) $errors[] = "Order status is required.";

    if (empty($errors)) {
        $sql = "UPDATE orders SET status='$status', tracking_number='$tracking_number' WHERE id=$order_id";
        if ($conn->query($sql)) {
            $success = true;
            $order['status'] = $status;
            $order['tracking_number'] = $tracking_number;
        } else {
            $errors[] = "Error updating order: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Order - C.Tech Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-md-3 col-lg-2 admin-sidebar p-0">
            <div class="d-flex flex-column flex-shrink-0 p-3 text-white" style="min-height: 100vh; background-color: darkblue;">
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
                        <a href="orders.php" class="nav-link active" aria-current="page">
                            <i class="fas fa-shopping-cart me-2"></i> Orders
                        </a>
                    </li>
                    <li>
                        <a href="users.php" class="nav-link text-white">
                            <i class="fas fa-users me-2"></i> Users
                        </a>
                    </li>
                    <li>
                        <a href="settings.php" class="nav-link text-white">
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
        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h1 class="h2 mb-4">Edit Order</h1>
            <?php if ($success): ?>
                <div class="alert alert-success">Order updated successfully!</div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ($errors as $error): ?><li><?php echo $error; ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if ($order): ?>
                <div class="card">
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Order Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tracking Number</label>
                                <input type="text" name="tracking_number" class="form-control" value="<?php echo htmlspecialchars($order['tracking_number']); ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">Update Order</button>
                            <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>